<?php
require '../inc/koneksi.php';
require '../inc/help.php';

// optional search
$q = $_GET['q'] ?? '';
if($q){
    $stmt = $pdo->prepare("SELECT * FROM barang WHERE nama_barang LIKE ? ORDER BY id_barang DESC");
    $stmt->execute(["%$q%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM barang ORDER BY id_barang DESC");
}
$rows = $stmt->fetchAll();

// get total items and value
$total_items = array_sum(array_column($rows, 'stok'));
$total_value = array_sum(array_map(function($r) { return $r['stok'] * $r['harga']; }, $rows));

// Set page variables
$page_title = 'Kelola Barang - Toko Ernika';
$active_page = 'barang';
$base_url = '../';

// Extra CSS for barang page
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
        background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
        animation: pulse 8s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }

    .hero-card h2 {
        font-size: 2rem;
        font-weight: 900;
        background: linear-gradient(135deg, var(--brand-dark), var(--accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 10px;
    }

    .hero-stats {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .hero-stat-item {
        position: relative;
    }

    .hero-stat-item::after {
        content: '';
        position: absolute;
        right: -15px;
        top: 50%;
        transform: translateY(-50%);
        width: 1px;
        height: 40px;
        background: rgba(0, 0, 0, 0.1);
    }

    .hero-stat-item:last-child::after {
        display: none;
    }

    .hero-stat-label {
        font-size: 0.85rem;
        color: var(--muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 5px;
    }

    .hero-stat-value {
        font-size: 1.8rem;
        font-weight: 900;
        background: linear-gradient(135deg, var(--brand), var(--accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Search & Actions */
    .search-actions {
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

    .search-box {
        position: relative;
    }

    .search-box input {
        border-radius: 50px;
        padding: 14px 20px 14px 50px;
        border: 2px solid rgba(99, 102, 241, 0.2);
        transition: all 0.3s ease;
        background: white;
    }

    .search-box input:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        outline: none;
    }

    .search-box i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        z-index: 10;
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
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
    }

    .btn-primary.btn-action {
        background: linear-gradient(135deg, var(--brand), var(--brand-light));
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

    /* Table Card */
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
        padding: 18px 20px;
        border-radius: 10px;
    }

    .table tbody tr {
        transition: all 0.3s ease;
        background: white;
    }

    .table tbody tr:hover {
        background: rgba(99, 102, 241, 0.05);
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .table tbody td {
        padding: 20px;
        vertical-align: middle;
        border: none;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .product-id {
        font-weight: 700;
        color: var(--brand);
        font-size: 0.9rem;
    }

    .product-name {
        font-weight: 700;
        color: #1f2937;
        font-size: 1rem;
    }

    .product-price {
        font-weight: 700;
        color: var(--success);
    }

    .stock-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-block;
        min-width: 60px;
        text-align: center;
    }

    .stock-badge.low {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        animation: pulse-badge 2s infinite;
    }

    .stock-badge.medium {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .stock-badge.high {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    @keyframes pulse-badge {
        0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
        50% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
    }

    .btn-table {
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        font-size: 0.9rem;
    }

    .btn-table:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-table.btn-primary {
        background: linear-gradient(135deg, var(--info), #2563eb);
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
        background: linear-gradient(135deg, var(--brand), var(--accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .empty-state h5 {
        font-weight: 700;
        margin-bottom: 10px;
    }

    /* Floating Action Button */
    .btn-floating {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--brand), var(--accent));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        transition: all 0.3s ease;
        z-index: 1000;
        border: none;
    }

    .btn-floating:hover {
        transform: scale(1.1) rotate(90deg);
        box-shadow: 0 15px 40px rgba(99, 102, 241, 0.5);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-card h2 { font-size: 1.5rem; }
        .hero-stats { gap: 20px; }
        .hero-stat-value { font-size: 1.5rem; }
        .hero-card { padding: 25px; }
        .search-actions { padding: 20px; }
        .table-card { padding: 20px; }
        .main-container { padding: 80px 0 60px; }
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
        <?php show_flash(); ?>
        
        <!-- Hero Card -->
        <div class="hero-card">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <i class="fas fa-boxes fa-2x" style="background: linear-gradient(135deg, #6366f1, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                        </div>
                        <div>
                            <h2 class="mb-0">Kelola Barang</h2>
                            <p class="text-muted mb-0">Kelola stok dan harga produk dengan mudah dan efisien</p>
                        </div>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat-item">
                            <span class="hero-stat-label">Total Produk</span>
                            <div class="hero-stat-value"><?= number_format(count($rows),0,',','.') ?></div>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-label">Total Stok</span>
                            <div class="hero-stat-value"><?= number_format($total_items,0,',','.') ?></div>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-label">Nilai Inventory</span>
                            <div class="hero-stat-value">Rp <?= number_format($total_value,0,',','.') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Actions -->
        <div class="search-actions">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <form method="get">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="q" class="form-control" 
                                   value="<?= htmlspecialchars($q) ?>" 
                                   placeholder="Cari nama barang...">
                        </div>
                    </form>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="barang_form.php" class="btn btn-primary btn-action me-2">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Barang
                    </a>
                    <a href="../dashboard.php" class="btn btn-outline-secondary btn-action">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th style="width: 35%;">Nama Barang</th>
                            <th style="width: 20%;">Harga</th>
                            <th style="width: 15%;">Stok</th>
                            <th style="width: 20%;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($rows): foreach($rows as $r): ?>
                            <tr>
                                <td>
                                    <span class="product-id">#<?= $r['id_barang'] ?></span>
                                </td>
                                <td>
                                    <div class="product-name">
                                        <i class="fas fa-box me-2 text-muted"></i>
                                        <?= htmlspecialchars($r['nama_barang']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="product-price">
                                        <i class="fas fa-tag me-1"></i>
                                        Rp <?= number_format($r['harga'],0,',','.') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $stock = (int)$r['stok'];
                                    if($stock <= 5) {
                                        $badge_class = 'low';
                                        $icon = 'exclamation-triangle';
                                    } elseif($stock <= 10) {
                                        $badge_class = 'medium';
                                        $icon = 'exclamation-circle';
                                    } else {
                                        $badge_class = 'high';
                                        $icon = 'check-circle';
                                    }
                                    ?>
                                    <span class="stock-badge <?= $badge_class ?>">
                                        <i class="fas fa-<?= $icon ?> me-1"></i>
                                        <?= number_format($stock,0,',','.') ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="barang_form.php?id=<?= $r['id_barang'] ?>" class="btn btn-table btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a class="btn btn-table btn-danger" href="barang_action.php?action=delete&id=<?= $r['id_barang'] ?>" 
                                       onclick="return confirm('Yakin ingin menghapus barang ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-box-open"></i>
                                        <h5>Belum Ada Data Barang</h5>
                                        <p class="text-muted mb-3">Mulai tambahkan produk pertama Anda</p>
                                        <a href="barang_form.php" class="btn btn-primary btn-action">
                                            <i class="fas fa-plus-circle me-2"></i>Tambah Barang Pertama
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

<!-- Floating Action Button for Mobile -->
<a href="barang_form.php" class="btn btn-floating d-md-none">
    <i class="fas fa-plus"></i>
</a>

<?php
// Extra JavaScript for barang page
ob_start();
?>
<script>
    // Animate elements on load
    document.addEventListener('DOMContentLoaded', () => {
        // Animate table rows
        const rows = document.querySelectorAll('.table tbody tr');
        rows.forEach((row, index) => {
            if (index < 10) { // Only animate first 10 rows
                row.style.opacity = '0';
                row.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, 100 * index);
            }
        });

        // Counter animation for stats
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

        // Animate hero stats
        setTimeout(() => {
            document.querySelectorAll('.hero-stat-value').forEach(el => {
                const text = el.textContent.replace(/[^0-9]/g, '');
                const target = parseInt(text);
                if (!isNaN(target) && target > 0) {
                    el.textContent = '0';
                    animateNumber(el, target);
                }
            });
        }, 300);
    });

    // Search input focus animation
    const searchInput = document.querySelector('.search-box input');
    if (searchInput) {
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.style.transform = 'scale(1.02)';
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.style.transform = 'scale(1)';
        });
    }

    // Add ripple effect to buttons
    document.querySelectorAll('.btn-action, .btn-table').forEach(button => {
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
</script>
<?php
$extra_js = ob_get_clean();

// Include footer
include '../layout/footer.php';
?>