<?php
require '../inc/koneksi.php';
require '../inc/help.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$trans = ['id_pembeli'=>'','id_barang'=>'','jumlah'=>1,'tanggal'=>date('Y-m-d')];

if($id){
    $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
    $stmt->execute([$id]);
    $t = $stmt->fetch();
    if(!$t){ flash('Transaksi tidak ditemukan','danger'); redirect('transaksi.php'); }
    $trans = $t;
}

$pel_stmt = $pdo->query("SELECT * FROM pembeli ORDER BY nama_pembeli");
$pelanggan = $pel_stmt->fetchAll();

$bar_stmt = $pdo->query("SELECT * FROM barang ORDER BY nama_barang");
$barangs = $bar_stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $id ? 'Edit' : 'Tambah' ?> Transaksi - Toko Ernika</title>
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
      --shadow: 0 10px 40px rgba(245, 158, 11, 0.1);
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

    /* bg animasi */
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

    /* navbar */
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

    /* bagian utama */
    .main-container {
      padding: 100px 0 80px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    /* bagian form */
    .form-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 40px;
      box-shadow: var(--shadow);
      border: 1px solid rgba(255, 255, 255, 0.3);
      max-width: 650px;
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
      background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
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
      background: linear-gradient(135deg, var(--warning), #fb923c);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      margin: 0 auto 20px;
      box-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);
      animation: bounce 2s infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .form-title {
      font-size: 2rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--warning), #fb923c);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 10px;
    }

    .form-subtitle {
      color: var(--muted);
      font-weight: 500;
    }

    /* element pada form */
    .form-group {
      margin-bottom: 25px;
      position: relative;
    }

    .form-label {
      font-weight: 700;
      color: var(--warning);
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.95rem;
    }

    .form-label i {
      color: var(--warning);
    }

    .form-control, .form-select {
      border-radius: 15px;
      padding: 14px 20px;
      border: 2px solid rgba(245, 158, 11, 0.2);
      transition: all 0.3s ease;
      background: white;
      font-size: 1rem;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--warning);
      box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
      outline: none;
      transform: translateY(-2px);
    }

    .form-control:hover, .form-select:hover {
      border-color: var(--warning);
    }

    .form-select {
      cursor: pointer;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23f59e0b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 1rem center;
      background-size: 16px 12px;
      padding-right: 45px;
    }

    .form-note {
      font-size: 0.85rem;
      color: var(--muted);
      margin-top: 8px;
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 8px 12px;
      background: rgba(245, 158, 11, 0.05);
      border-radius: 8px;
    }

    .form-note i {
      color: var(--warning);
    }

    /* bagian stok warnign */
    .stock-badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 8px;
      font-size: 0.8rem;
      font-weight: 700;
      margin-left: 8px;
    }

    .stock-low {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }

    .stock-medium {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
    }

    .stock-high {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
    }

    /* item preview */
    .selected-preview {
      display: none;
      margin-top: 15px;
      padding: 15px;
      background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), rgba(251, 146, 60, 0.05));
      border: 2px solid rgba(245, 158, 11, 0.2);
      border-radius: 15px;
      animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .selected-preview.show {
      display: block;
    }

    .preview-item {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 10px;
    }

    .preview-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--warning), #fb923c);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
    }

    .preview-text {
      flex: 1;
    }

    .preview-label {
      font-size: 0.75rem;
      color: var(--muted);
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .preview-value {
      font-size: 1rem;
      font-weight: 700;
      color: #1f2937;
    }

    /* total harga */
    .total-price {
      background: linear-gradient(135deg, var(--success), #34d399);
      color: white;
      padding: 20px;
      border-radius: 15px;
      text-align: center;
      margin-top: 25px;
      box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
      display: none;
    }

    .total-price.show {
      display: block;
      animation: fadeInScale 0.5s ease;
    }

    @keyframes fadeInScale {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }

    .total-label {
      font-size: 0.9rem;
      opacity: 0.9;
      margin-bottom: 5px;
    }

    .total-amount {
      font-size: 2rem;
      font-weight: 900;
    }

    /* tombol */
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
      box-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);
    }

    .btn-warning.btn-action {
      background: linear-gradient(135deg, var(--warning), #fb923c);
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

    /* responsif */
    @media (max-width: 768px) {
      .form-card { padding: 30px 25px; margin: 20px; }
      .form-title { font-size: 1.6rem; }
      .form-icon { width: 70px; height: 70px; font-size: 2rem; }
      .form-actions { flex-direction: column; }
      .main-container { padding: 80px 0 60px; }
    }

    /* loading */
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

    /* input style */
    input[type="number"] {
      -moz-appearance: textfield;
    }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
      opacity: 1;
    }
  </style>
</head>
<body>

<!-- bg animasi -->
<div class="animated-bg"></div>

<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
  <div class="container">
    <a class="navbar-brand" href="../index.php">
      <i class="fa-solid fa-store me-2"></i>Toko Ernika
    </a>
  </div>
</nav>

<!-- bagian utama -->
<div class="main-container">
  <div class="container">
    <div class="form-card">
      <!-- form atas -->
      <div class="form-header">
        <div class="form-icon">
          <i class="fas fa-<?= $id ? 'edit' : 'cart-plus' ?>"></i>
        </div>
        <h1 class="form-title"><?= $id ? 'Edit' : 'Tambah' ?> Transaksi</h1>
        <p class="form-subtitle">
          <?= $id ? 'Perbarui data transaksi penjualan' : 'Catat transaksi penjualan baru' ?>
        </p>
      </div>

      <!-- form -->
      <form action="transaksi_action.php" method="post" id="transactionForm">
        <input type="hidden" name="id_transaksi" value="<?= $id ?>">

        <!-- pembeli -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-user"></i>
            Pembeli
          </label>
          <select name="id_pembeli" id="id_pembeli" required class="form-select">
            <option value="">-- Pilih Pembeli --</option>
            <?php foreach($pelanggan as $p): ?>
              <option value="<?= $p['id_pembeli'] ?>" <?= $p['id_pembeli']==$trans['id_pembeli'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nama_pembeli']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-note">
            <i class="fas fa-info-circle"></i>
            Pilih pelanggan yang melakukan pembelian
          </div>
        </div>

        <!-- barang -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-box"></i>
            Barang
          </label>
          <select name="id_barang" id="id_barang" required class="form-select">
            <option value="">-- Pilih Barang --</option>
            <?php foreach($barangs as $b): 
              $stockClass = $b['stok'] <= 5 ? 'stock-low' : ($b['stok'] <= 10 ? 'stock-medium' : 'stock-high');
            ?>
              <option value="<?= $b['id_barang'] ?>" 
                      data-stock="<?= $b['stok'] ?>"
                      data-price="<?= $b['harga'] ?>"
                      data-name="<?= htmlspecialchars($b['nama_barang']) ?>"
                      <?= $b['id_barang']==$trans['id_barang'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($b['nama_barang']) ?> - Stok: <?= $b['stok'] ?> | Rp <?= number_format($b['harga'], 0, ',', '.') ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-note">
            <i class="fas fa-warehouse"></i>
            Pilih produk yang dibeli (stok akan otomatis berkurang)
          </div>
        </div>

        <!-- pilih barang -->
        <div class="selected-preview" id="selectedPreview">
          <div class="preview-item">
            <div class="preview-icon">
              <i class="fas fa-box"></i>
            </div>
            <div class="preview-text">
              <div class="preview-label">Produk Dipilih</div>
              <div class="preview-value" id="previewProduct">-</div>
            </div>
          </div>
          <div class="preview-item">
            <div class="preview-icon">
              <i class="fas fa-cubes"></i>
            </div>
            <div class="preview-text">
              <div class="preview-label">Stok Tersedia</div>
              <div class="preview-value" id="previewStock">-</div>
            </div>
          </div>
          <div class="preview-item">
            <div class="preview-icon">
              <i class="fas fa-tag"></i>
            </div>
            <div class="preview-text">
              <div class="preview-label">Harga Satuan</div>
              <div class="preview-value" id="previewPrice">-</div>
            </div>
          </div>
        </div>

        <!-- jumlah -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-calculator"></i>
            Jumlah
          </label>
          <input 
            type="number" 
            name="jumlah" 
            id="jumlah"
            min="1" 
            required 
            class="form-control" 
            value="<?= htmlspecialchars($trans['jumlah']) ?>"
            placeholder="Masukkan jumlah barang">
          <div class="form-note">
            <i class="fas fa-exclamation-triangle"></i>
            Pastikan jumlah tidak melebihi stok yang tersedia
          </div>
        </div>

        <!-- tanggal -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-calendar"></i>
            Tanggal Transaksi
          </label>
          <input 
            type="date" 
            name="tanggal" 
            id="tanggal"
            required 
            class="form-control" 
            value="<?= htmlspecialchars($trans['tanggal']) ?>">
          <div class="form-note">
            <i class="fas fa-clock"></i>
            Tanggal transaksi dilakukan
          </div>
        </div>

        <!-- total harga -->
        <div class="total-price" id="totalPrice">
          <div class="total-label">
            <i class="fas fa-money-bill-wave me-2"></i>Total Pembayaran
          </div>
          <div class="total-amount" id="totalAmount">Rp 0</div>
        </div>

        <!-- tombol submit -->
        <div class="form-actions">
          <button type="submit" class="btn btn-warning btn-action" id="submitBtn">
            <i class="fas fa-<?= $id ? 'save' : 'shopping-cart' ?>"></i>
            <?= $id ? 'Update Transaksi' : 'Simpan Transaksi' ?>
          </button>
          <a href="transaksi.php" class="btn btn-secondary btn-action">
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
  // elemen
  const barangSelect = document.getElementById('id_barang');
  const jumlahInput = document.getElementById('jumlah');
  const selectedPreview = document.getElementById('selectedPreview');
  const totalPrice = document.getElementById('totalPrice');
  const previewProduct = document.getElementById('previewProduct');
  const previewStock = document.getElementById('previewStock');
  const previewPrice = document.getElementById('previewPrice');
  const totalAmount = document.getElementById('totalAmount');

  let currentStock = 0;
  let currentPrice = 0;

  // update saat barang dipilih
  function updatePreview() {
    const selectedOption = barangSelect.options[barangSelect.selectedIndex];
    
    if (selectedOption.value) {
      const productName = selectedOption.dataset.name;
      const stock = parseInt(selectedOption.dataset.stock);
      const price = parseFloat(selectedOption.dataset.price);
      
      currentStock = stock;
      currentPrice = price;
      
      // menampilkan preview
      selectedPreview.classList.add('show');
      
      // update preview
      previewProduct.textContent = productName;
      previewStock.textContent = stock + ' pcs';
      previewStock.style.color = stock <= 5 ? 'var(--danger)' : (stock <= 10 ? 'var(--warning)' : 'var(--success)');
      previewPrice.textContent = 'Rp ' + price.toLocaleString('id-ID');
      
      // kalkulasi total
      calculateTotal();
    } else {
      selectedPreview.classList.remove('show');
      totalPrice.classList.remove('show');
      currentStock = 0;
      currentPrice = 0;
    }
  }

  // kalkulasi total harga
  function calculateTotal() {
    const quantity = parseInt(jumlahInput.value) || 0;
    
    if (quantity > 0 && currentPrice > 0) {
      const total = quantity * currentPrice;
      totalAmount.textContent = 'Rp ' + total.toLocaleString('id-ID');
      totalPrice.classList.add('show');
      
      // cek jumlah stok
      if (quantity > currentStock) {
        jumlahInput.style.borderColor = 'var(--danger)';
        jumlahInput.setCustomValidity('Jumlah melebihi stok yang tersedia!');
      } else {
        jumlahInput.style.borderColor = 'var(--success)';
        jumlahInput.setCustomValidity('');
      }
    } else {
      totalPrice.classList.remove('show');
    }
  }

  // event listen
  barangSelect.addEventListener('change', updatePreview);
  jumlahInput.addEventListener('input', calculateTotal);

  // inisial update jika edit
  if (barangSelect.value) {
    updatePreview();
  }

  // form submit
  const form = document.getElementById('transactionForm');
  const submitBtn = document.getElementById('submitBtn');

  if (form && submitBtn) {
    form.addEventListener('submit', function(e) {
      // validasi stok
      const quantity = parseInt(jumlahInput.value) || 0;
      if (quantity > currentStock) {
        e.preventDefault();
        alert('Jumlah pembelian (' + quantity + ') melebihi stok yang tersedia (' + currentStock + ')!');
        jumlahInput.focus();
        return false;
      }
      
      // loading state
      submitBtn.classList.add('loading');
      const icon = submitBtn.querySelector('i');
      icon.className = 'fas fa-spinner fa-spin';
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
      submitBtn.disabled = true;
    });
  }

  // form validasi
  const inputs = document.querySelectorAll('.form-control, .form-select');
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
      }
    });
  });

  // shake animasi
  const style = document.createElement('style');
  style.textContent = `
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-10px); }
      75% { transform: translateX(10px); }
    }
  `;
  document.head.appendChild(style);

  // input angka scroll
  document.querySelector('input[type="number"]').addEventListener('wheel', function(e) {
    e.preventDefault();
  });

  // auto fokus input pembeli
  setTimeout(() => {
    document.getElementById('id_pembeli').focus();
  }, 500);

  // efek riple pada tombol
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

  // animasi riple css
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

  // animasi total harga
  let prevTotal = 0;
  function animateTotal() {
    const newTotal = parseFloat(totalAmount.textContent.replace(/[^0-9]/g, ''));
    if (newTotal !== prevTotal) {
      totalPrice.style.animation = 'none';
      setTimeout(() => {
        totalPrice.style.animation = 'fadeInScale 0.5s ease';
      }, 10);
      prevTotal = newTotal;
    }
  }

  jumlahInput.addEventListener('input', animateTotal);
</script>

</body>
</html>