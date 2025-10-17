<?php
require '../inc/koneksi.php';
require '../inc/help.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$barang = ['nama_barang'=>'','harga'=>0,'stok'=>0];
if($id){
    $stmt = $pdo->prepare("SELECT * FROM barang WHERE id_barang = ?");
    $stmt->execute([$id]);
    $b = $stmt->fetch();
    if(!$b) { flash('Barang tidak ditemukan','danger'); redirect('barang/barang.php'); }
    $barang = $b;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $id ? 'Edit' : 'Tambah' ?> Barang - Toko Ernika</title>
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
      --danger: #ef4444;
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

    .navbar-brand {
      font-weight: 800;
      font-size: 1.6rem;
      background: linear-gradient(135deg, var(--brand), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Main Container */
    .main-container {
      padding: 100px 0 80px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    /* Form Card */
    .form-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 40px;
      box-shadow: var(--shadow);
      border: 1px solid rgba(255, 255, 255, 0.3);
      max-width: 600px;
      width: 100%;
      animation: fadeInUp 0.8s ease-out;
      position: relative;
      overflow: hidden;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-card::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -20%;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
      animation: pulse 8s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.5; }
      50% { transform: scale(1.1) rotate(180deg); opacity: 0.8; }
    }

    .form-header {
      text-align: center;
      margin-bottom: 35px;
      position: relative;
    }

    .form-icon {
      width: 80px;
      height: 80px;
      border-radius: 20px;
      background: linear-gradient(135deg, var(--brand), var(--brand-light));
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      margin: 0 auto 20px;
      box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
      animation: bounce 2s infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .form-title {
      font-size: 2rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--brand-dark), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 10px;
    }

    .form-subtitle {
      color: var(--muted);
      font-weight: 500;
    }

    /* Form Elements */
    .form-group {
      margin-bottom: 25px;
      position: relative;
    }

    .form-label {
      font-weight: 700;
      color: var(--brand-dark);
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.95rem;
    }

    .form-label i {
      color: var(--brand);
    }

    .form-control {
      border-radius: 15px;
      padding: 14px 20px;
      border: 2px solid rgba(99, 102, 241, 0.2);
      transition: all 0.3s ease;
      background: white;
      font-size: 1rem;
    }

    .form-control:focus {
      border-color: var(--brand);
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
      outline: none;
      transform: translateY(-2px);
    }

    .form-control:hover {
      border-color: var(--brand-light);
    }

    .input-icon {
      position: absolute;
      right: 20px;
      top: 45px;
      color: var(--muted);
      pointer-events: none;
    }

    .form-note {
      font-size: 0.85rem;
      color: var(--muted);
      margin-top: 8px;
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 8px 12px;
      background: rgba(99, 102, 241, 0.05);
      border-radius: 8px;
    }

    .form-note i {
      color: var(--info);
    }

    /* Buttons */
    .form-actions {
      display: flex;
      gap: 15px;
      margin-top: 35px;
    }

    .btn-action {
      flex: 1;
      padding: 14px 30px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 1.05rem;
      transition: all 0.3s ease;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .btn-action:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
    }

    .btn-primary.btn-action {
      background: linear-gradient(135deg, var(--brand), var(--brand-light));
      color: white;
    }

    .btn-secondary.btn-action {
      background: white;
      border: 2px solid rgba(0, 0, 0, 0.1);
      color: var(--muted);
    }

    .btn-secondary.btn-action:hover {
      background: var(--bg-light);
      border-color: rgba(0, 0, 0, 0.2);
    }

    /* Stock Warning */
    .stock-input-wrapper {
      position: relative;
    }

    .stock-indicator {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 0.8rem;
      font-weight: 700;
      display: none;
    }

    .stock-low {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
      display: block;
    }

    .stock-medium {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
      display: block;
    }

    .stock-high {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
      display: block;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .form-card { padding: 30px 25px; margin: 20px; }
      .form-title { font-size: 1.6rem; }
      .form-icon { width: 70px; height: 70px; font-size: 2rem; }
      .form-actions { flex-direction: column; }
      .main-container { padding: 80px 0 60px; }
    }

    /* Success Animation */
    @keyframes successPulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    .form-card.success {
      animation: successPulse 0.5s ease;
    }

    /* Loading State */
    .btn-action.loading {
      pointer-events: none;
      opacity: 0.7;
    }

    .btn-action.loading i {
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>

<!-- Animated Background -->
<div class="animated-bg"></div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
  <div class="container">
    <a class="navbar-brand" href="../index.php">
      <i class="fa-solid fa-store me-2"></i>Toko Ernika
    </a>
  </div>
</nav>

<!-- Main Container -->
<div class="main-container">
  <div class="container">
    <div class="form-card">
      <!-- Form Header -->
      <div class="form-header">
        <div class="form-icon">
          <i class="fas fa-<?= $id ? 'edit' : 'plus-circle' ?>"></i>
        </div>
        <h1 class="form-title"><?= $id ? 'Edit' : 'Tambah' ?> Barang</h1>
        <p class="form-subtitle">
          <?= $id ? 'Perbarui informasi barang yang sudah ada' : 'Tambahkan barang baru ke inventori' ?>
        </p>
      </div>

      <!-- Form -->
      <form action="barang_action.php" method="post" id="productForm">
        <input type="hidden" name="id_barang" value="<?= $id ?>">

        <!-- Nama Barang -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-box"></i>
            Nama Barang
          </label>
          <input 
            type="text"
            name="nama_barang" 
            id="nama_barang"
            required 
            class="form-control" 
            value="<?= htmlspecialchars($barang['nama_barang']) ?>"
            placeholder="Masukkan nama barang">
          <div class="form-note">
            <i class="fas fa-info-circle"></i>
            Nama akan otomatis diubah menjadi HURUF KAPITAL
          </div>
        </div>

        <!-- Harga -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-tag"></i>
            Harga
          </label>
          <div style="position: relative;">
            <input 
              type="number"
              name="harga" 
              id="harga"
              step="0.01" 
              min="0" 
              required 
              class="form-control" 
              value="<?= $barang['harga'] ?>"
              placeholder="0"
              style="padding-right: 60px;">
            <span class="input-icon" style="top: 14px;">
              <i class="fas fa-rupiah-sign"></i>
            </span>
          </div>
          <div class="form-note">
            <i class="fas fa-calculator"></i>
            Masukkan harga dalam Rupiah (Rp)
          </div>
        </div>

        <!-- Stok -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-cubes"></i>
            Stok
          </label>
          <div class="stock-input-wrapper">
            <input 
              type="number"
              name="stok" 
              id="stok"
              min="0" 
              required 
              class="form-control" 
              value="<?= $barang['stok'] ?>"
              placeholder="0">
            <span class="stock-indicator" id="stockIndicator"></span>
          </div>
          <div class="form-note">
            <i class="fas fa-warehouse"></i>
            Jumlah barang yang tersedia di gudang
          </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
          <button type="submit" class="btn btn-primary btn-action" id="submitBtn">
            <i class="fas fa-<?= $id ? 'save' : 'plus-circle' ?>"></i>
            <?= $id ? 'Update Barang' : 'Simpan Barang' ?>
          </button>
          <a href="barang.php" class="btn btn-secondary btn-action">
            <i class="fas fa-times"></i>
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Auto capitalize nama barang
  const namaInput = document.getElementById('nama_barang');
  if (namaInput) {
    namaInput.addEventListener('input', function() {
      this.value = this.value.toUpperCase();
    });
  }

  // Stock level indicator
  const stokInput = document.getElementById('stok');
  const stockIndicator = document.getElementById('stockIndicator');

  if (stokInput && stockIndicator) {
    function updateStockIndicator() {
      const value = parseInt(stokInput.value) || 0;
      
      stockIndicator.classList.remove('stock-low', 'stock-medium', 'stock-high');
      
      if (value <= 5) {
        stockIndicator.classList.add('stock-low');
        stockIndicator.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Stok Rendah';
      } else if (value <= 10) {
        stockIndicator.classList.add('stock-medium');
        stockIndicator.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Stok Sedang';
      } else {
        stockIndicator.classList.add('stock-high');
        stockIndicator.innerHTML = '<i class="fas fa-check-circle me-1"></i>Stok Aman';
      }
    }

    stokInput.addEventListener('input', updateStockIndicator);
    updateStockIndicator(); // Initial check
  }

  // Format harga display
  const hargaInput = document.getElementById('harga');
  if (hargaInput) {
    hargaInput.addEventListener('blur', function() {
      const value = parseFloat(this.value);
      if (!isNaN(value)) {
        this.value = value.toFixed(2);
      }
    });
  }

  // Form submission with loading state
  const form = document.getElementById('productForm');
  const submitBtn = document.getElementById('submitBtn');

  if (form && submitBtn) {
    form.addEventListener('submit', function(e) {
      // Add loading state
      submitBtn.classList.add('loading');
      const icon = submitBtn.querySelector('i');
      icon.className = 'fas fa-spinner fa-spin';
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
      submitBtn.disabled = true;
    });
  }

  // Validasi stok sebelum submit
form.addEventListener('submit', function(e) {
  const stokValue = parseInt(stokInput.value) || 0;
  if (stokValue <= 0) {
    e.preventDefault();
    stokInput.style.borderColor = 'var(--danger)';
    stockIndicator.className = 'stock-indicator stock-low';
    stockIndicator.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Stok tidak boleh kosong atau minus';
    stokInput.focus();
    return false;
  }
});

  // Form validation with visual feedback
  const inputs = document.querySelectorAll('.form-control');
  inputs.forEach(input => {
    input.addEventListener('invalid', function(e) {
      e.preventDefault();
      this.style.borderColor = 'var(--danger)';
      this.style.animation = 'shake 0.5s';
      
      setTimeout(() => {
        this.style.animation = '';
      }, 500);
    });

    input.addEventListener('input', function() {
      if (this.validity.valid) {
        this.style.borderColor = 'var(--success)';
      } else {
        this.style.borderColor = 'rgba(99, 102, 241, 0.2)';
      }
    });
  });

  // Add shake animation
  const style = document.createElement('style');
  style.textContent = `
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-10px); }
      75% { transform: translateX(10px); }
    }
  `;
  document.head.appendChild(style);

  // Input animation on focus
  inputs.forEach(input => {
    input.addEventListener('focus', function() {
      this.parentElement.style.transform = 'scale(1.02)';
      this.parentElement.style.transition = 'transform 0.3s ease';
    });

    input.addEventListener('blur', function() {
      this.parentElement.style.transform = 'scale(1)';
    });
  });

  // Number input scroll prevention
  document.querySelectorAll('input[type="number"]').forEach(input => {
    input.addEventListener('wheel', function(e) {
      e.preventDefault();
    });
  });

  // Auto-focus first input
  setTimeout(() => {
    const firstInput = document.querySelector('.form-control');
    if (firstInput) {
      firstInput.focus();
    }
  }, 500);

  // Add ripple effect to buttons
  document.querySelectorAll('.btn-action').forEach(button => {
    button.addEventListener('click', function(e) {
      if (this.classList.contains('loading')) return;
      
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;
      
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = x + 'px';
      ripple.style.top = y + 'px';
      ripple.style.position = 'absolute';
      ripple.style.borderRadius = '50%';
      ripple.style.background = 'rgba(255, 255, 255, 0.5)';
      ripple.style.transform = 'scale(0)';
      ripple.style.animation = 'ripple 0.6s ease-out';
      
      this.style.position = 'relative';
      this.style.overflow = 'hidden';
      this.appendChild(ripple);
      
      setTimeout(() => ripple.remove(), 600);
    });
  });

  // Ripple animation CSS
  const rippleStyle = document.createElement('style');
  rippleStyle.textContent = `
    @keyframes ripple {
      to {
        transform: scale(2);
        opacity: 0;
      }
    }
  `;
  document.head.appendChild(rippleStyle);
</script>

</body>
</html>