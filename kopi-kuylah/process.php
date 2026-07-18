<?php
// process.php
require_once 'config.php';

// Atur header agar merespons dalam format JSON
header('Content-Type: application/json');

// Ambil aksi yang diminta oleh frontend
$action = $_GET['action'] ?? '';

// ==========================================
// 1. AMBIL SEMUA DATA KONDISI TERKINI (GET STATE)
// ==========================================
if ($action === 'get_state') {
    try {
        // Ambil data produk langsung dari kolom tabel database asli
        $stmt = $pdo->query("SELECT id, name, category, price, stock, image_url FROM products");
        $products = $stmt->fetchAll();

        // Ambil data transaksi beserta item detail di dalamnya
        $stmt = $pdo->query("SELECT * FROM transactions ORDER BY time DESC");
        $transactions = $stmt->fetchAll();
        foreach ($transactions as &$tx) {
            $stmtItems = $pdo->prepare("SELECT product_id as productId, name, category, qty, price FROM transaction_items WHERE transaction_id = ?");
            $stmtItems->execute([$tx['id']]);
            $tx['items'] = $stmtItems->fetchAll();
        }

        // Ambil pengaturan aplikasi
        $stmt = $pdo->query("SELECT * FROM settings");
        $settingsRaw = $stmt->fetchAll();
        
        // Default settings jika database kosong
        $settings = [
            'shopName' => 'Kopi Kuylah',
            'ownerName' => '',
            'accountNo' => '',
            'qrisImageData' => 'assets/images/qris.png'
        ];
        
        foreach ($settingsRaw as $row) {
            if ($row['meta_key'] === 'shop_name') $settings['shopName'] = $row['meta_value'];
            if ($row['meta_key'] === 'owner_name') $settings['ownerName'] = $row['meta_value'];
            if ($row['meta_key'] === 'account_no') $settings['accountNo'] = $row['meta_value'];
            if ($row['meta_key'] === 'qris_image') $settings['qrisImageData'] = $row['meta_value'];
        }

        echo json_encode([
            'products' => $products,
            'transactions' => $transactions,
            'settings' => $settings
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 2. PROSES CHECKOUT TRANSAKSI KASIR
// ==========================================
if ($action === 'checkout') {
    // Ambil data JSON payload dari frontend
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || empty($data['cart'])) {
        echo json_encode(['success' => false, 'message' => 'Keranjang belanja kosong']);
        exit;
    }

    try {
        // Gunakan database transaction untuk memastikan data konsisten jika terjadi error di tengah jalan
        $pdo->beginTransaction();

        $txId = 'tx_' . uniqid();
        $time = time() * 1000; // Format timestamp milidetik agar sesuai dengan grafik JS
        $total = 0;
        $itemsToInsert = [];

        foreach ($data['cart'] as $pid => $qty) {
            // Kunci baris data stok produk untuk menghindari balapan data (race condition)
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
            $stmt->execute([$pid]);
            $product = $stmt->fetch();

            if (!$product || $product['stock'] < $qty) {
                throw new Exception("Stok untuk menu '" . ($product['name'] ?? $pid) . "' tidak mencukupi atau tidak ditemukan.");
            }

            $itemTotal = $product['price'] * $qty;
            $total += $itemTotal;

            // Kurangi stok produk secara riil di database
            $stmtUpdate = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmtUpdate->execute([$qty, $pid]);

            // Tampung data detail barang untuk di-insert nanti
            $itemsToInsert[] = [
                'tx_id' => $txId,
                'pid'   => $pid,
                'name'  => $product['name'],
                'cat'   => $product['category'],
                'qty'   => $qty,
                'price' => $product['price']
            ];
        }

        // 1. Simpan Nota Induk (Master Transaction)
        $stmtTx = $pdo->prepare("INSERT INTO transactions (id, time, total, payment) VALUES (?, ?, ?, ?)");
        $stmtTx->execute([$txId, $time, $total, $data['payment']]);

        // 2. Simpan Semua Item Pesanan (Transaction Items)
        $stmtItem = $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, name, category, qty, price) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($itemsToInsert as $item) {
            $stmtItem->execute([$item['tx_id'], $item['pid'], $item['name'], $item['cat'], $item['qty'], $item['price']]);
        }

        // Jika semua query berhasil, simpan permanen
        $pdo->commit();
        echo json_encode(['success' => true, 'total' => $total]);
    } catch (Exception $e) {
        // Jika ada satu saja yang gagal, batalkan semua perubahan stok
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 3. TAMBAH ATAU EDIT PRODUK MENU (BESERTA UPLOAD FOTO)
// ==========================================
if ($action === 'save_product') {
    $pid = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? 'minuman';
    $price = intval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    
    // Tentukan path gambar default / gambar lama
    $imageUrl = 'assets/images/products/default.jpg';
    if (!empty($pid)) {
        $stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $imageUrl = $stmt->fetchColumn() ?: $imageUrl;
    }

    // Proses penyimpanan file foto menu jika diunggah
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        // Validasi ekstensi gambar yang diperbolehkan
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            // Pastikan folder penyimpanan tersedia
            if (!is_dir('assets/images/products')) {
                mkdir('assets/images/products', 0755, true);
            }
            
            $newFilename = 'prod_' . uniqid() . '.' . $ext;
            $target = 'assets/images/products/' . $newFilename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $imageUrl = $target; // Ganti alamat dengan foto baru
            }
        }
    }

    try {
        if (empty($pid)) {
            // Aksi: Tambah Baru
            $newId = 'p_' . uniqid();
            $stmt = $pdo->prepare("INSERT INTO products (id, name, category, price, stock, image_url) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$newId, $name, $category, $price, $stock, $imageUrl]);
        } else {
            // Aksi: Update Edit Menu
            $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, stock = ?, image_url = ? WHERE id = ?");
            $stmt->execute([$name, $category, $price, $stock, $imageUrl, $pid]);
        }
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 4. SESUAIKAN STOK SECARA CEPAT (+ / -) VIA TABEL KASIR
// ==========================================
if ($action === 'adjust_stock') {
    $pid = $_POST['pid'] ?? '';
    $delta = intval($_POST['delta'] ?? 0); // bernilai 1 atau -1
    
    try {
        // Menggunakan GREATEST(0, stock + delta) agar stok tidak minus di bawah 0
        $stmt = $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock + ?) WHERE id = ?");
        $stmt->execute([$delta, $pid]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 5. HAPUS PRODUK
// ==========================================
if ($action === 'delete_product') {
    $pid = $_GET['pid'] ?? '';
    
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 6. SIMPAN PENGATURAN TOKO & UPLOAD QRIS ASLI
// ==========================================
if ($action === 'save_qris') {
    $shopName = $_POST['shopName'] ?? 'Kopi Kuylah';
    $ownerName = $_POST['ownerName'] ?? '';
    $accountNo = $_POST['accountNo'] ?? '';

    try {
        // Simpan data teks profil merchant ke tabel settings
        $stmt = $pdo->prepare("INSERT INTO settings (meta_key, meta_value) VALUES ('shop_name', ?) ON DUPLICATE KEY UPDATE meta_value = ?");
        $stmt->execute([$shopName, $shopName]);
        
        $stmt = $pdo->prepare("INSERT INTO settings (meta_key, meta_value) VALUES ('owner_name', ?) ON DUPLICATE KEY UPDATE meta_value = ?");
        $stmt->execute([$ownerName, $ownerName]);
        
        $stmt = $pdo->prepare("INSERT INTO settings (meta_key, meta_value) VALUES ('account_no', ?) ON DUPLICATE KEY UPDATE meta_value = ?");
        $stmt->execute([$accountNo, $accountNo]);

        // Proses upload file QRIS kustom milik Anda
        if (isset($_FILES['qrisFile']) && $_FILES['qrisFile']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['qrisFile']['name'], PATHINFO_EXTENSION));
            
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                if (!is_dir('assets/images')) {
                    mkdir('assets/images', 0755, true);
                }
                
                // Disimpan dengan nama statis agar mudah diatur / ditimpa langsung
                $target = 'assets/images/qris.png'; 
                if (move_uploaded_file($_FILES['qrisFile']['tmp_name'], $target)) {
                    $stmt = $pdo->prepare("INSERT INTO settings (meta_key, meta_value) VALUES ('qris_image', ?) ON DUPLICATE KEY UPDATE meta_value = ?");
                    $stmt->execute([$target, $target]);
                }
            }
        }

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 7. RESET / KEMBALIKAN QRIS DARI UNGGAHAN
// ==========================================
if ($action === 'clear_qris') {
    try {
        // Kembalikan alamat gambar QRIS ke file aset awal
        $stmt = $pdo->prepare("UPDATE settings SET meta_value = 'assets/images/qris.png' WHERE meta_key = 'qris_image'");
        $stmt->execute();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Jika ada endpoint ilegal/tidak dikenal yang diakses langsung
echo json_encode(['success' => false, 'message' => 'Action tidak dikenali']);
exit;