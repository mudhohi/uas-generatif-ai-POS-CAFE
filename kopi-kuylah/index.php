<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kopi Kuylah — Kasir Digital</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#faf8f4;
    --bg-warm:#f3ece2;
    --glass:rgba(255,255,255,0.58);
    --glass-strong:rgba(255,255,255,0.78);
    --glass-border:rgba(255,255,255,0.9);
    --espresso:#2b1c12;
    --espresso-70:rgba(43,28,18,0.7);
    --espresso-45:rgba(43,28,18,0.45);
    --coffee:#8a5a34;
    --coffee-dark:#6b431f;
    --latte:#d9c2a6;
    --latte-light:#ece1d1;
    --sage:#748c6e;
    --sage-bg:#e7ede4;
    --rust:#b4543a;
    --rust-bg:#f5e6e0;
    --line:#e6ddce;
    --shadow-soft:0 8px 30px rgba(90,60,30,0.08);
    --shadow-lift:0 16px 40px rgba(90,60,30,0.14);
    --radius:20px;
    --radius-sm:12px;
  }
  *{box-sizing:border-box; margin:0; padding:0;}
  html,body{height:100%;}
  body{
    font-family:'Inter',sans-serif; color:var(--espresso); background:var(--bg); min-height:100vh; overflow-x:hidden; -webkit-font-smoothing:antialiased;
  }
  .blob{ position:fixed; border-radius:50%; filter:blur(70px); z-index:0; pointer-events:none; }
  .blob1{ width:520px; height:520px; top:-180px; left:-140px; background:radial-gradient(circle at 30% 30%, #e3c9a3, transparent 70%); }
  .blob2{ width:480px; height:480px; bottom:-200px; right:-160px; background:radial-gradient(circle at 60% 40%, #cfd9c4, transparent 70%); }
  .blob3{ width:360px; height:360px; top:40%; left:45%; background:radial-gradient(circle at 50% 50%, #f0ddc0, transparent 70%); opacity:0.6;}
  .app{ position:relative; z-index:1; display:flex; min-height:100vh; }
  .sidebar{
    width:250px; flex-shrink:0; padding:28px 18px; display:flex; flex-direction:column; gap:6px; background:var(--glass-strong); backdrop-filter:blur(24px); -webkit-backdrop-filter:blur(24px); border-right:1px solid var(--glass-border); position:sticky; top:0; height:100vh;
  }
  .brand{ display:flex; align-items:center; gap:12px; padding:6px 10px 28px 10px; }
  .brand-mark-img{ width:44px; height:44px; border-radius:14px; object-fit:cover; box-shadow:var(--shadow-soft); flex-shrink:0; }
  .brand-text .name{ font-family:'Fraunces',serif; font-weight:600; font-size:19px; line-height:1.1; }
  .brand-text .tag{ font-size:11px; color:var(--espresso-45); letter-spacing:0.04em; text-transform:uppercase; margin-top:3px;}
  .nav-item{
    display:flex; align-items:center; gap:12px; padding:12px 14px; border-radius:var(--radius-sm); cursor:pointer; font-size:14px; font-weight:500; color:var(--espresso-70); transition:background 0.18s ease, color 0.18s ease, transform 0.18s ease; user-select:none;
  }
  .nav-item .ic{ font-size:17px; width:20px; text-align:center; }
  .nav-item:hover{ background:rgba(138,90,52,0.08); color:var(--espresso); }
  .nav-item.active{ background:linear-gradient(135deg, var(--coffee), var(--coffee-dark)); color:#fff; box-shadow:var(--shadow-soft); }
  .sidebar-foot{ margin-top:auto; padding:14px 10px; font-size:11px; color:var(--espresso-45); border-top:1px solid var(--line); line-height:1.5; }
  .bottom-nav{ display:none; }
  .main{ flex:1; padding:32px 40px 60px; min-width:0; }
  .page-header{ display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:26px; flex-wrap:wrap;}
  .page-title{ font-family:'Fraunces',serif; font-size:32px; font-weight:600; }
  .page-sub{ color:var(--espresso-45); font-size:14px; margin-top:4px; }
  .eyebrow{ font-size:11px; letter-spacing:0.12em; text-transform:uppercase; color:var(--coffee); font-weight:600; margin-bottom:6px;}
  .glass-panel{ background:var(--glass); backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px); border:1px solid var(--glass-border); border-radius:var(--radius); box-shadow:var(--shadow-soft); }
  .view{ display:none; }
  .view.active{ display:block; animation:fadeIn 0.35s ease; }
  @keyframes fadeIn{ from{opacity:0; transform:translateY(6px);} to{opacity:1; transform:translateY(0);} }
  .btn{
    display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 20px; border-radius:999px; border:none; cursor:pointer; font-family:'Inter',sans-serif; font-weight:600; font-size:13.5px; transition:transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
  }
  .btn:active{ transform:scale(0.97); }
  .btn-primary{ background:linear-gradient(135deg,var(--coffee),var(--coffee-dark)); color:#fff; box-shadow:var(--shadow-soft); }
  .btn-primary:hover{ box-shadow:var(--shadow-lift); }
  .btn-primary:disabled{ opacity:0.4; cursor:not-allowed; box-shadow:none; }
  .btn-ghost{ background:rgba(138,90,52,0.09); color:var(--coffee-dark); }
  .btn-ghost:hover{ background:rgba(138,90,52,0.16); }
  .btn-outline{ background:transparent; border:1.5px solid var(--line); color:var(--espresso-70); }
  .btn-outline:hover{ border-color:var(--coffee); color:var(--coffee-dark); }
  .btn-danger{ background:var(--rust-bg); color:var(--rust); }
  .btn-danger:hover{ background:#efd3ca; }
  .btn-sm{ padding:7px 13px; font-size:12px; }
  .icon-btn{
    width:32px; height:32px; border-radius:9px; border:1.5px solid var(--line); background:#fff; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:14px; font-weight:700; color:var(--espresso-70); transition:all 0.15s ease;
  }
  .icon-btn:hover{ border-color:var(--coffee); color:var(--coffee-dark); }
  .kasir-layout{ display:grid; grid-template-columns:1fr 380px; gap:24px; align-items:flex-start;}
  .cat-tabs{ display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap;}
  .cat-tab{ padding:9px 18px; border-radius:999px; font-size:13px; font-weight:600; cursor:pointer; background:var(--glass); border:1px solid var(--line); color:var(--espresso-70); transition:all 0.15s ease; }
  .cat-tab.active{ background:var(--espresso); color:#fff; border-color:var(--espresso); }
  .product-grid{ display:grid; grid-template-columns:repeat(auto-fill,minmax(190px,1fr)); gap:16px; }
  .product-card{ background:var(--glass-strong); border:1px solid var(--glass-border); border-radius:16px; padding:16px; cursor:pointer; transition:transform 0.18s ease, box-shadow 0.18s ease; position:relative; overflow:hidden; }
  .product-card:hover{ transform:translateY(-4px); box-shadow:var(--shadow-lift); }
  .product-card.out{ opacity:0.5; cursor:not-allowed; }
  .product-card.out:hover{ transform:none; box-shadow:none; }
  .product-img-box{ width:100%; height:110px; border-radius:12px; margin-bottom:12px; overflow:hidden; background:var(--latte-light); }
  .product-img-box img{ width:100%; height:100%; object-fit:cover; }
  .product-name{ font-weight:600; font-size:14.5px; line-height:1.3; margin-bottom:4px;}
  .product-price{ font-family:'JetBrains Mono',monospace; font-size:14px; color:var(--coffee-dark); font-weight:600;}
  .product-stock{ font-size:11px; margin-top:6px; color:var(--espresso-45); }
  .stock-badge{ position:absolute; top:10px; right:10px; font-size:10px; font-weight:700; padding:3px 8px; border-radius:999px; background:var(--rust-bg); color:var(--rust); letter-spacing:0.02em; z-index:2; }
  .cat-pill{ position:absolute; top:10px; left:10px; font-size:9.5px; font-weight:700; padding:3px 8px; border-radius:999px; letter-spacing:0.03em; text-transform:uppercase; z-index:2; }
  .cat-pill.minuman{ background:#e2ecf5; color:#3d6b96; }
  .cat-pill.makanan{ background:var(--sage-bg); color:var(--sage); }
  .receipt{ position:sticky; top:32px; background:#fffdf9; border-radius:14px 14px 0 0; box-shadow:var(--shadow-lift); padding:26px 22px 20px; font-family:'JetBrains Mono',monospace; }
  .receipt-zigzag{
    height:14px; background:#fffdf9; -webkit-mask: linear-gradient(-45deg, transparent 8px, #000 0) bottom left, linear-gradient(45deg, transparent 8px, #000 0) bottom right; -webkit-mask-size:16px 16px; -webkit-mask-repeat:repeat-x; -webkit-mask-position:bottom; mask: linear-gradient(-45deg, transparent 8px, #000 0) bottom left, linear-gradient(45deg, transparent 8px, #000 0) bottom right; mask-size:16px 16px; mask-repeat:repeat-x; box-shadow:var(--shadow-lift); margin-bottom:20px;
  }
  .receipt-head{ text-align:center; margin-bottom:14px; }
  .receipt-head .shop{ font-family:'Fraunces',serif; font-size:19px; font-weight:600; letter-spacing:0.02em;}
  .receipt-head .sub{ font-size:10.5px; color:var(--espresso-45); margin-top:2px;}
  .receipt-divider{ border:none; border-top:1.5px dashed var(--line); margin:14px 0; }
  .cart-empty{ text-align:center; padding:30px 10px; color:var(--espresso-45); font-size:12.5px; font-family:'Inter',sans-serif;}
  .cart-empty .em{ font-size:30px; display:block; margin-bottom:8px;}
  .cart-items{ display:flex; flex-direction:column; gap:12px; max-height:260px; overflow-y:auto; padding-right:4px;}
  .cart-item{ display:flex; align-items:center; gap:8px; font-size:12.5px; }
  .cart-item-name{ flex:1; font-family:'Inter',sans-serif; font-weight:500; }
  .cart-item-name small{ display:block; color:var(--espresso-45); font-family:'JetBrains Mono',monospace; font-size:11px; margin-top:2px;}
  .qty-ctrl{ display:flex; align-items:center; gap:6px; }
  .qty-ctrl button{ width:20px; height:20px; border-radius:6px; border:1px solid var(--line); background:#fff; cursor:pointer; font-size:12px; display:flex; align-items:center; justify-content:center; color:var(--espresso-70); }
  .cart-item-total{ width:64px; text-align:right; font-weight:600; }
  .cart-remove{ color:var(--rust); cursor:pointer; font-size:13px; padding:0 2px; }
  .receipt-row{ display:flex; justify-content:space-between; font-size:13px; margin:6px 0; }
  .receipt-row.total{ font-size:16px; font-weight:700; margin-top:10px; }
  .pay-methods{ display:flex; gap:8px; margin:16px 0 4px; }
  .pay-method{ flex:1; text-align:center; padding:9px 6px; border-radius:10px; border:1.5px solid var(--line); cursor:pointer; font-size:12px; font-weight:600; font-family:'Inter',sans-serif; color:var(--espresso-70); }
  .pay-method.active{ border-color:var(--coffee); background:rgba(138,90,52,0.08); color:var(--coffee-dark); }
  .qris-box{ text-align:center; margin:14px 0; padding:16px; background:var(--bg-warm); border-radius:12px; }
  .qris-box img{ width:150px; height:150px; border-radius:8px; background:#fff; padding:6px; object-fit: contain; }
  .qris-box .caption{ font-family:'Inter',sans-serif; font-size:11px; color:var(--espresso-45); margin-top:8px; }
  .receipt .btn-primary{ width:100%; margin-top:14px; padding:13px; font-size:14px; }
  .toast{ position:fixed; bottom:28px; left:50%; transform:translateX(-50%) translateY(20px); background:var(--espresso); color:#fff; padding:14px 24px; border-radius:12px; font-size:13.5px; font-weight:500; box-shadow:0 10px 30px rgba(0,0,0,0.25); opacity:0; pointer-events:none; transition:all 0.3s ease; z-index:100; display:flex; align-items:center; gap:10px; }
  .toast.show{ opacity:1; transform:translateX(-50%) translateY(0); }
  .table-wrap{ border-radius:var(--radius); overflow:hidden; }
  table.data-table{ width:100%; border-collapse:collapse; font-size:13.5px; }
  .data-table th{ text-align:left; padding:14px 16px; background:rgba(138,90,52,0.06); color:var(--espresso-70); font-size:11px; text-transform:uppercase; letter-spacing:0.05em; font-weight:700; }
  .data-table td{ padding:13px 16px; border-top:1px solid var(--line); vertical-align:middle;}
  .data-table tr:hover td{ background:rgba(255,255,255,0.5); }
  .prod-cell{ display:flex; align-items:center; gap:10px; }
  .prod-img-sm{ width:36px; height:36px; border-radius:9px; object-fit:cover; flex-shrink:0;}
  .stock-cell{ display:flex; align-items:center; gap:8px; }
  .stock-num{ font-family:'JetBrains Mono',monospace; font-weight:700; min-width:26px; text-align:center; }
  .stock-num.low{ color:var(--rust); }
  .cat-tag{ font-size:10.5px; font-weight:700; padding:3px 9px; border-radius:999px; text-transform:uppercase; letter-spacing:0.03em;}
  .cat-tag.minuman{ background:#e2ecf5; color:#3d6b96; }
  .cat-tag.makanan{ background:var(--sage-bg); color:var(--sage); }
  .row-actions{ display:flex; gap:6px; }
  .modal-overlay{ position:fixed; inset:0; background:rgba(43,28,18,0.35); backdrop-filter:blur(4px); display:none; align-items:center; justify-content:center; z-index:200; padding:20px; }
  .modal-overlay.show{ display:flex; }
  .modal{ background:#fffefb; border-radius:20px; padding:28px; width:100%; max-width:420px; box-shadow:0 30px 70px rgba(0,0,0,0.25); max-height:90vh; overflow-y:auto; }
  .modal h3{ font-family:'Fraunces',serif; font-size:21px; margin-bottom:18px; }
  .field{ margin-bottom:14px; }
  .field label{ display:block; font-size:12px; font-weight:600; color:var(--espresso-70); margin-bottom:6px; }
  .field input, .field select, .field textarea{ width:100%; padding:10px 12px; border-radius:10px; border:1.5px solid var(--line); font-family:'Inter',sans-serif; font-size:13.5px; background:#fff; color:var(--espresso); }
  .field input:focus, .field select:focus, .field textarea:focus{ outline:none; border-color:var(--coffee); }
  .field-row{ display:flex; gap:10px; }
  .field-row .field{ flex:1; }
  .modal-actions { display:flex; gap:10px; margin-top:20px; }
  .modal-actions .btn{ flex:1; }
  .stat-grid{ display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px; }
  .stat-card{ padding:20px; }
  .stat-card .label{ font-size:11.5px; color:var(--espresso-45); text-transform:uppercase; letter-spacing:0.05em; font-weight:600; margin-bottom:8px;}
  .stat-card .value{ font-family:'Fraunces',serif; font-size:26px; font-weight:600; }
  .stat-card .delta{ font-size:11.5px; margin-top:6px; color:var(--sage); font-weight:600;}
  .report-grid{ display:grid; grid-template-columns:1.3fr 1fr; gap:20px; align-items:start; }
  .panel-pad{ padding:24px; }
  .panel-title{ font-family:'Fraunces',serif; font-size:18px; font-weight:600; margin-bottom:18px; }
  .bar-row{ display:flex; align-items:center; gap:12px; margin-bottom:14px; }
  .bar-label{ width:150px; font-size:12.5px; font-weight:500; flex-shrink:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;}
  .bar-track{ flex:1; height:10px; background:var(--bg-warm); border-radius:999px; overflow:hidden; }
  .bar-fill{ height:100%; border-radius:999px; background:linear-gradient(90deg,var(--coffee),var(--latte)); }
  .bar-value{ width:80px; text-align:right; font-family:'JetBrains Mono',monospace; font-size:12px; font-weight:600; flex-shrink:0;}
  .cat-split{ display:flex; gap:16px; }
  .split-item{ flex:1; text-align:center; padding:18px 10px; border-radius:14px; }
  .split-item.minuman{ background:#e2ecf5; }
  .split-item.makanan{ background:var(--sage-bg); }
  .split-item .pct{ font-family:'Fraunces',serif; font-size:28px; font-weight:600; }
  .split-item .lbl{ font-size:11.5px; text-transform:uppercase; letter-spacing:0.04em; font-weight:600; margin-top:2px; }
  .tx-list{ display:flex; flex-direction:column; gap:0; max-height:340px; overflow-y:auto; }
  .tx-row{ display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px solid var(--line); font-size:13px; }
  .tx-meta{ color:var(--espresso-45); font-size:11px; margin-top:2px; }
  .tx-amt{ font-family:'JetBrains Mono',monospace; font-weight:700; }
  .qris-layout{ display:grid; grid-template-columns:380px 1fr; gap:24px; align-items:start; }
  .qris-preview{ padding:30px; text-align:center; }
  .qris-preview img{ width:220px; height:220px; border-radius:14px; background:#fff; padding:10px; box-shadow:var(--shadow-soft); object-fit:contain; }
  .qris-preview .shopname{ font-family:'Fraunces',serif; font-size:18px; font-weight:600; margin-top:16px; }
  .qris-preview .merchant{ font-size:12px; color:var(--espresso-45); margin-top:4px; }
  .upload-zone{ margin-top:16px; border:1.5px dashed var(--line); border-radius:12px; padding:16px; cursor:pointer; font-size:12.5px; color:var(--espresso-45); text-align:center; }
  .upload-zone:hover{ border-color:var(--coffee); color:var(--coffee-dark); }
  .trend-chart{ display:flex; align-items:flex-end; gap:10px; height:180px; padding-top:10px; }
  .trend-col{ flex:1; display:flex; flex-direction:column; align-items:center; justify-content:flex-end; height:100%; gap:8px; }
  .trend-bar-wrap{ flex:1; width:100%; display:flex; align-items:flex-end; justify-content:center; }
  .trend-bar{ width:60%; min-height:4px; border-radius:8px 8px 4px 4px; background:linear-gradient(180deg,var(--latte),var(--coffee)); position:relative; transition:height 0.4s ease; }
  .trend-bar.today{ background:linear-gradient(180deg,var(--latte-light),var(--coffee-dark)); }
  .trend-val{ font-family:'JetBrains Mono',monospace; font-size:10px; color:var(--espresso-45); white-space:nowrap; }
  .trend-day{ font-size:11px; font-weight:600; color:var(--espresso-70); }
  .low-stock-row{ display:flex; align-items:center; gap:10px; padding:10px 0; border-bottom:1px solid var(--line); font-size:13px; }
  .low-stock-row .lsr-name{ flex:1; font-weight:500; }
  .low-stock-row .lsr-stock{ font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--rust); font-size:12.5px; }
  .empty-state{ text-align:center; padding:60px 20px; color:var(--espresso-45); }
  .empty-state .em{ font-size:44px; display:block; margin-bottom:14px; }
  ::-webkit-scrollbar{ width:8px; height:8px; }
  ::-webkit-scrollbar-thumb{ background:var(--latte); border-radius:999px; }
  @media (max-width:980px){
    .kasir-layout, .report-grid, .qris-layout{ grid-template-columns:1fr; }
    .receipt{ position:static; }
    .stat-grid{ grid-template-columns:repeat(2,1fr); }
  }
  @media (max-width:760px){
    .sidebar{ display:none; }
    .main{ padding:20px 16px 90px; }
    .bottom-nav{ display:flex; position:fixed; bottom:0; left:0; right:0; z-index:50; background:var(--glass-strong); backdrop-filter:blur(20px); border-top:1px solid var(--glass-border); padding:10px 6px calc(10px + env(safe-area-inset-bottom)); justify-content:space-around; }
    .bn-item{ display:flex; flex-direction:column; align-items:center; gap:3px; font-size:10px; color:var(--espresso-45); cursor:pointer; font-weight:600; }
    .bn-item .ic{ font-size:19px; }
    .bn-item.active{ color:var(--coffee-dark); }
    .stat-grid{ grid-template-columns:1fr 1fr; }
    .page-title{ font-size:26px; }
  }
</style>
</head>
<body>

<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<div class="app">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="brand">
      <img src="assets/images/logo.jpg" alt="Logo" class="brand-mark-img" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'44\' height=\'44\'><rect width=\'44\' height=\'44\' fill=\'%238a5a34\'/><text x=\'12\' y=\'28\' fill=\'white\' font-size=\'20\'>☕</text></svg>'">
      <div class="brand-text">
        <div class="name" id="sideShopName">Kopi Kuylah</div>
        <div class="tag">Kasir Digital UMKM</div>
      </div>
    </div>
    <div class="nav-item active" data-view="dashboard"><span class="ic">🧭</span> Dashboard</div>
    <div class="nav-item" data-view="kasir"><span class="ic">🧾</span> Kasir</div>
    <div class="nav-item" data-view="produk"><span class="ic">📦</span> Produk & Stok</div>
    <div class="nav-item" data-view="laporan"><span class="ic">📊</span> Laporan</div>
    <div class="nav-item" data-view="qris"><span class="ic">🔗</span> QRIS</div>
    <div class="sidebar-foot">Kopi Kuylah POS · Terintegrasi penuh dengan Database MySQL.</div>
  </aside>

  <!-- MAIN -->
  <main class="main">

    <!-- ===== DASHBOARD ===== -->
    <section class="view active" id="view-dashboard">
      <div class="page-header">
        <div>
          <div class="eyebrow">Analisis</div>
          <div class="page-title">Dashboard Penjualan</div>
          <div class="page-sub">Ringkasan performa hari ini dan tren 7 hari terakhir.</div>
        </div>
      </div>
      <div class="stat-grid">
        <div class="glass-panel stat-card">
          <div class="label">Pendapatan Hari Ini</div>
          <div class="value" id="dashTodayRevenue">Rp0</div>
          <div class="delta" id="dashTodayDelta"></div>
        </div>
        <div class="glass-panel stat-card">
          <div class="label">Transaksi Hari Ini</div>
          <div class="value" id="dashTodayTx">0</div>
        </div>
        <div class="glass-panel stat-card">
          <div class="label">Pendapatan 7 Hari</div>
          <div class="value" id="dashWeekRevenue">Rp0</div>
        </div>
        <div class="glass-panel stat-card">
          <div class="label">Stok Menipis</div>
          <div class="value" id="dashLowStockCount">0</div>
          <div class="delta" id="dashLowStockDelta" style="color:var(--rust);"></div>
        </div>
      </div>
      <div class="report-grid">
        <div class="glass-panel panel-pad">
          <div class="panel-title">Tren Pendapatan 7 Hari Terakhir</div>
          <div class="trend-chart" id="trendChart"></div>
        </div>
        <div class="glass-panel panel-pad">
          <div class="panel-title">Peringatan Stok Menipis</div>
          <div id="lowStockList"></div>
        </div>
      </div>
      <div class="report-grid" style="margin-top:20px;">
        <div class="glass-panel panel-pad">
          <div class="panel-title">Produk Terlaris (Semua Waktu)</div>
          <div id="dashBestSeller"></div>
        </div>
        <div class="glass-panel panel-pad">
          <div class="panel-title">Komposisi Kategori</div>
          <div class="cat-split" id="dashCatSplit"></div>
        </div>
      </div>
    </section>

    <!-- ===== KASIR ===== -->
    <section class="view" id="view-kasir">
      <div class="page-header">
        <div>
          <div class="eyebrow">Transaksi</div>
          <div class="page-title">Kasir</div>
          <div class="page-sub">Pilih menu, atur jumlah, lalu selesaikan pembayaran.</div>
        </div>
      </div>
      <div class="kasir-layout">
        <div>
          <div class="cat-tabs" id="catTabs">
            <div class="cat-tab active" data-cat="semua">Semua</div>
            <div class="cat-tab" data-cat="minuman">Minuman</div>
            <div class="cat-tab" data-cat="makanan">Makanan</div>
          </div>
          <div class="product-grid" id="productGrid"></div>
        </div>
        <div>
          <div class="receipt" id="receiptBox">
            <div class="receipt-head">
              <div class="shop" id="receiptShopName">Kopi Kuylah</div>
              <div class="sub">Struk Pesanan</div>
            </div>
            <hr class="receipt-divider">
            <div id="cartArea"></div>
          </div>
          <div class="receipt-zigzag"></div>
        </div>
      </div>
    </section>

    <!-- ===== PRODUK & STOK ===== -->
    <section class="view" id="view-produk">
      <div class="page-header">
        <div>
          <div class="eyebrow">Inventori</div>
          <div class="page-title">Produk & Stok</div>
          <div class="page-sub">Kelola menu, harga, dan jumlah stok makanan/minuman.</div>
        </div>
        <button class="btn btn-primary" id="btnAddProduct">+ Tambah Produk</button>
      </div>
      <div class="glass-panel table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Stok</th>
              <th style="text-align:right;">Aksi</th>
            </tr>
          </thead>
          <tbody id="produkTableBody"></tbody>
        </table>
      </div>
    </section>

    <!-- ===== LAPORAN ===== -->
    <section class="view" id="view-laporan">
      <div class="page-header">
        <div>
          <div class="eyebrow">Rekapan</div>
          <div class="page-title">Laporan Keuntungan</div>
          <div class="page-sub">Ringkasan penjualan dari semua transaksi tercatat di database.</div>
        </div>
      </div>
      <div class="stat-grid">
        <div class="glass-panel stat-card">
          <div class="label">Total Pendapatan</div>
          <div class="value" id="statRevenue">Rp0</div>
        </div>
        <div class="glass-panel stat-card">
          <div class="label">Total Transaksi</div>
          <div class="value" id="statTxCount">0</div>
        </div>
        <div class="glass-panel stat-card">
          <div class="label">Item Terjual</div>
          <div class="value" id="statItemsSold">0</div>
        </div>
        <div class="glass-panel stat-card">
          <div class="label">Rata-rata / Transaksi</div>
          <div class="value" id="statAvg">Rp0</div>
        </div>
      </div>
      <div class="report-grid">
        <div class="glass-panel panel-pad">
          <div class="panel-title">Produk Terlaris</div>
          <div id="bestSellerList"></div>
          <hr class="receipt-divider" style="margin:20px 0 16px;">
          <div class="panel-title" style="margin-bottom:14px;">Komposisi Kategori</div>
          <div class="cat-split" id="catSplit"></div>
        </div>
        <div class="glass-panel panel-pad">
          <div class="panel-title">Riwayat Transaksi Terbaru</div>
          <div class="tx-list" id="txList"></div>
        </div>
      </div>
    </section>

    <!-- ===== QRIS ===== -->
    <section class="view" id="view-qris">
      <div class="page-header">
        <div>
          <div class="eyebrow">Pembayaran</div>
          <div class="page-title">Pengaturan QRIS</div>
          <div class="page-sub">Atur nama toko dan unggah gambar kode QRIS resmi merchant Anda.</div>
        </div>
      </div>
      <div class="qris-layout">
        <div class="glass-panel qris-preview">
          <img id="qrisImg" src="assets/images/qris.png" alt="QRIS">
          <div class="shopname" id="qrisShopName">Kopi Kuylah</div>
          <div class="merchant" id="qrisMerchantId">NMID: -</div>
        </div>
        <div class="glass-panel panel-pad">
          <form id="qrisForm" enctype="multipart/form-data">
            <div class="panel-title">Data Penerima Pembayaran</div>
            <div class="field">
              <label>Nama Toko / Usaha</label>
              <input type="text" id="inputShopName" name="shopName" placeholder="Kopi Kuylah">
            </div>
            <div class="field-row">
              <div class="field">
                <label>Nama Pemilik Rekening</label>
                <input type="text" id="inputOwnerName" name="ownerName" placeholder="Nama pemilik Rekening/E-wallet">
              </div>
              <div class="field">
                <label>No. Rekening / e-Wallet</label>
                <input type="text" id="inputAccountNo" name="accountNo" placeholder="08xxxxxxxxxx">
              </div>
            </div>
            <p style="font-size:12px; color:var(--espresso-45); margin:6px 0 16px; line-height:1.6;">
              Untuk transaksi QRIS yang valid, klik area unggah di bawah untuk memilih file gambar QRIS asli merchant toko Anda. Gambar tersebut akan otomatis disimpan ke server dan menggantikan QR code dinamis bawaan.
            </p>
            <div class="upload-zone" id="uploadZone">📎 Klik untuk unggah gambar QRIS asli (PNG/JPG)</div>
            <input type="file" id="qrisFileInput" name="qrisFile" accept="image/*" style="display:none;">
            <div class="modal-actions" style="margin-top:18px;">
              <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
              <button type="button" class="btn btn-outline" id="btnClearQrisImg">Hapus Gambar Unggahan</button>
            </div>
          </form>
        </div>
      </div>
    </section>

  </main>
</div>

<!-- Bottom nav (mobile) -->
<nav class="bottom-nav">
  <div class="bn-item active" data-view="dashboard"><span class="ic">🧭</span>Dashboard</div>
  <div class="bn-item" data-view="kasir"><span class="ic">🧾</span>Kasir</div>
  <div class="bn-item" data-view="produk"><span class="ic">📦</span>Stok</div>
  <div class="bn-item" data-view="laporan"><span class="ic">📊</span>Laporan</div>
  <div class="bn-item" data-view="qris"><span class="ic">🔗</span>QRIS</div>
</nav>

<!-- Product modal -->
<div class="modal-overlay" id="productModalOverlay">
  <div class="modal">
    <h3 id="productModalTitle">Tambah Produk</h3>
    <form id="productForm" enctype="multipart/form-data">
      <input type="hidden" id="editProductId" name="id">
      <div class="field">
        <label>Nama Produk</label>
        <input type="text" id="fName" name="name" placeholder="Contoh: Kopi Susu Gula Aren" required>
      </div>
      <div class="field-row">
        <div class="field">
          <label>Kategori</label>
          <select id="fCategory" name="category">
            <option value="minuman">Minuman</option>
            <option value="makanan">Makanan</option>
          </select>
        </div>
        <div class="field">
          <label>Harga (Rp)</label>
          <input type="number" id="fPrice" name="price" placeholder="15000" min="0" required>
        </div>
      </div>
      <div class="field">
        <label>Stok</label>
        <input type="number" id="fStock" name="stock" placeholder="20" min="0" required>
      </div>
      <div class="field">
        <label>Foto Menu Produk</label>
        <input type="file" id="fImage" name="image" accept="image/*">
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" id="btnCancelProduct">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Produk</button>
      </div>
    </form>
  </div>
</div>

<div class="toast" id="toast"><span id="toastIcon">✓</span><span id="toastMsg">Berhasil</span></div>

<script>
(function(){
  "use strict";

  var state = { products: [], transactions: [], settings: {}, cart: {}, activeCat: "semua", activePayment: "qris" };

  function loadState(){
    fetch('process.php?action=get_state')
      .then(res => res.json())
      .then(data => {
          state.products = data.products;
          state.transactions = data.transactions;
          state.settings = data.settings;
          
          document.getElementById("sideShopName").textContent = state.settings.shopName;
          document.getElementById("receiptShopName").textContent = state.settings.shopName;

          renderDashboard();
          renderProductGrid();
          renderCart();
          renderProdukTable();
          renderQrisView();
      })
      .catch(err => console.error("Gagal mengambil data dari database:", err));
  }

  function fmtRupiah(n){ return "Rp" + Math.round(n||0).toLocaleString("id-ID"); }

  function showToast(msg, icon){
    var t = document.getElementById("toast");
    document.getElementById("toastMsg").textContent = msg;
    document.getElementById("toastIcon").textContent = icon || "✓";
    t.classList.add("show");
    clearTimeout(t._timer);
    t._timer = setTimeout(function(){ t.classList.remove("show"); }, 2400);
  }

  function switchView(name){
    document.querySelectorAll(".view").forEach(v => v.classList.remove("active"));
    document.getElementById("view-" + name).classList.add("active");
    document.querySelectorAll(".nav-item").forEach(n => n.classList.toggle("active", n.dataset.view === name));
    document.querySelectorAll(".bn-item").forEach(n => n.classList.toggle("active", n.dataset.view === name));
    if(name === "dashboard") renderDashboard();
    if(name === "laporan") renderLaporan();
    if(name === "produk") renderProdukTable();
    if(name === "qris") renderQrisView();
  }

  document.querySelectorAll(".nav-item, .bn-item").forEach(el => {
    el.addEventListener("click", () => switchView(el.dataset.view));
  });

  // ---------------- KASIR ----------------
  function renderProductGrid(){
    var grid = document.getElementById("productGrid");
    grid.innerHTML = "";
    var list = state.products.filter(p => state.activeCat === "semua" || p.category === state.activeCat);
    
    if(list.length === 0){
      grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1;"><span class="em">🗂️</span>Belum ada produk.</div>';
      return;
    }
    list.forEach(p => {
      var out = p.stock <= 0;
      var card = document.createElement("div");
      card.className = "product-card" + (out ? " out" : "");
      card.innerHTML =
        '<div class="cat-pill ' + p.category + '">' + (p.category === "minuman" ? "Minuman" : "Makanan") + '</div>' +
        (out ? '<div class="stock-badge">Habis</div>' : (p.stock <= 5 ? '<div class="stock-badge">Sisa ' + p.stock + '</div>' : '')) +
        '<div class="product-img-box"><img src="' + p.image_url + '" alt="' + p.name + '" onerror="this.src=\'data:image/svg+xml;utf8,<svg fill=\'%23ece1d1\' xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\'><rect width=\'100\' height=\'100\' fill=\'%23ece1d1\'/><text x=\'38\' y=\'58\' font-size=\'24\'>☕</text></svg>\'"></div>' +
        '<div class="product-name">' + p.name + '</div>' +
        '<div class="product-price">' + fmtRupiah(p.price) + '</div>' +
        '<div class="product-stock">Stok: ' + p.stock + '</div>';
      if(!out){ card.addEventListener("click", () => addToCart(p.id)); }
      grid.appendChild(card);
    });
  }

  document.getElementById("catTabs").addEventListener("click", e => {
    var tab = e.target.closest(".cat-tab");
    if(!tab) return;
    document.querySelectorAll(".cat-tab").forEach(t => t.classList.remove("active"));
    tab.classList.add("active");
    state.activeCat = tab.dataset.cat;
    renderProductGrid();
  });

  function addToCart(pid){
    var p = state.products.find(x => x.id === pid);
    if(!p) return;
    var inCart = state.cart[pid] || 0;
    if(inCart >= p.stock){ showToast("Stok tidak mencukupi", "⚠️"); return; }
    state.cart[pid] = inCart + 1;
    renderCart();
  }

  function changeQty(pid, delta){
    var p = state.products.find(x => x.id === pid);
    var next = (state.cart[pid] || 0) + delta;
    if(next <= 0) { delete state.cart[pid]; }
    else if(p && next > p.stock){ showToast("Stok melebihi batas", "⚠️"); return; }
    else { state.cart[pid] = next; }
    renderCart();
  }

  function renderCart(){
    var area = document.getElementById("cartArea");
    var ids = Object.keys(state.cart);
    if(ids.length === 0){
      area.innerHTML = '<div class="cart-empty"><span class="em">🧾</span>Belum ada item.<br>Pilih menu makanan/minuman.</div>';
      return;
    }
    var html = '<div class="cart-items">';
    ids.forEach(pid => {
      var p = state.products.find(x => x.id === pid);
      if(!p) return;
      var qty = state.cart[pid];
      html += '<div class="cart-item">' +
        '<div class="cart-item-name">' + p.name + '<small>' + fmtRupiah(p.price) + ' × ' + qty + '</small></div>' +
        '<div class="qty-ctrl">' +
          '<button data-act="dec" data-pid="' + pid + '">−</button>' +
          '<span>' + qty + '</span>' +
          '<button data-act="inc" data-pid="' + pid + '">+</button>' +
        '</div>' +
        '<div class="cart-item-total">' + fmtRupiah(p.price * qty) + '</div>' +
        '<div class="cart-remove" data-act="rm" data-pid="' + pid + '">✕</div>' +
      '</div>';
    });
    html += '</div>';

    var total = 0;
    ids.forEach(pid => { var p = state.products.find(x => x.id === pid); if(p) total += p.price * state.cart[pid]; });

    html += '<hr class="receipt-divider">';
    html += '<div class="receipt-row"><span>Subtotal</span><span>' + fmtRupiah(total) + '</span></div>';
    html += '<div class="receipt-row total"><span>Total</span><span>' + fmtRupiah(total) + '</span></div>';
    html += '<div class="pay-methods">' +
      '<div class="pay-method ' + (state.activePayment === "tunai" ? "active" : "") + '" data-pay="tunai">💵 Tunai</div>' +
      '<div class="pay-method ' + (state.activePayment === "qris" ? "active" : "") + '" data-pay="qris">🔗 QRIS</div>' +
    '</div>';

    if(state.activePayment === "qris"){
      var qrisUrl = state.settings.qrisImageData + '?t=' + Date.now();
      html += '<div class="qris-box">' +
        '<img src="' + qrisUrl + '" alt="QRIS Usaha" onerror="this.src=\'data:image/svg+xml;utf8,<svg fill=\'%23b4543a\' xmlns=\'http://www.w3.org/2000/svg\' width=\'150\' height=\'150\'><rect width=\'150\' height=\'150\' fill=\'%23f3ece2\'/><text x=\'25\' y=\'85\' font-size=\'14\'>QRIS BELUM DIUNGGAH</text></svg>\'">' +
        '<div class="caption">Pindai QRIS Resmi Usaha<br>a.n. ' + (state.settings.ownerName || state.settings.shopName) + '</div>' +
      '</div>';
    }
    html += '<button class="btn btn-primary" id="btnCheckout">Selesaikan Transaksi</button>';
    area.innerHTML = html;
  }

  document.getElementById("cartArea").addEventListener("click", e => {
    var btn = e.target.closest("[data-act]");
    if(btn){
      var pid = btn.dataset.pid;
      if(btn.dataset.act === "inc") changeQty(pid, 1);
      if(btn.dataset.act === "dec") changeQty(pid, -1);
      if(btn.dataset.act === "rm") { delete state.cart[pid]; renderCart(); }
      return;
    }
    var pay = e.target.closest("[data-pay]");
    if(pay){ state.activePayment = pay.dataset.pay; renderCart(); return; }
    if(e.target.id === "btnCheckout") checkoutTrans();
  });

  function checkoutTrans(){
    if(Object.keys(state.cart).length === 0) return;
    
    // Hitung total belanja riil saat ini untuk dilempar ke pop-up notifikasi toast
    var totalBelanja = 0;
    Object.keys(state.cart).forEach(pid => { 
      var p = state.products.find(x => x.id === pid); 
      if(p) totalBelanja += p.price * state.cart[pid]; 
    });

    fetch('process.php?action=checkout', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ cart: state.cart, payment: state.activePayment })
    }).then(res => res.json())
      .then(res => {
        if(res.success){
          // 1. Kosongkan keranjang belanja secara total
          state.cart = {}; 
          
          // 2. Munculkan pop-up pemberitahuan sukses beserta nominal di layar bawah tengah
          showToast("Transaksi Berhasil! " + fmtRupiah(totalBelanja), "✅");
          
          // 3. Muat ulang kondisi inventori terkini ke layar
          loadState();
        } else {
          showToast(res.message || "Gagal memproses transaksi", "⚠️");
        }
      })
      .catch(err => {
        console.error("Error saat transaksi:", err);
        showToast("Koneksi server terputus", "❌");
      });
  }

  // ---------------- INVENTORI ----------------
  function renderProdukTable(){
    var tbody = document.getElementById("produkTableBody");
    tbody.innerHTML = "";
    if(state.products.length === 0){
      tbody.innerHTML = '<tr><td colspan="5"><div class="empty-state">Belum ada produk.</div></td></tr>';
      return;
    }
    state.products.forEach(p => {
      var tr = document.createElement("tr");
      var low = p.stock <= 5;
      tr.innerHTML =
        '<td><div class="prod-cell"><img class="prod-img-sm" src="' + p.image_url + '" onerror="this.src=\'data:image/svg+xml;utf8,<svg fill=\'%23ece1d1\' xmlns=\'http://www.w3.org/2000/svg\' width=\'36\' height=\'36\'><rect width=\'36\' height=\'36\' fill=\'%23ece1d1\'/></svg>\'"><div>' + p.name + '</div></div></td>' +
        '<td><span class="cat-tag ' + p.category + '">' + p.category + '</span></td>' +
        '<td>' + fmtRupiah(p.price) + '</td>' +
        '<td><div class="stock-cell">' +
            '<button class="icon-btn" data-act="qdec" data-pid="' + p.id + '">−</button>' +
            '<span class="stock-num ' + (low ? "low" : "") + '">' + p.stock + '</span>' +
            '<button class="icon-btn" data-act="qinc" data-pid="' + p.id + '">+</button>' +
        '</div></td>' +
        '<td><div class="row-actions" style="justify-content:flex-end;">' +
            '<button class="btn btn-ghost btn-sm" data-act="edit" data-pid="' + p.id + '">Edit</button>' +
            '<button class="btn btn-danger btn-sm" data-act="del" data-pid="' + p.id + '">Hapus</button>' +
        '</div></td>';
      tbody.appendChild(tr);
    });
  }

  document.getElementById("produkTableBody").addEventListener("click", e => {
    var btn = e.target.closest("[data-act]");
    if(!btn) return;
    var pid = btn.dataset.pid;
    var act = btn.dataset.act;
    
    if(act === 'qinc' || act === 'qdec') {
      var delta = act === 'qinc' ? 1 : -1;
      var fd = new FormData();
      fd.append('pid', pid);
      fd.append('delta', delta);
      fetch('process.php?action=adjust_stock', { method: 'POST', body: fd })
        .then(() => loadState());
    } else if(act === 'edit') {
      var p = state.products.find(x => x.id === pid);
      if(!p) return;
      document.getElementById("productModalTitle").textContent = "Edit Produk";
      document.getElementById("editProductId").value = p.id;
      document.getElementById("fName").value = p.name;
      document.getElementById("fCategory").value = p.category;
      document.getElementById("fPrice").value = p.price;
      document.getElementById("fStock").value = p.stock;
      document.getElementById("productModalOverlay").classList.add("show");
    } else if(act === 'del') {
      if(confirm("Hapus produk ini secara permanen?")) {
        fetch('process.php?action=delete_product&pid=' + pid)
          .then(() => loadState());
      }
    }
  });

  document.getElementById("btnAddProduct").addEventListener("click", () => {
    document.getElementById("productForm").reset();
    document.getElementById("editProductId").value = "";
    document.getElementById("productModalTitle").textContent = "Tambah Produk";
    document.getElementById("productModalOverlay").classList.add("show");
  });

  document.getElementById("btnCancelProduct").addEventListener("click", () => {
    document.getElementById("productModalOverlay").classList.remove("show");
  });

  document.getElementById("productForm").addEventListener("submit", e => {
    e.preventDefault();
    var fd = new FormData(e.target);
    fetch('process.php?action=save_product', { method: 'POST', body: fd })
      .then(res => res.json())
      .then(res => {
         if(res.success){
           document.getElementById("productModalOverlay").classList.remove("show");
           showToast("Data menu berhasil disimpan!", "✅");
           loadState();
         }
      });
  });

  // ---------------- DASHBOARD & REPORT ----------------
  function renderDashboard(){
    var todayStart = new Date(); todayStart.setHours(0,0,0,0); todayStart = todayStart.getTime();
    var weekStart = todayStart - 6 * 86400000;

    var todayRevenue = 0, todayTx = 0, weekRevenue = 0;
    var bestSeller = {};
    var catRevenue = { minuman:0, makanan:0 };
    var dayRevenue = {};

    state.transactions.forEach(tx => {
      var day = new Date(parseInt(tx.time)); day.setHours(0,0,0,0); day = day.getTime();
      if(day === todayStart){ todayRevenue += parseInt(tx.total); todayTx++; }
      if(day >= weekStart){ weekRevenue += parseInt(tx.total); }
      dayRevenue[day] = (dayRevenue[day]||0) + parseInt(tx.total);
      
      tx.items.forEach(it => {
        bestSeller[it.name] = (bestSeller[it.name]||0) + parseInt(it.qty);
        catRevenue[it.category] = (catRevenue[it.category]||0) + (parseInt(it.qty) * parseInt(it.price));
      });
    });

    document.getElementById("dashTodayRevenue").textContent = fmtRupiah(todayRevenue);
    document.getElementById("dashTodayTx").textContent = todayTx;
    document.getElementById("dashWeekRevenue").textContent = fmtRupiah(weekRevenue);

    var lowStockItems = state.products.filter(p => parseInt(p.stock) <= 5);
    document.getElementById("dashLowStockCount").textContent = lowStockItems.length;

    var trendHtml = "";
    for(var i = 6; i >= 0; i--){
      var dayTs = todayStart - i * 86400000;
      var rev = dayRevenue[dayTs] || 0;
      var d = new Date(dayTs);
      var heightPct = rev > 0 ? Math.min(100, Math.max(10, (rev / 500000) * 100)) : 4; 
      trendHtml += '<div class="trend-col">' +
        '<div class="trend-val">' + (rev > 0 ? fmtRupiah(rev) : "") + '</div>' +
        '<div class="trend-bar-wrap"><div class="trend-bar' + (i===0 ? " today" : "") + '" style="height:' + heightPct + '%"></div></div>' +
        '<div class="trend-day">' + d.toLocaleDateString("id-ID",{weekday:"short"}) + '</div>' +
      '</div>';
    }
    document.getElementById("trendChart").innerHTML = trendHtml;

    var lsHtml = "";
    if(lowStockItems.length === 0) {
      lsHtml = '<div class="empty-state" style="padding:20px;">✅ Semua stok aman.</div>';
    } else {
      lowStockItems.forEach(p => {
        lsHtml += '<div class="low-stock-row"><div class="lsr-name">' + p.name + '</div><div class="lsr-stock">Sisa ' + p.stock + '</div></div>';
      });
    }
    document.getElementById("lowStockList").innerHTML = lsHtml;

    var bsArr = Object.keys(bestSeller).map(k => ({ name: k, qty: bestSeller[k] })).sort((a,b) => b.qty - a.qty).slice(0,5);
    var dbsHtml = "";
    var maxQty = bsArr.length ? bsArr[0].qty : 1;
    bsArr.forEach(a => {
      dbsHtml += '<div class="bar-row">' +
        '<div class="bar-label">' + a.name + '</div>' +
        '<div class="bar-track"><div class="bar-fill" style="width:' + (a.qty/maxQty*100) + '%"></div></div>' +
        '<div class="bar-value">' + a.qty + ' item</div>' +
      '</div>';
    });
    document.getElementById("dashBestSeller").innerHTML = dbsHtml || '<div class="empty-state">Belum ada transaksi</div>';

    var totalCat = catRevenue.minuman + catRevenue.makanan;
    var pctMin = totalCat ? Math.round(catRevenue.minuman/totalCat*100) : 0;
    var pctMak = totalCat ? 100 - pctMin : 0;
    document.getElementById("dashCatSplit").innerHTML =
      '<div class="split-item minuman"><div class="pct">' + pctMin + '%</div><div class="lbl">Minuman</div></div>' +
      '<div class="split-item makanan"><div class="pct">' + pctMak + '%</div><div class="lbl">Makanan</div></div>';
  }

  function renderLaporan(){
    var totalRev = 0, totalItems = 0;
    var bestSeller = {};
    var catRevenue = { minuman:0, makanan:0 };

    state.transactions.forEach(tx => {
      totalRev += parseInt(tx.total);
      tx.items.forEach(it => {
        totalItems += parseInt(it.qty);
        bestSeller[it.name] = (bestSeller[it.name]||0) + parseInt(it.qty);
        catRevenue[it.category] = (catRevenue[it.category]||0) + (parseInt(it.qty) * parseInt(it.price));
      });
    });

    document.getElementById("statRevenue").textContent = fmtRupiah(totalRev);
    document.getElementById("statTxCount").textContent = state.transactions.length;
    document.getElementById("statItemsSold").textContent = totalItems;
    document.getElementById("statAvg").textContent = fmtRupiah(state.transactions.length ? totalRev / state.transactions.length : 0);

    var txHtml = "";
    state.transactions.slice(0, 15).forEach(tx => {
      var d = new Date(parseInt(tx.time));
      var timeStr = d.toLocaleDateString("id-ID",{day:"2-digit",month:"short"}) + " " + d.toLocaleTimeString("id-ID",{hour:"2-digit",minute:"2-digit"});
      var summary = tx.items.map(i => i.name + " (" + i.qty + ")").join(", ");
      txHtml += '<div class="tx-row"><div><div>' + summary + '</div><div class="tx-meta">' + timeStr + ' · ' + tx.payment.toUpperCase() + '</div></div><div class="tx-amt">' + fmtRupiah(tx.total) + '</div></div>';
    });
    document.getElementById("txList").innerHTML = txHtml || '<div class="empty-state">Belum ada transaksi.</div>';

    var bsArr = Object.keys(bestSeller).map(k => ({ name: k, qty: bestSeller[k] })).sort((a,b) => b.qty - a.qty).slice(0,5);
    var maxQty = bsArr.length ? bsArr[0].qty : 1;
    var bsHtml = "";
    bsArr.forEach(a => {
      bsHtml += '<div class="bar-row">' +
        '<div class="bar-label">' + a.name + '</div>' +
        '<div class="bar-track"><div class="bar-fill" style="width:' + (a.qty/maxQty*100) + '%"></div></div>' +
        '<div class="bar-value">' + a.qty + ' terjual</div>' +
      '</div>';
    });
    document.getElementById("bestSellerList").innerHTML = bsHtml || '<div class="empty-state">Belum ada transaksi</div>';

    var totalCat = catRevenue.minuman + catRevenue.makanan;
    var pctMin = totalCat ? Math.round(catRevenue.minuman/totalCat*100) : 0;
    var pctMak = totalCat ? 100 - pctMin : 0;
    document.getElementById("catSplit").innerHTML =
      '<div class="split-item minuman"><div class="pct">' + pctMin + '%</div><div class="lbl">Minuman</div></div>' +
      '<div class="split-item makanan"><div class="pct">' + pctMak + '%</div><div class="lbl">Makanan</div></div>';
  }

  // ---------------- QRIS VIEW ----------------
  function renderQrisView(){
    document.getElementById("inputShopName").value = state.settings.shopName || "";
    document.getElementById("inputOwnerName").value = state.settings.ownerName || "";
    document.getElementById("inputAccountNo").value = state.settings.accountNo || "";
    document.getElementById("qrisShopName").textContent = state.settings.shopName || "Kopi Kuylah";
    document.getElementById("qrisMerchantId").textContent = "a.n. " + (state.settings.ownerName || "-") + (state.settings.accountNo ? " · " + state.settings.accountNo : "");
    document.getElementById("qrisImg").src = state.settings.qrisImageData + '?t=' + Date.now();
  }

  document.getElementById("uploadZone").addEventListener("click", () => document.getElementById("qrisFileInput").click());
  
  document.getElementById("qrisFileInput").addEventListener("change", e => {
     if(e.target.files.length) {
       document.getElementById("uploadZone").textContent = "📎 File Terpilih: " + e.target.files[0].name;
     }
  });

  document.getElementById("qrisForm").addEventListener("submit", e => {
    e.preventDefault();
    var fd = new FormData(e.target);
    fetch('process.php?action=save_qris', { method: 'POST', body: fd })
      .then(res => res.json())
      .then(res => {
         if(res.success) {
           showToast("Pengaturan merchant & QRIS diperbarui!", "✅");
           loadState();
         }
      });
  });

  document.getElementById("btnClearQrisImg").addEventListener("click", () => {
     if(confirm("Hapus file QRIS kustom Anda?")) {
       fetch('process.php?action=clear_qris')
         .then(() => {
            showToast("Kembali menggunakan QRIS bawaan default", "🗑️");
            loadState();
         });
     }
  });

  loadState();

})();
</script>
</body>
</html>