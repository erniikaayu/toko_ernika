<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page_title ?? 'Toko Ernika' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --brand: #6366f1;
      --brand-dark: #4f46e5;
      --brand-light: #818cf8;
      --accent: #ec4899;
      --success: #10b981;
      --warning: #f59e0b;
      --info: #3b82f6;
      --muted: #6b7280;
      --bg-light: #f9fafb;
      --shadow: 0 10px 40px rgba(99, 102, 241, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #1f2937;
      min-height: 100vh;
      position: relative;
    }

    /* Animated Background */
    .animated-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .animated-bg::before {
      content: '';
      position: absolute;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
      background-size: 50px 50px;
      animation: moveGrid 20s linear infinite;
    }

    @keyframes moveGrid {
      0% { transform: translate(0, 0); }
      100% { transform: translate(50px, 50px); }
    }

    /* Navbar */
    .navbar {
      background: rgba(255, 255, 255, 0.95) !important;
      backdrop-filter: blur(20px);
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
      border-bottom: 1px solid rgba(255, 255, 255, 0.3);
      padding: 1rem 0;
      transition: all 0.3s ease;
    }

    .navbar.scrolled {
      padding: 0.5rem 0;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.15);
    }

    .navbar-brand {
      font-weight: 800;
      font-size: 1.6rem;
      background: linear-gradient(135deg, var(--brand), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      transition: all 0.3s ease;
    }

    .nav-link {
      font-weight: 600;
      color: var(--muted) !important;
      transition: all 0.3s ease;
      position: relative;
      padding: 0.5rem 1rem !important;
    }

    .nav-link.active {
      color: var(--brand) !important;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--brand), var(--accent));
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .nav-link:hover::after,
    .nav-link.active::after {
      width: 80%;
    }

    /* Footer */
    footer {
      background: rgba(17, 24, 39, 0.95);
      backdrop-filter: blur(20px);
      color: white;
      padding: 30px 0;
      margin-top: 80px;
      text-align: center;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar-brand { font-size: 1.3rem; }
    }
  </style>
  <?= $extra_css ?? '' ?>
</head>
<body>

<!-- Animated Background -->
<div class="animated-bg"></div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
  <div class="container">
    <a class="navbar-brand" href="<?= $base_url ?? '' ?>index.php">
      <i class="fa-solid fa-store me-2"></i>Toko Ernika
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?= ($active_page ?? '') == 'dashboard' ? 'active' : '' ?>" 
             href="<?= $base_url ?? '' ?>dashboard.php">
            <i class="fa-solid fa-chart-line me-1"></i>Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($active_page ?? '') == 'barang' ? 'active' : '' ?>" 
             href="<?= $base_url ?? '' ?>barang/barang.php">
            <i class="fa-solid fa-boxes me-1"></i>Barang
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($active_page ?? '') == 'pembeli' ? 'active' : '' ?>" 
             href="<?= $base_url ?? '' ?>pembeli/pembeli.php">
            <i class="fa-solid fa-users me-1"></i>Pembeli
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($active_page ?? '') == 'transaksi' ? 'active' : '' ?>" 
             href="<?= $base_url ?? '' ?>transaksi/transaksi.php">
            <i class="fa-solid fa-file-invoice-dollar me-1"></i>Transaksi
          </a>
          <li class="nav-item">
          <a class="nav-link <?= ($active_page ?? '') == 'laporan' ? 'active' : '' ?>" 
             href="<?= $base_url ?? '' ?>laporan/laporan.php">
            <i class="fa fa-file-text me-1"></i>Laporan
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>