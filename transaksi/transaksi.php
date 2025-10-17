<?php
require '../inc/koneksi.php';
require '../inc/help.php';

// filter tanggal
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
$sql .= " ORDER BY t.tanggal DESC, t.id_transaksi DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// total statis
$total_transactions = count($rows);
$total_revenue = array_sum(array_column($rows, 'total_harga'));
$total_items_sold = array_sum(array_column($rows, 'jumlah'));

$page_title = 'Data Transaksi - Toko Ernika';
$active_page = 'transaksi';
$base_url = '../';

ob_start();
?>
<style>
    /* bagian utama */
    .main-container {
      padding: 100px 0 80px;
    }

    /* bagian hero */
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
      background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
      animation: pulse 8s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 0.5; }
      50% { transform: scale(1.1); opacity: 0.8; }
    }

    .hero-card h2 {
      font-size: 2rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--warning), #fb923c);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 10px;
    }

    /* statis */
    .stats-row {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-top: 25px;
    }

    .stat-box {
      flex: 1;
      min-width: 200px;
      background: rgba(245, 158, 11, 0.05);
      border: 2px solid rgba(245, 158, 11, 0.2);
      border-radius: 15px;
      padding: 20px;
      transition: all 0.3s ease;
    }

    .stat-box:hover {
      background: rgba(245, 158, 11, 0.1);
      transform: translateY(-3px);
      box-shadow: 0 5px 20px rgba(245, 158, 11, 0.2);
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--warning), #fb923c);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      margin-bottom: 12px;
    }

    .stat-value {
      font-size: 1.8rem;
      font-weight: 900;
      background: linear-gradient(135deg, var(--warning), #fb923c);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 5px;
    }

    .stat-label {
      font-size: 0.85rem;
      color: var(--muted);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* filter & tombol */
    .filter-actions {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 25px;
      margin-bottom: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      animation: fadeInUp 0.8s ease-out 0.2s backwards;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .date-filter {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .date-filter input {
      border-radius: 12px;
      padding: 12px 16px;
      border: 2px solid rgba(245, 158, 11, 0.2);
      transition: all 0.3s ease;
      background: white;
    }

    .date-filter input:focus {
      border-color: var(--warning);
      box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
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
      box-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);
    }

    .btn-warning.btn-action {
      background: linear-gradient(135deg, var(--warning), #fb923c);
      color: white;
    }

    .btn-outline-secondary.btn-action {
      border: 2px solid rgba(0, 0, 0, 0.1);
      color: var(--muted);
      background: white;
    }

    .btn-outline-secondary.btn-action:hover {
      background: var(--bg-light);
      border-color: rgba(0, 0, 0, 0.2);
    }

    .btn-info.btn-action {
      background: linear-gradient(135deg, var(--info), #2563eb);
      color: white;
    }

    /* bagian tabel */
    .table-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      animation: fadeInUp 0.8s ease-out 0.4s backwards;
    }

    .table {
      margin-bottom: 0;
    }

    .table thead th {
      background: var(--bg-light);
      color: var(--muted);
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
      background: rgba(245, 158, 11, 0.05);
      transform: translateX(5px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .table tbody td {
      padding: 18px 15px;
      vertical-align: middle;
      border: none;
    }

    .transaction-id {
      font-weight: 700;
      color: var(--warning);
      font-size: 0.9rem;
      background: rgba(245, 158, 11, 0.1);
      padding: 6px 12px;
      border-radius: 8px;
      display: inline-block;
    }

    .transaction-date {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--muted);
      font-weight: 600;
    }

    .customer-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(16, 185, 129, 0.1);
      padding: 6px 12px;
      border-radius: 10px;
      font-weight: 600;
      color: var(--success);
    }

    .product-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(99, 102, 241, 0.1);
      padding: 6px 12px;
      border-radius: 10px;
      font-weight: 600;
      color: var(--brand);
    }

    .quantity-badge {
      background: rgba(59, 130, 246, 0.1);
      color: var(--info);
      padding: 6px 14px;
      border-radius: 20px;
      font-weight: 700;
      font-size: 0.9rem;
      display: inline-block;
    }

    .price-badge {
      background: linear-gradient(135deg, var(--success), #34d399);
      color: white;
      padding: 8px 16px;
      border-radius: 20px;
      font-weight: 700;
      display: inline-block;
      font-size: 0.95rem;
    }

    .btn-table {
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
      border: none;
      font-size: 0.85rem;
    }

    .btn-table:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-table.btn-primary {
      background: linear-gradient(135deg, var(--brand), #2563eb);
    }


    /* empty state */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
      color: var(--muted);
    }

    .empty-state i {
      font-size: 5rem;
      margin-bottom: 25px;
      opacity: 0.3;
      background: linear-gradient(135deg, var(--warning), #fb923c);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .empty-state h5 {
      font-weight: 700;
      margin-bottom: 10px;
    }

    /* tombol aksi */
    .btn-floating {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--warning), #fb923c);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      box-shadow: 0 10px 30px rgba(245, 158, 11, 0.4);
      transition: all 0.3s ease;
      z-index: 1000;
      border: none;
    }

    .btn-floating:hover {
      transform: scale(1.1) rotate(90deg);
      box-shadow: 0 15px 40px rgba(245, 158, 11, 0.5);
    }

    /* responsif */
    @media (max-width: 768px) {
      .hero-card h2 { font-size: 1.5rem; }
      .hero-card { padding: 25px; }
      .filter-actions { padding: 20px; }
      .table-card { padding: 20px; }
      .main-container { padding: 80px 0 60px; }
      .stats-row { flex-direction: column; }
      .stat-box { min-width: 100%; }
      .date-filter { flex-direction: column; }
      .date-filter input { width: 100%; }
    }

    /* tombol filter */
    .btn-filter {
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 700;
      border: 2px solid var(--warning);
      background: white;
      color: var(--warning);
      transition: all 0.3s ease;
    }

    .btn-filter:hover {
      background: var(--warning);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 5px 20px rgba(245, 158, 11, 0.3);
    }
</style>
<?php
$extra_css = ob_get_clean();

// Include header
include '../layout/header.php';
?>

<!-- bagian utama -->
<div class="main-container">
  <div class="container">
    <?php show_flash(); ?>
    
    <!-- bagian hero -->
    <div class="hero-card">
      <div class="d-flex align-items-center mb-3">
        <div class="me-3">
          <i class="fas fa-file-invoice-dollar fa-2x" style="background: linear-gradient(135deg, #f59e0b, #fb923c); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
        </div>
        <div>
          <h2 class="mb-0">Data Transaksi</h2>
          <p class="text-muted mb-0">Kelola dan pantau semua transaksi penjualan</p>
        </div>
      </div>
      
      <div class="stats-row">
        <div class="stat-box">
          <div class="stat-icon">
            <i class="fas fa-receipt"></i>
          </div>
          <div class="stat-value"><?= number_format($total_transactions, 0, ',', '.') ?></div>
          <div class="stat-label">Total Transaksi</div>
        </div>
        
        <div class="stat-box">
          <div class="stat-icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <div class="stat-value">Rp <?= number_format($total_revenue, 0, ',', '.') ?></div>
          <div class="stat-label">Total Pendapatan</div>
        </div>
        
        <div class="stat-box">
          <div class="stat-icon">
            <i class="fas fa-box"></i>
          </div>
          <div class="stat-value"><?= number_format($total_items_sold, 0, ',', '.') ?></div>
          <div class="stat-label">Total Barang Terjual</div>
        </div>
      </div>
    </div>

    <!-- filter & tombol -->
    <div class="filter-actions">
      <div class="row g-3 align-items-center">
        <div class="col-lg-6">
          <form method="get" class="date-filter">
            <div class="d-flex align-items-center gap-2">
              <i class="fas fa-calendar-alt text-warning"></i>
              <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" class="form-control">
            </div>
            <span class="text-muted">s/d</span>
            <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" class="form-control">
            <button type="submit" class="btn btn-filter">
              <i class="fas fa-filter me-2"></i>Filter
            </button>
          </form>
        </div>
        <div class="col-lg-6 text-lg-end">
          <a href="transaksi_form.php" class="btn btn-warning btn-action me-2">
            <i class="fas fa-plus-circle me-2"></i>Tambah Transaksi
          </a>
          <a href="../laporan/laporan.php" class="btn btn-info btn-action me-2">
            <i class="fas fa-print me-2"></i>Laporan
          </a>
          <a href="../dashboard.php" class="btn btn-outline-secondary btn-action">
            <i class="fas fa-arrow-left me-2"></i>Kembali
          </a>
        </div>
      </div>
    </div>

    <!-- tabel transaksi -->
    <div class="table-card">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th style="width: 8%;">ID</th>
              <th style="width: 13%;">Tanggal</th>
              <th style="width: 18%;">Pembeli</th>
              <th style="width: 20%;">Barang</th>
              <th style="width: 10%;">Jumlah</th>
              <th style="width: 15%;">Total</th>
              <th style="width: 16%;" class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if($rows): foreach($rows as $r): ?>
              <tr>
                <td>
                  <span class="transaction-id">#<?= $r['id_transaksi'] ?></span>
                </td>
                <td>
                  <div class="transaction-date">
                    <i class="fas fa-calendar text-warning"></i>
                    <?= date('d/m/Y', strtotime($r['tanggal'])) ?>
                  </div>
                </td>
                <td>
                  <span class="customer-badge">
                    <i class="fas fa-user"></i>
                    <?= htmlspecialchars($r['nama_pembeli']) ?>
                  </span>
                </td>
                <td>
                  <span class="product-badge">
                    <i class="fas fa-box"></i>
                    <?= htmlspecialchars($r['nama_barang']) ?>
                  </span>
                </td>
                <td>
                  <span class="quantity-badge">
                    <i class="fas fa-cubes me-1"></i>
                    <?= number_format($r['jumlah'], 0, ',', '.') ?> pcs
                  </span>
                </td>
                <td>
                  <span class="price-badge">
                    Rp <?= number_format($r['total_harga'], 0, ',', '.') ?>
                  </span>
                </td>
                <td class="text-center">
                  <a class="btn btn-table btn-primary me-1" href="transaksi_form.php?id=<?= $r['id_transaksi'] ?>" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a class="btn btn-table btn-danger" href="transaksi_action.php?action=delete&id=<?= $r['id_transaksi'] ?>" 
                     onclick="return confirm('Yakin ingin menghapus transaksi ini?')" title="Hapus">
                    <i class="fas fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr>
                <td colspan="7">
                  <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <h5>Belum Ada Data Transaksi</h5>
                    <p class="text-muted mb-3">Mulai catat transaksi penjualan pertama Anda</p>
                    <a href="transaksi_form.php" class="btn btn-warning btn-action">
                      <i class="fas fa-plus-circle me-2"></i>Tambah Transaksi Pertama
                    </a>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- tombol cepat mobile -->
<a href="transaksi_form.php" class="btn btn-floating d-md-none">
  <i class="fas fa-plus"></i>
</a>

<?php
// Extra JavaScript for pembeli page
ob_start();
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // animasi elemen loading
  document.addEventListener('DOMContentLoaded', () => {
    // animasi tabel
    const rows = document.querySelectorAll('.table tbody tr');
    rows.forEach((row, index) => {
      if (index < 10) {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        setTimeout(() => {
          row.style.transition = 'all 0.5s ease';
          row.style.opacity = '1';
          row.style.transform = 'translateY(0)';
        }, 100 * index);
      }
    });

    // animasi angka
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

    // animasi angka statis
    setTimeout(() => {
      document.querySelectorAll('.stat-value').forEach(el => {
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
    }, 300);

    // animasi pada kotak statis
    document.querySelectorAll('.stat-box').forEach((box, index) => {
      box.style.opacity = '0';
      box.style.transform = 'translateY(20px)';
      setTimeout(() => {
        box.style.transition = 'all 0.5s ease';
        box.style.opacity = '1';
        box.style.transform = 'translateY(0)';
      }, 200 + (index * 100));
    });
  });

  // efek ripple pada tombol
  document.querySelectorAll('.btn-action, .btn-table, .btn-filter').forEach(button => {
    button.addEventListener('click', function(e) {
      if (this.href && this.href.includes('action=delete')) {
        return; 
      }
      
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

  // css efek ripple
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

  // animasi tanggal
  document.querySelectorAll('.date-filter input[type="date"]').forEach(input => {
    input.addEventListener('focus', () => {
      input.style.transform = 'scale(1.02)';
      input.style.borderColor = 'var(--warning)';
    });
    input.addEventListener('blur', () => {
      input.style.transform = 'scale(1)';
    });
  });

  // filter indikator aktif
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has('from') || urlParams.has('to')) {
    const tableCard = document.querySelector('.table-card');
    if (tableCard) {
      tableCard.style.border = '2px solid rgba(245, 158, 11, 0.3)';
      
      // bagian filter
      const filterBadge = document.createElement('div');
      filterBadge.style.cssText = `
        position: absolute;
        top: -15px;
        right: 30px;
        background: linear-gradient(135deg, var(--warning), #fb923c);
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
      `;
      filterBadge.innerHTML = '<i class="fas fa-filter me-2"></i>Hasil Filter';
      tableCard.style.position = 'relative';
      tableCard.appendChild(filterBadge);
    }
  }

  // hover efek pada badge
  document.querySelectorAll('.customer-badge, .product-badge').forEach(badge => {
    badge.addEventListener('mouseenter', function() {
      this.style.transform = 'scale(1.05)';
      this.style.transition = 'all 0.3s ease';
    });
    badge.addEventListener('mouseleave', function() {
      this.style.transform = 'scale(1)';
    });
  });

  // navigasi halus
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        window.scrollTo({
          top: target.offsetTop - 80,
          behavior: 'smooth'
        });
      }
    });
  });

  // tombol clear pada filter
  const filterBtn = document.querySelector('.btn-filter');
  if (filterBtn && (urlParams.has('from') || urlParams.has('to'))) {
    const clearBtn = document.createElement('a');
    clearBtn.href = window.location.pathname;
    clearBtn.className = 'btn btn-outline-secondary ms-2';
    clearBtn.style.borderRadius = '12px';
    clearBtn.style.padding = '12px 20px';
    clearBtn.innerHTML = '<i class="fas fa-times me-2"></i>Clear';
    filterBtn.parentElement.appendChild(clearBtn);
  }
</script>

<?php
$extra_js = ob_get_clean();

// Include footer
include '../layout/footer.php';
?>