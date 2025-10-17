<?php
require '../inc/koneksi.php';
require '../inc/help.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$p = ['nama_pembeli'=>'','alamat'=>''];
if($id){
    $stmt = $pdo->prepare("SELECT * FROM pembeli WHERE id_pembeli = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if(!$row){ flash('Pembeli tidak ditemukan','danger'); redirect('pembeli.php'); }
    $p = $row;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $id ? 'Edit' : 'Tambah' ?> Pembeli - Toko Ernika</title>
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
      --shadow: 0 10px 40px rgba(16, 185, 129, 0.1);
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
      background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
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
      background: linear-gradient(135deg, var(--success), #34d399);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      margin: 0 auto 20px;
      box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
      animation: bounce 2s infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .form-title {
      font-size: 2rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--success), #34d399);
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
      color: var(--success);
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.95rem;
    }

    .form-label i {
      color: var(--success);
    }

    .form-control, .form-control:focus {
      border-radius: 15px;
      padding: 14px 20px;
      border: 2px solid rgba(16, 185, 129, 0.2);
      transition: all 0.3s ease;
      background: white;
      font-size: 1rem;
    }

    .form-control:focus {
      border-color: var(--success);
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
      outline: none;
      transform: translateY(-2px);
    }

    .form-control:hover {
      border-color: var(--success);
    }

    textarea.form-control {
      resize: vertical;
      min-height: 120px;
    }

    .char-counter {
      position: absolute;
      right: 15px;
      bottom: 10px;
      font-size: 0.8rem;
      color: var(--muted);
      background: white;
      padding: 4px 8px;
      border-radius: 6px;
      font-weight: 600;
    }

    .form-note {
      font-size: 0.85rem;
      color: var(--muted);
      margin-top: 8px;
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 8px 12px;
      background: rgba(16, 185, 129, 0.05);
      border-radius: 8px;
    }

    .form-note i {
      color: var(--success);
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
      box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
    }

    .btn-success.btn-action {
      background: linear-gradient(135deg, var(--success), #34d399);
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

    /* Customer Avatar Preview */
    .avatar-preview {
      width: 60px;
      height: 60px;
      border-radius: 15px;
      background: linear-gradient(135deg, var(--success), #34d399);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      font-weight: 800;
      margin: 15px auto;
      box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
      transition: all 0.3s ease;
    }

    .avatar-preview:hover {
      transform: scale(1.1) rotate(5deg);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .form-card { padding: 30px 25px; margin: 20px; }
      .form-title { font-size: 1.6rem; }
      .form-icon { width: 70px; height: 70px; font-size: 2rem; }
      .form-actions { flex-direction: column; }
      .main-container { padding: 80px 0 60px; }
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

    /* Input Animation */
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-10px); }
      75% { transform: translateX(10px); }
    }

    /* Floating Label Effect */
    .floating-label-wrapper {
      position: relative;
    }

    .floating-label {
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      transition: all 0.3s ease;
      pointer-events: none;
      background: white;
      padding: 0 5px;
    }

    .form-control:focus + .floating-label,
    .form-control:not(:placeholder-shown) + .floating-label {
      top: 0;
      font-size: 0.75rem;
      color: var(--success);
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
          <i class="fas fa-<?= $id ? 'user-edit' : 'user-plus' ?>"></i>
        </div>
        <h1 class="form-title"><?= $id ? 'Edit' : 'Tambah' ?> Pembeli</h1>
        <p class="form-subtitle">
          <?= $id ? 'Perbarui informasi pelanggan' : 'Tambahkan pelanggan baru ke database' ?>
        </p>
        
        <!-- Avatar Preview -->
        <div class="avatar-preview" id="avatarPreview">
          <i class="fas fa-user"></i>
        </div>
      </div>

      <!-- Form -->
      <form action="pembeli_action.php" method="post" id="customerForm">
        <input type="hidden" name="id_pembeli" value="<?= $id ?>">

        <!-- Nama Pembeli -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-user"></i>
            Nama Pembeli
          </label>
          <input 
            type="text"
            name="nama_pembeli" 
            id="nama_pembeli"
            required 
            class="form-control" 
            value="<?= htmlspecialchars($p['nama_pembeli']) ?>"
            placeholder="Masukkan nama lengkap pembeli">
          <div class="form-note">
            <i class="fas fa-info-circle"></i>
            Nama akan digunakan untuk identifikasi pelanggan
          </div>
        </div>

        <!-- Alamat -->
        <div class="form-group" style="position: relative;">
          <label class="form-label">
            <i class="fas fa-map-marker-alt"></i>
            Alamat
          </label>
          <textarea 
            name="alamat" 
            id="alamat"
            class="form-control"
            placeholder="Masukkan alamat lengkap (opsional)"
            maxlength="500"><?= htmlspecialchars($p['alamat']) ?></textarea>
          <span class="char-counter" id="charCounter">0 / 500</span>
          <div class="form-note">
            <i class="fas fa-home"></i>
            Alamat membantu untuk pengiriman dan komunikasi
          </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
          <button type="submit" class="btn btn-success btn-action" id="submitBtn">
            <i class="fas fa-<?= $id ? 'save' : 'user-plus' ?>"></i>
            <?= $id ? 'Update Pembeli' : 'Simpan Pembeli' ?>
          </button>
          <a href="pembeli.php" class="btn btn-secondary btn-action">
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
  // Update avatar preview with first letter
  const namaInput = document.getElementById('nama_pembeli');
  const avatarPreview = document.getElementById('avatarPreview');

  if (namaInput && avatarPreview) {
    function updateAvatar() {
      const nama = namaInput.value.trim();
      if (nama) {
        avatarPreview.textContent = nama.charAt(0).toUpperCase();
      } else {
        avatarPreview.innerHTML = '<i class="fas fa-user"></i>';
      }
    }

    namaInput.addEventListener('input', updateAvatar);
    updateAvatar(); // Initial update
  }

  // Character counter for alamat
  const alamatInput = document.getElementById('alamat');
  const charCounter = document.getElementById('charCounter');

  if (alamatInput && charCounter) {
    function updateCharCounter() {
      const length = alamatInput.value.length;
      charCounter.textContent = `${length} / 500`;
      
      if (length > 450) {
        charCounter.style.color = 'var(--danger)';
      } else if (length > 400) {
        charCounter.style.color = 'var(--warning)';
      } else {
        charCounter.style.color = 'var(--muted)';
      }
    }

    alamatInput.addEventListener('input', updateCharCounter);
    updateCharCounter(); // Initial update
  }

  // Auto-capitalize first letter of each word
  if (namaInput) {
    namaInput.addEventListener('blur', function() {
      this.value = this.value
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
        .join(' ');
      updateAvatar();
    });
  }

  // Form submission with loading state
  const form = document.getElementById('customerForm');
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
        this.style.borderColor = 'rgba(16, 185, 129, 0.2)';
      }
    });
  });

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

  / Auto-focus first input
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

  // Textarea auto-resize
  if (alamatInput) {
    alamatInput.addEventListener('input', function() {
      this.style.height = 'auto';
      this.style.height = (this.scrollHeight) + 'px';
    });
  }

  // Prevent form submission on Enter key in text inputs (but allow in textarea)
  document.querySelectorAll('input[type="text"]').forEach(input => {
    input.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        // Move to next input or submit
        const inputs = Array.from(document.querySelectorAll('input, textarea'));
        const index = inputs.indexOf(this);
        if (index < inputs.length - 1) {
          inputs[index + 1].focus();
        }
      }
    });
  });

  // Add validation message
  namaInput.addEventListener('input', function() {
    if (this.value.length < 3 && this.value.length > 0) {
      this.setCustomValidity('Nama minimal 3 karakter');
    } else {
      this.setCustomValidity('');
    }
  });

  // Add success animation to card on valid input
  inputs.forEach(input => {
    input.addEventListener('input', function() {
      if (this.validity.valid && this.value) {
        const card = document.querySelector('.form-card');
        card.style.animation = 'none';
        setTimeout(() => {
          card.style.animation = '';
        }, 10);
      }
    });
  });
</script>

</body>
</html>