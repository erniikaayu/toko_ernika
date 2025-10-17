<?php
require 'inc/koneksi.php';
require 'inc/help.php';

// total transaksi
$total_trans = $pdo->query("SELECT COUNT(*) AS cnt FROM transaksi")->fetchColumn() ?: 0;

// total pendapatan
$total_pendapatan = $pdo->query("SELECT COALESCE(SUM(total_harga),0) FROM transaksi")->fetchColumn() ?: 0.0;

// barang terlaris (top 5)
$best_stmt = $pdo->query("SELECT b.nama_barang, SUM(t.jumlah) AS terjual
    FROM transaksi t
    JOIN barang b ON t.id_barang = b.id_barang
    GROUP BY t.id_barang
    ORDER BY terjual DESC
    LIMIT 5");
$best = $best_stmt->fetchAll();

// transaksi terbaru
$latest_trans = $pdo->query("SELECT t.*, b.nama_barang, p.nama_pembeli 
    FROM transaksi t 
    LEFT JOIN barang b ON t.id_barang = b.id_barang
    LEFT JOIN pembeli p ON t.id_pembeli = p.id_pembeli
    ORDER BY t.tanggal DESC LIMIT 5")->fetchAll();

// Set page variables
$page_title = 'Dashboard - Toko Ernika';
$active_page = 'dashboard';
$base_url = './';

// Extra CSS for dashboard
ob_start();
?>
<style>
  /* Dashboard Content */
  .dashboard-container {
    padding: 100px 0 80px;
  }

  .dashboard-header {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 40px;
    margin-bottom: 40px;
    box-shadow: var(--shadow);
    border: 1px solid rgba(255, 255, 255, 0.3);
    animation: fadeInDown 0.8s ease-out;
  }

  @keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .dashboard-header h1 {
    font-size: 2.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, var(--brand-dark), var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
  }

  /* Stat Cards */
  .stat-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 30px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    height: 100%;
  }

  .stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--brand), var(--accent));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
  }

  .stat-card:hover::before {
    transform: scaleX(1);
  }

  .stat-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(99, 102, 241, 0.2);
  }

  .stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin-bottom: 20px;
    transition: all 0.4s ease;
    position: relative;
  }

  .stat-card:hover .stat-icon {
    transform: scale(1.1) rotate(5deg);
  }

  .stat-number {
    font-size: 2.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, var(--brand), var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
  }

  .stat-label {
    color: var(--muted);
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  /* Best Products Card */
  .best-products-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 30px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
    animation: fadeInUp 0.8s ease-out 0.2s backwards;
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .best-products-card h5 {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--brand-dark);
    margin-bottom: 25px;
  }

  .product-item {
    padding: 15px 20px;
    border-radius: 15px;
    margin-bottom: 12px;
    background: var(--bg-light);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .product-item:hover {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(236, 72, 153, 0.05));
    transform: translateX(5px);
  }

  .product-rank {
    width: 35px;
    height: 35px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--brand), var(--accent));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    margin-right: 15px;
  }

  .product-name {
    flex: 1;
    font-weight: 600;
    color: #1f2937;
  }

  .product-sales {
    background: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.9rem;
    color: var(--brand);
    box-shadow: 0 2px 10px rgba(99, 102, 241, 0.1);
  }

  /* Transactions Table */
  .transactions-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 30px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    animation: fadeInUp 0.8s ease-out 0.4s backwards;
  }

  .transactions-card h5 {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--brand-dark);
    margin-bottom: 25px;
  }

  .table {
    margin-bottom: 0;
  }

  .table thead th {
    background: var(--bg-light);
    color: var(--muted);
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    border: none;
    padding: 15px;
  }

  .table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
  }

  .table tbody tr:hover {
    background: rgba(99, 102, 241, 0.05);
    transform: scale(1.01);
  }

  .table tbody td {
    padding: 18px 15px;
    vertical-align: middle;
    border: none;
    font-weight: 500;
  }

  .price-badge {
    background: linear-gradient(135deg, var(--success), #34d399);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 700;
    display: inline-block;
  }

  /* Action Buttons */
  .action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 40px;
    flex-wrap: wrap;
  }

  .btn-action {
    padding: 16px 40px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: none;
    position: relative;
    overflow: hidden;
  }

  .btn-action::before {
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

  .btn-action:hover::before {
    width: 300px;
    height: 300px;
  }

  .btn-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(99, 102, 241, 0.4);
  }

  .btn-primary.btn-action {
    background: linear-gradient(135deg, var(--brand), var(--brand-light));
    color: white;
  }

  .btn-outline-primary.btn-action {
    border: 2px solid var(--brand);
    color: var(--brand);
    background: transparent;
  }

  .btn-outline-primary.btn-action:hover {
    background: linear-gradient(135deg, var(--brand), var(--brand-light));
    color: white;
    border-color: transparent;
  }

  /* Empty State */
  .empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--muted);
  }

  .empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.3;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .dashboard-header h1 { font-size: 2rem; }
    .stat-number { font-size: 2rem; }
    .btn-action { padding: 14px 30px; font-size: 1rem; }
    .dashboard-container { padding: 80px 0 60px; }
    .dashboard-header { padding: 30px 20px; }
  }
</style>
<?php
$extra_css = ob_get_clean();

// Include header
include 'layout/header.php';
?>

<!-- Dashboard Content -->
<div class="dashboard-container">
  <div class="container">
    <!-- Header -->
    <div class="dashboard-header text-center">
      <h1><i class="fa-solid fa-chart-pie me-3"></i>Dashboard Toko</h1>
      <p class="text-muted mb-0">Pantau performa penjualan dan aktivitas toko Anda secara real-time</p>
    </div>

    <?php show_flash(); ?>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <div class="stat-card">
          <div class="stat-icon bg-primary bg-opacity-10 text-primary">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="stat-label">Total Transaksi</div>
          <div class="stat-number"><?= number_format((int)$total_trans, 0, ',', '.') ?></div>
          <small class="text-muted">Transaksi yang telah diproses</small>
        </div>
      </div>
      <div class="col-md-6">
        <div class="stat-card">
          <div class="stat-icon bg-success bg-opacity-10 text-success">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <div class="stat-label">Total Pendapatan</div>
          <div class="stat-number">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
          <small class="text-muted">Akumulasi penjualan keseluruhan</small>
        </div>
      </div>
    </div>

    <!-- Best Products -->
    <div class="best-products-card">
      <h5><i class="fas fa-star text-warning me-2"></i>Produk Terlaris</h5>
      <?php if($best): ?>
        <?php $rank = 1; foreach($best as $b): ?>
          <div class="product-item">
            <div class="d-flex align-items-center flex-grow-1">
              <div class="product-rank"><?= $rank++ ?></div>
              <div class="product-name"><?= htmlspecialchars($b['nama_barang']) ?></div>
            </div>
            <div class="product-sales">
              <i class="fas fa-box me-1"></i><?= number_format((int)$b['terjual'], 0, ',', '.') ?> pcs
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-box-open"></i>
          <p>Belum ada data produk terlaris</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Recent Transactions -->
    <div class="transactions-card">
      <h5><i class="fas fa-clock text-info me-2"></i>Transaksi Terbaru</h5>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Pembeli</th>
              <th>Produk</th>
              <th>Jumlah</th>
              <th class="text-end">Total Harga</th>
            </tr>
          </thead>
          <tbody>
            <?php if($latest_trans): foreach($latest_trans as $t): ?>
              <tr>
                <td><?= htmlspecialchars($t['tanggal']) ?></td>
                <td><i class="fas fa-user me-2 text-muted"></i><?= htmlspecialchars($t['nama_pembeli'] ?? '-') ?></td>
                <td><i class="fas fa-box me-2 text-muted"></i><?= htmlspecialchars($t['nama_barang'] ?? '-') ?></td>
                <td><span class="badge bg-light text-dark"><?= number_format((int)$t['jumlah'], 0, ',', '.') ?> pcs</span></td>
                <td class="text-end">
                  <span class="price-badge">Rp <?= number_format((float)$t['total_harga'], 0, ',', '.') ?></span>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr>
                <td colspan="5">
                  <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <p>Belum ada transaksi yang tercatat</p>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
      <a href="transaksi/transaksi.php" class="btn btn-primary btn-action">
        <i class="fas fa-plus-circle me-2"></i>Transaksi Baru
      </a>
      <a href="laporan/laporan.php" class="btn btn-outline-primary btn-action">
        <i class="fas fa-print me-2"></i>Cetak Laporan
      </a>
    </div>
  </div>
</div>

<?php
// Extra JavaScript for dashboard
ob_start();
?>
<script>
  // Animate stats on load
  document.addEventListener('DOMContentLoaded', () => {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(30px)';
      setTimeout(() => {
        card.style.transition = 'all 0.6s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }, 100 * index);
    });

    // Counter animation for numbers
    const animateNumber = (element, target, duration = 1500) => {
      const start = 0;
      const increment = target / (duration / 16);
      let current = start;

      const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
          element.textContent = target.toLocaleString('id-ID');
          clearInterval(timer);
        } else {
          element.textContent = Math.floor(current).toLocaleString('id-ID');
        }
      }, 16);
    };

    // Animate stat numbers
    setTimeout(() => {
      document.querySelectorAll('.stat-number').forEach(el => {
        const text = el.textContent.replace(/[^0-9]/g, '');
        const target = parseInt(text);
        if (!isNaN(target)) {
          el.textContent = '0';
          animateNumber(el, target);
        }
      });
    }, 300);
  });

  // Add ripple effect to buttons
  document.querySelectorAll('.btn-action').forEach(button => {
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
</script>
<?php
$extra_js = ob_get_clean();

// Include footer
include 'layout/footer.php';
?>