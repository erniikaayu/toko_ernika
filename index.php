<?php
$page_title = 'Selamat Datang di Aplikasi Penjualan Toko Ernika';
$active_page = 'home';
$base_url = '';

ob_start();
?>
<style>
    .floating-shapes {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
    }
    
    .shape {
      position: absolute;
      opacity: 0.1;
      animation: float 20s infinite ease-in-out;
    }
    
    .shape:nth-child(1) {
      width: 80px;
      height: 80px;
      background: linear-gradient(45deg, #ec4899, #8b5cf6);
      border-radius: 50%;
      top: 10%;
      left: 10%;
      animation-delay: 0s;
    }
    
    .shape:nth-child(2) {
      width: 120px;
      height: 120px;
      background: linear-gradient(45deg, #3b82f6, #06b6d4);
      border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
      top: 60%;
      right: 10%;
      animation-delay: -5s;
    }
    
    .shape:nth-child(3) {
      width: 100px;
      height: 100px;
      background: linear-gradient(45deg, #10b981, #34d399);
      border-radius: 20px;
      bottom: 10%;
      left: 20%;
      animation-delay: -10s;
      transform: rotate(45deg);
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      25% { transform: translateY(-30px) rotate(90deg); }
      50% { transform: translateY(0) rotate(180deg); }
      75% { transform: translateY(30px) rotate(270deg); }
    }
    
    /* bagian hero */
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      padding: 100px 0 80px;
      position: relative;
    }
    
    .hero-content {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 30px;
      padding: 60px;
      box-shadow: var(--shadow);
      border: 1px solid rgba(255, 255, 255, 0.3);
      animation: fadeInUp 1s ease-out;
      position: relative;
      overflow: hidden;
    }
    
    .hero-content::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(99, 102, 241, 0.05) 0%, transparent 70%);
      animation: pulse 8s infinite;
    }
    
    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 0.5; }
      50% { transform: scale(1.1); opacity: 0.8; }
    }
    
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--brand-dark), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 1.5rem;
      line-height: 1.2;
    }
    
    .hero .lead {
      font-size: 1.3rem;
      color: var(--muted);
      line-height: 1.8;
      margin-bottom: 2.5rem;
    }
    
    .btn-hero {
      padding: 16px 40px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 1.1rem;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border: none;
      position: relative;
      overflow: hidden;
    }
    
    .btn-hero::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }
    
    .btn-hero:hover::before {
      width: 300px;
      height: 300px;
    }
    
    .btn-hero:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 15px 40px rgba(99, 102, 241, 0.4);
    }
    
    .btn-primary.btn-hero {
      background: linear-gradient(135deg, var(--brand), var(--brand-light));
      color: white;
    }
    
    .btn-outline-primary.btn-hero {
      border: 2px solid var(--brand);
      color: var(--brand);
      background: transparent;
    }
    
    .btn-outline-primary.btn-hero:hover {
      background: linear-gradient(135deg, var(--brand), var(--brand-light));
      color: white;
      border-color: transparent;
    }
    
    .hero-image-wrapper {
      position: relative;
      animation: floatImage 6s ease-in-out infinite;
    }
    
    @keyframes floatImage {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    
    .hero-img {
      border-radius: 30px;
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
      width: 100%;
      height: auto;
      transition: all 0.5s ease;
    }
    
    .hero-img:hover {
      transform: scale(1.05) rotate(-2deg);
      box-shadow: 0 40px 80px rgba(0, 0, 0, 0.3);
    }
    
    /* bagian statis */
    .stats-section {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      padding: 60px 0;
      margin: -60px 0 80px;
      border-radius: 30px;
      box-shadow: var(--shadow);
      border: 1px solid rgba(255, 255, 255, 0.3);
      position: relative;
      z-index: 10;
    }
    
    .stat-item {
      text-align: center;
      padding: 30px;
      border-radius: 20px;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }
    
    .stat-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--brand), var(--accent));
      opacity: 0;
      transition: opacity 0.4s ease;
      border-radius: 20px;
    }
    
    .stat-item:hover::before {
      opacity: 0.1;
    }
    
    .stat-item:hover {
      transform: translateY(-10px);
    }
    
    .stat-icon {
      width: 80px;
      height: 80px;
      margin: 0 auto 20px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      transition: all 0.4s ease;
      position: relative;
    }
    
    .stat-item:hover .stat-icon {
      transform: scale(1.1) rotate(5deg);
    }
    
    .stat-number {
      font-size: 3rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--brand), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 15px 0 10px;
    }
    
    .stat-label {
      color: var(--muted);
      font-weight: 600;
      font-size: 1.1rem;
    }
    
    /* bagian fitur */
    .features-section {
      padding: 80px 0;
      background: transparent;
    }
    
    .section-title {
      text-align: center;
      margin-bottom: 60px;
      animation: fadeInUp 0.8s ease-out;
    }
    
    .section-title h2 {
      font-size: 3rem;
      font-weight: 900;
      color: white;
      margin-bottom: 15px;
      text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }
    
    .section-title p {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.9);
      max-width: 600px;
      margin: 0 auto;
    }
    
    .feature-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 40px;
      height: 100%;
      border: 1px solid rgba(255, 255, 255, 0.3);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--brand), var(--accent));
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.4s ease;
    }
    
    .feature-card:hover::before {
      transform: scaleX(1);
    }
    
    .feature-card:hover {
      transform: translateY(-15px);
      box-shadow: var(--shadow-hover);
    }
    
    .feature-icon {
      width: 80px;
      height: 80px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      margin-bottom: 25px;
      position: relative;
      transition: all 0.4s ease;
    }
    
    .feature-card:hover .feature-icon {
      transform: scale(1.1) rotate(5deg);
    }
    
    .feature-card h5 {
      font-size: 1.5rem;
      font-weight: 800;
      margin-bottom: 15px;
      color: var(--brand-dark);
    }
    
    .feature-card p {
      color: var(--muted);
      line-height: 1.8;
      margin-bottom: 20px;
    }
    
    .feature-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .feature-link:hover {
      gap: 12px;
    }
    
    /* responsif */
    @media (max-width: 768px) {
      .hero h1 { font-size: 2.2rem; }
      .hero .lead { font-size: 1.1rem; }
      .hero-content { padding: 40px 30px; }
      .section-title h2 { font-size: 2.2rem; }
      .stat-number { font-size: 2.2rem; }
      .btn-hero { padding: 14px 30px; font-size: 1rem; }
      .hero { padding: 80px 0 60px; }
    }
    
    /* animasi loading */
    .loading-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      transition: opacity 0.5s ease;
    }
    
    .loading-overlay.hidden {
      opacity: 0;
      pointer-events: none;
    }
    
    .loader {
      width: 60px;
      height: 60px;
      border: 4px solid rgba(255, 255, 255, 0.3);
      border-top: 4px solid white;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
</style>
<?php
$extra_css = ob_get_clean();

// Include header
include 'layout/header.php';
?>

<!-- loading overlay -->
<div class="loading-overlay" id="loadingOverlay">
  <div class="loader"></div>
</div>

<div class="floating-shapes">
  <div class="shape"></div>
  <div class="shape"></div>
  <div class="shape"></div>
</div>

<!-- bagian hero -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <h1>Kelola Toko Anda dengan Mudah</h1>
          <p class="lead">Aplikasi penjualan modern untuk mengelola barang, pembeli, dan transaksi secara efisien dan real-time.</p>
          <div class="d-flex flex-wrap gap-3">
            <a href="dashboard.php" class="btn btn-primary btn-hero">
              <i class="fa-solid fa-rocket me-2"></i>Mulai Sekarang
            </a>
            <a href="barang/barang.php" class="btn btn-outline-primary btn-hero">
              <i class="fa-solid fa-box-open me-2"></i>Lihat Fitur
            </a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-image-wrapper">
            <img src="pic/11.jpg" 
                 alt="Toko Modern" 
                 class="hero-img"
                 onerror="this.src='https://via.placeholder.com/600x400/6366f1/ffffff?text=Toko+Ernika'">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- bagian statis -->
<section class="container">
  <div class="stats-section">
    <div class="row">
      <div class="col-md-4">
        <div class="stat-item">
          <div class="stat-icon bg-primary bg-opacity-10 text-primary">
            <i class="fa-solid fa-boxes"></i>
          </div>
          <div class="stat-number">5</div>
          <div class="stat-label">Jenis Barang</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-item">
          <div class="stat-icon bg-success bg-opacity-10 text-success">
            <i class="fa-solid fa-users"></i>
          </div>
          <div class="stat-number">3</div>
          <div class="stat-label">Pembeli Aktif</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-item">
          <div class="stat-icon bg-warning bg-opacity-10 text-warning">
            <i class="fa-solid fa-chart-line"></i>
          </div>
          <div class="stat-number">Rp 15.580.000</div>
          <div class="stat-label">Penjualan Bulan Ini</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- bagian fitur -->
<section class="features-section">
  <div class="container">
    <div class="section-title">
      <h2>Fitur Unggulan</h2>
      <p>Semua yang Anda butuhkan untuk mengelola toko dalam satu platform</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon bg-primary bg-opacity-10 text-primary">
            <i class="fa-solid fa-boxes"></i>
          </div>
          <h5>Manajemen Barang</h5>
          <p>Kelola inventori dengan mudah. Pantau stok real-time, atur harga, dan cegah kehabisan barang secara otomatis.</p>
          <a href="barang/barang.php" class="feature-link text-primary">
            Selengkapnya <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon bg-success bg-opacity-10 text-success">
            <i class="fa-solid fa-users"></i>
          </div>
          <h5>Data Pembeli</h5>
          <p>Simpan informasi pembeli, lihat riwayat pembelian, dan buat program loyalitas untuk pelanggan setia.</p>
          <a href="pembeli/pembeli.php" class="feature-link text-success">
            Selengkapnya <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <div class="feature-icon bg-warning bg-opacity-10 text-warning">
            <i class="fa-solid fa-file-invoice-dollar"></i>
          </div>
          <h5>Transaksi Cepat</h5>
          <p>Proses penjualan dalam hitungan detik. Validasi stok otomatis dan laporan transaksi lengkap setiap hari.</p>
          <a href="transaksi/transaksi.php" class="feature-link text-warning">
            Selengkapnya <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
// Extra JavaScript for pembeli page
ob_start();
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // overlay loading
  window.addEventListener('load', () => {
    setTimeout(() => {
      document.getElementById('loadingOverlay').classList.add('hidden');
    }, 800);
  });

  // animasi masuk saat scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.animation = 'fadeInUp 0.8s ease-out forwards';
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // animasi elemen
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.feature-card').forEach((card, index) => {
      card.style.opacity = '0';
      card.style.animationDelay = `${index * 0.2}s`;
      observer.observe(card);
    });

    // animasi statis
    const statItems = document.querySelectorAll('.stat-item');
    statItems.forEach((item, index) => {
      item.style.opacity = '0';
      item.style.transform = 'translateY(30px)';
      setTimeout(() => {
        item.style.transition = 'all 0.6s ease';
        item.style.opacity = '1';
        item.style.transform = 'translateY(0)';
      }, 200 + (index * 100));
    });

    // animasi angka saat scroll view
    const statsObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const numbers = entry.target.querySelectorAll('.stat-number');
          numbers.forEach(num => {
            const text = num.textContent;
            if (text.includes('+')) {
              const value = parseInt(text.replace('+', ''));
              num.textContent = '0+';
              setTimeout(() => {
                let current = 0;
                const timer = setInterval(() => {
                  current += Math.ceil(value / 50);
                  if (current >= value) {
                    num.textContent = value + '+';
                    clearInterval(timer);
                  } else {
                    num.textContent = current + '+';
                  }
                }, 30);
              }, 500);
            }
          });
          statsObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
      statsObserver.observe(statsSection);
    }
  });

  // efek gambar pada hero
  window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const heroImage = document.querySelector('.hero-image-wrapper');
    if (heroImage && scrolled < 800) {
      heroImage.style.transform = `translateY(${scrolled * 0.3}px)`;
    }
  });

  // ripple tombol
  document.querySelectorAll('.btn-hero').forEach(button => {
    button.addEventListener('click', function(e) {
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;
      
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = x + 'px';
      ripple.style.top = y + 'px';
      ripple.classList.add('ripple-effect');
      
      this.appendChild(ripple);
      
      setTimeout(() => ripple.remove(), 600);
    });
  });

  // animasi mengambang
  document.addEventListener('mousemove', (e) => {
    const shapes = document.querySelectorAll('.shape');
    const mouseX = e.clientX / window.innerWidth;
    const mouseY = e.clientY / window.innerHeight;
    
    shapes.forEach((shape, index) => {
      const speed = (index + 1) * 20;
      const x = mouseX * speed;
      const y = mouseY * speed;
      shape.style.transform = `translate(${x}px, ${y}px)`;
    });
  });

  // hover fitur
  document.querySelectorAll('.feature-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-15px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0) scale(1)';
    });
  });

  // efek ketik judul hero
  const heroTitle = document.querySelector('.hero h1');
  if (heroTitle) {
    const text = heroTitle.textContent;
    heroTitle.textContent = '';
    let i = 0;
    
    const typeWriter = () => {
      if (i < text.length) {
        heroTitle.textContent += text.charAt(i);
        i++;
        setTimeout(typeWriter, 50);
      }
    };
    
    setTimeout(typeWriter, 1000);
  }
</script>
<?php
$extra_js = ob_get_clean();

// Include footer
include 'layout/footer.php';
?>