<?php
// migration.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "kopi_kuylah";

header('Content-Type: text/html; charset=utf-8');
echo "<h2>⏳ Memulai Migrasi Database Kopi Kuylah...</h2><hr>";

try {
    // 1. Koneksi awal ke MySQL tanpa memilih database terlebih dahulu
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "✅ Berhasil terhubung ke server MySQL.<br>";

    // 2. Membuat Database baru jika belum terdaftar di phpMyAdmin
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "✅ Database `$db` berhasil dipastikan/dibuat.<br>";
    
    // 3. Masuk dan gunakan database tersebut
    $pdo->exec("USE `$db`;");

    // 4. Bersihkan tabel lama untuk mencegah duplikasi atau error foreign key
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("DROP TABLE IF EXISTS transaction_items;");
    $pdo->exec("DROP TABLE IF EXISTS transactions;");
    $pdo->exec("DROP TABLE IF EXISTS products;");
    $pdo->exec("DROP TABLE IF EXISTS settings;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "🗑️ Membersihkan sisa tabel lama jika ada.<br>";

    // 5. Membuat struktur tabel produk
    $pdo->exec("CREATE TABLE products (
        id VARCHAR(50) PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category ENUM('minuman', 'makanan') NOT NULL,
        price INT NOT NULL,
        stock INT NOT NULL,
        image_url VARCHAR(255) NOT NULL
    );");
    echo "📦 Tabel `products` berhasil dibuat.<br>";

    // 6. Membuat struktur tabel transaksi
    $pdo->exec("CREATE TABLE transactions (
        id VARCHAR(50) PRIMARY KEY,
        time BIGINT NOT NULL,
        total INT NOT NULL,
        payment ENUM('tunai', 'qris') NOT NULL
    );");
    echo "🧾 Tabel `transactions` berhasil dibuat.<br>";

    // 7. Membuat struktur tabel detail item transaksi
    $pdo->exec("CREATE TABLE transaction_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        transaction_id VARCHAR(50),
        product_id VARCHAR(50),
        name VARCHAR(100),
        category VARCHAR(20),
        qty INT,
        price INT,
        FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE
    );");
    echo "🔍 Tabel `transaction_items` berhasil dibuat.<br>";

    // 8. Membuat struktur tabel setting aplikasi
    $pdo->exec("CREATE TABLE settings (
        meta_key VARCHAR(50) PRIMARY KEY,
        meta_value TEXT
    );");
    echo "⚙️ Tabel `settings` berhasil dibuat.<br>";

    // 9. Memasukkan (Seeding) data awal produk sampel
    $stmtProd = $pdo->prepare("INSERT INTO products (id, name, category, price, stock, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    
    $initialProducts = [
        ['p1', 'Kopi Susu Gula Aren', 'minuman', 15000, 40, 'assets/images/products/kopi-aren.jpg'],
        ['p2', 'Americano', 'minuman', 12000, 35, 'assets/images/products/americano.jpg'],
        ['p3', 'Es Kopi Kampus', 'minuman', 16000, 30, 'assets/images/products/kopi-kampus.jpg'],
        ['p7', 'Roti Bakar Coklat Keju', 'makanan', 12000, 20, 'assets/images/products/roti-bakar.jpg'],
        ['p8', 'Pisang Goreng Crispy', 'makanan', 10000, 25, 'assets/images/products/pisang-goreng.jpg']
    ];

    foreach ($initialProducts as $p) {
        $stmtProd->execute($p);
    }
    echo "📥 Berhasil memasukkan data sampel produk ke database.<br>";

    // 10. Memasukkan data awal pengaturan toko
    $stmtSettings = $pdo->prepare("INSERT INTO settings (meta_key, meta_value) VALUES (?, ?)");
    $initialSettings = [
        ['shop_name', 'Kopi Kuylah'],
        ['owner_name', 'Ahmad Faqih'],
        ['account_no', '08123456789'],
        ['qris_image', 'assets/images/qris.png']
    ];

    foreach ($initialSettings as $s) {
        $stmtSettings->execute($s);
    }
    echo "📥 Berhasil memasukkan data awal pengaturan merchant.<br>";

    echo "<hr><h3 style='color: green;'>🎉 PROSES MIGRASI BERHASIL SELESAI!</h3>";
    echo "<p>Silakan buka halaman utama kasir Anda di: <a href='index.php'>Buka Aplikasi Kasir</a></p>";

} catch (PDOException $e) {
    die("<hr><h3 style='color: red;'>❌ Gagal Menjalankan Migrasi:</h3>" . $e->getMessage());
}
?>