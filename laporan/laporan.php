<?php
require '../inc/koneksi.php';
require '../inc/help.php';

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$sql = "SELECT t.*, b.nama_barang, p.nama_pembeli FROM transaksi t
        JOIN barang b ON t.id_barang = b.id_barang
        JOIN pembeli p ON t.id_pembeli = p.id_pembeli
        WHERE 1=1";
$params = [];
if($from){
    $sql .= " AND t.tanggal >= ?";
    $params[] = $from;
}
if($to){
    $sql .= " AND t.tanggal <= ?";
    $params[] = $to;
}
$sql .= " ORDER BY t.tanggal DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$total_pendapatan = 0;
$total_transaksi = count($rows);
$total_items = 0;
foreach($rows as $r) {
    $total_pendapatan += $r['total_harga'];
    $total_items += $r['jumlah'];
}

$page_title = 'Laporan Transaksi - Toko Ernika';
$active_page = 'laporan';
$base_url = '../';

ob_start();
?>

<style>
    /* Main Container */
    .main-container {
      padding: 100px 0 80px;
    }

    /* Hero Card */
    .hero-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 40px;
      margin-bottom: 30px;
      box-shadow: var(--shadow);
      border: 1px solid rgba(255, 255, 255, 0.3);
      position: relative;
      overflow: hidden;
      animation: fadeInDown 0.8s ease-out;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .hero-card::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -20%;
      width: 400px;
      height: 400px;
      background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
      animation: pulse 8s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 0.5; }
      50% { transform: scale(1.1); opacity: 0.8; }
    }

    .hero-card h2 {
      font-size: 2rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--info), #2563eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 10px;
    }

    /* Summary Stats */
    .summary-stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .summary-card {
      background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(99, 102, 241, 0.05));
      border: 2px solid rgba(59, 130, 246, 0.2);
      border-radius: 20px;
      padding: 25px;
      transition: all 0.3s ease;
    }

    .summary-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2);
      border-color: var(--info);
    }

    .summary-icon {
      width: 60px;
      height: 60px;
      border-radius: 15px;
      background: linear-gradient(135deg, var(--info), #2563eb);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      margin-bottom: 15px;
    }

    .summary-value {
      font-size: 2rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--info), #2563eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 5px;
    }

    .summary-label {
      font-size: 0.9rem;
      color: var(--muted);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Filter Section */
    .filter-section {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 30px;
      margin-bottom: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      animation: fadeInUp 0.8s ease-out 0.2s backwards;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .filter-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--info);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .date-inputs {
      display: flex;
      gap: 15px;
      align-items: center;
      flex-wrap: wrap;
    }

    .date-inputs input {
      border-radius: 12px;
      padding: 12px 16px;
      border: 2px solid rgba(59, 130, 246, 0.2);
      transition: all 0.3s ease;
      background: white;
    }

    .date-inputs input:focus {
      border-color: var(--info);
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
      outline: none;
    }

    .btn-action {
      padding: 12px 30px;
      border-radius: 50px;
      font-weight: 700;
      transition: all 0.3s ease;
      border: none;
    }

    .btn-action:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
    }

    .btn-primary.btn-action {
      background: linear-gradient(135deg, var(--info), #2563eb);
      color: white;
    }

    .btn-success.btn-action {
      background: linear-gradient(135deg, var(--success), #34d399);
      color: white;
    }

    .btn-outline-secondary.btn-action {
      border: 2px solid rgba(0, 0, 0, 0.1);
      color: var(--muted);
      background: white;
    }

    /* Report Table */
    .report-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      animation: fadeInUp 0.8s ease-out 0.4s backwards;
    }

    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      padding-bottom: 20px;
      border-bottom: 2px solid rgba(59, 130, 246, 0.1);
    }

    .table-title {
      font-size: 1.3rem;
      font-weight: 800;
      color: var(--info);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .table {
      margin-bottom: 0;
    }

    .table thead th {
      background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(99, 102, 241, 0.05));
      color: var(--info);
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.8rem;
      letter-spacing: 0.5px;
      border: none;
      padding: 18px 15px;
      border-radius: 10px;
    }

    .table tbody tr {
      transition: all 0.3s ease;
      background: white;
      border-bottom: 1px solid rgba(0, 0, 0, 0.03);
    }

    .table tbody tr:hover {
      background: rgba(59, 130, 246, 0.05);
      transform: scale(1.01);
    }

    .table tbody td {
      padding: 18px 15px;
      vertical-align: middle;
      border: none;
    }

    .table tfoot {
      background: linear-gradient(135deg, var(--success), #34d399);
      color: white;
      font-weight: 700;
    }

    .table tfoot th {
      padding: 20px 15px;
      border: none;
      font-size: 1.1rem;
    }

    .transaction-id {
      font-weight: 700;
      color: var(--info);
      background: rgba(59, 130, 246, 0.1);
      padding: 6px 12px;
      border-radius: 8px;
      display: inline-block;
      font-size: 0.9rem;
    }

    .date-cell {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--muted);
      font-weight: 600;
    }

    .customer-name {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .customer-avatar {
      width: 35px;
      height: 35px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--success), #34d399);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 0.9rem;
    }

    .product-name {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--brand);
      font-weight: 600;
    }

    .quantity-badge {
      background: rgba(59, 130, 246, 0.1);
      color: var(--info);
      padding: 6px 14px;
      border-radius: 20px;
      font-weight: 700;
      display: inline-block;
    }

    .price-cell {
      font-weight: 700;
      color: var(--success);
      font-size: 1rem;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
      color: var(--muted);
    }

    .empty-state i {
      font-size: 5rem;
      margin-bottom: 25px;
      opacity: 0.3;
      background: linear-gradient(135deg, var(--info), #2563eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Print Button */
    .btn-print {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--success), #34d399);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      box-shadow: 0 10px 30px rgba(16, 185, 129, 0.4);
      transition: all 0.3s ease;
      z-index: 1000;
      border: none;
      text-decoration: none;
    }

    .btn-print:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 15px 40px rgba(16, 185, 129, 0.5);
      color: white;
    }

    /* Period Badge */
    .period-badge {
      background: linear-gradient(135deg, var(--info), #2563eb);
      color: white;
      padding: 10px 20px;
      border-radius: 15px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .hero-card { padding: 25px; }
      .hero-card h2 { font-size: 1.5rem; }
      .filter-section { padding: 20px; }
      .report-card { padding: 20px; }
      .main-container { padding: 80px 0 60px; }
      .summary-stats { grid-template-columns: 1fr; }
      .date-inputs { flex-direction: column; }
      .date-inputs input { width: 100%; }
      .table-header { flex-direction: column; gap: 15px; }
    }

    @media print {
      .btn-action, .filter-section, .btn-print, .navbar { display: none; }
      body { background: white; }
      .animated-bg { display: none; }
    }
</style>


<?php
$extra_css = ob_get_clean();

// Include header
include '../layout/header.php';
?>

<!-- Main Container -->
<div class="main-container">
  <div class="container">
    
    <!-- Hero Card -->
    <div class="hero-card">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <i class="fas fa-file-alt fa-2x" style="background: linear-gradient(135deg, #3b82f6, #2563eb); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
          </div>
          <div>
            <h2 class="mb-0">Laporan Transaksi</h2>
            <p class="text-muted mb-0">Ringkasan dan detail transaksi penjualan</p>
          </div>
        </div>
        <?php if($from && $to): ?>
        <div class="period-badge">
          <i class="fas fa-calendar-check"></i>
          <?= date('d/m/Y', strtotime($from)) ?> - <?= date('d/m/Y', strtotime($to)) ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="summary-stats">
        <div class="summary-card">
          <div class="summary-icon">
            <i class="fas fa-file-invoice"></i>
          </div>
          <div class="summary-value"><?= number_format($total_transaksi, 0, ',', '.') ?></div>
          <div class="summary-label">Total Transaksi</div>
        </div>

        <div class="summary-card">
          <div class="summary-icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <div class="summary-value">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
          <div class="summary-label">Total Pendapatan</div>
        </div>

        <div class="summary-card">
          <div class="summary-icon">
            <i class="fas fa-boxes"></i>
          </div>
          <div class="summary-value"><?= number_format($total_items, 0, ',', '.') ?></div>
          <div class="summary-label">Total Item Terjual</div>
        </div>
      </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
      <div class="filter-title">
        <i class="fas fa-filter"></i>
        Filter Periode Laporan
      </div>
      <form method="get">
        <div class="row g-3 align-items-end">
          <div class="col-md-3">
            <label class="form-label text-muted fw-semibold small">Tanggal Mulai</label>
            <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label text-muted fw-semibold small">Tanggal Selesai</label>
            <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to) ?>">
          </div>
          <div class="col-md-6">
            <div class="d-flex gap-2 flex-wrap">
              <button type="submit" class="btn btn-primary btn-action">
                <i class="fas fa-search me-2"></i>Tampilkan
              </button>
              <a href="?" class="btn btn-outline-secondary btn-action">
                <i class="fas fa-redo me-2"></i>Reset
              </a>
              <a href="laporan_print.php?<?= http_build_query(['from'=>$from,'to'=>$to]) ?>" 
                 target="_blank" class="btn btn-success btn-action">
                <i class="fas fa-print me-2"></i>Cetak Laporan
              </a>
              <a href="../dashboard.php" class="btn btn-outline-secondary btn-action">
                <i class="fas fa-arrow-left me-2"></i>Kembali
              </a>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Report Table -->
    <div class="report-card">
      <div class="table-header">
        <div class="table-title">
          <i class="fas fa-table"></i>
          Detail Transaksi
        </div>
        <span class="badge bg-info" style="font-size: 0.9rem; padding: 8px 16px;">
          <?= number_format($total_transaksi, 0, ',', '.') ?> Transaksi
        </span>
      </div>

      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th style="width: 8%;">ID</th>
              <th style="width: 12%;">Tanggal</th>
              <th style="width: 20%;">Pembeli</th>
              <th style="width: 25%;">Barang</th>
              <th style="width: 12%;">Jumlah</th>
              <th style="width: 23%;" class="text-end">Total Harga</th>
            </tr>
          </thead>
          <tbody>
            <?php if($rows): foreach($rows as $r): ?>
              <tr>
                <td>
                  <span class="transaction-id">#<?= $r['id_transaksi'] ?></span>
                </td>
                <td>
                  <div class="date-cell">
                    <i class="fas fa-calendar text-info"></i>
                    <?= date('d/m/Y', strtotime($r['tanggal'])) ?>
                  </div>
                </td>
                <td>
                  <div class="customer-name">
                    <div class="customer-avatar">
                      <?= strtoupper(substr($r['nama_pembeli'], 0, 1)) ?>
                    </div>
                    <?= htmlspecialchars($r['nama_pembeli']) ?>
                  </div>
                </td>
                <td>
                  <div class="product-name">
                    <i class="fas fa-box"></i>
                    <?= htmlspecialchars($r['nama_barang']) ?>
                  </div>
                </td>
                <td>
                  <span class="quantity-badge">
                    <i class="fas fa-cubes me-1"></i><?= number_format($r['jumlah'], 0, ',', '.') ?> pcs
                  </span>
                </td>
                <td class="text-end">
                  <div class="price-cell">
                    Rp <?= number_format($r['total_harga'], 0, ',', '.') ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr>
                <td colspan="6">
                  <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h5>Tidak Ada Data</h5>
                    <p class="text-muted">Tidak ada transaksi dalam periode yang dipilih</p>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
          <?php if($rows): ?>
          <tfoot>
            <tr>
              <th colspan="5" class="text-end" style="border-radius: 10px 0 0 10px;">
                <i class="fas fa-calculator me-2"></i>TOTAL PENDAPATAN
              </th>
              <th class="text-end" style="border-radius: 0 10px 10px 0; font-size: 1.2rem;">
                Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
              </th>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </div>
    </div>

  </div>
</div>

<!-- Floating Print Button -->
<?php if($rows): ?>
<a href="laporan_print.php?<?= http_build_query(['from'=>$from,'to'=>$to]) ?>" 
   target="_blank" class="btn-print d-none d-md-flex" title="Cetak Laporan">
  <i class="fas fa-print"></i>
</a>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Animate elements on load
  document.addEventListener('DOMContentLoaded', () => {
    // Animate summary cards
    document.querySelectorAll('.summary-card').forEach((card, index) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px)';
      setTimeout(() => {
        card.style.transition = 'all 0.5s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }, 200 + (index * 100));
    });

    // Animate table rows
    const rows = document.querySelectorAll('.table tbody tr');
    rows.forEach((row, index) => {
      if (index < 10) {
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        setTimeout(() => {
          row.style.transition = 'all 0.5s ease';
          row.style.opacity = '1';
          row.style.transform = 'translateX(0)';
        }, 100 * index);
      }
    });

    // Counter animation
    const animateNumber = (element, target, duration = 1500) => {
      const start = 0;
      const increment = target / (duration / 16);
      let current = start;

      const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
          const formatted = target.toLocaleString('id-ID');
          if (element.textContent.includes('Rp')) {
            element.textContent = 'Rp ' + formatted;
          } else {
            element.textContent = formatted;
          }
          clearInterval(timer);
        } else {
          const formatted = Math.floor(current).toLocaleString('id-ID');
          if (element.textContent.includes('Rp')) {
            element.textContent = 'Rp ' + formatted;
          } else {
            element.textContent = formatted;
          }
        }
      }, 16);
    };

    // Animate summary values
    setTimeout(() => {
      document.querySelectorAll('.summary-value').forEach(el => {
        const text = el.textContent.replace(/[^0-9]/g, '');
        const target = parseInt(text);
        if (!isNaN(target) && target > 0) {
          if (el.textContent.includes('Rp')) {
            el.textContent = 'Rp 0';
          } else {
            el.textContent = '0';
          }
          animateNumber(el, target);
        }
      });
    }, 500);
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

  // Add CSS for ripple animation
  const style = document.createElement('style');
  style.textContent = `
    @keyframes ripple {
      to {
        transform: scale(2);
        opacity: 0;
      }
    }
  `;
  document.head.appendChild(style);

  // Date input validation
  const fromInput = document.querySelector('input[name="from"]');
  const toInput = document.querySelector('input[name="to"]');

  if (fromInput && toInput) {
    fromInput.addEventListener('change', function() {
      if (toInput.value && this.value > toInput.value) {
        alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai');
        this.value = '';
      }
    });

    toInput.addEventListener('change', function() {
      if (fromInput.value && this.value < fromInput.value) {
        alert('Tanggal selesai tidak boleh lebih kecil dari tanggal mulai');
        this.value = '';
      }
    });
  }

  // Add hover effect to summary cards
  document.querySelectorAll('.summary-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
      const icon = this.querySelector('.summary-icon');
      if (icon) {
        icon.style.transform = 'rotate(5deg) scale(1.1)';
        icon.style.transition = 'all 0.3s ease';
      }
    });
    card.addEventListener('mouseleave', function() {
      const icon = this.querySelector('.summary-icon');
      if (icon) {
        icon.style.transform = 'rotate(0deg) scale(1)';
      }
    });
  });
</script>
<?php
$extra_js = ob_get_clean();

// Include footer
include '../layout/footer.php';
?>