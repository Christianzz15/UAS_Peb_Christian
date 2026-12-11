<?php
require_once 'config/config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> — Sistem Operasional & POS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js"></script>
    <style>
        .landing-nav {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            padding: 14px 0;
        }
        .landing-container {
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .landing-nav-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .landing-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 700;
            font-size: 17px;
        }
        .landing-logo-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, #C6A64B, #8E6F21);
            color: #0B0B0B;
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .landing-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .landing-hero {
            padding: 150px 24px 90px;
            text-align: center;
            background: radial-gradient(circle at top center, rgba(198, 166, 75, 0.16), transparent 60%);
        }
        .hero-pill {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--accent-gold-soft);
            color: var(--accent-gold);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }
        .landing-hero h1 {
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 800;
            max-width: 780px;
            margin: 0 auto 16px;
            line-height: 1.2;
            color: var(--text-primary);
        }
        .landing-hero p {
            font-size: 16px;
            max-width: 620px;
            margin: 0 auto 32px;
            color: var(--text-secondary);
        }
        .hero-cta-group {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .landing-section {
            padding: 72px 0;
        }
        .section-heading {
            text-align: center;
            margin-bottom: 44px;
        }
        .section-heading h2 {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        .section-heading p {
            color: var(--text-secondary);
            font-size: 14.5px;
        }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .feature-box {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 28px 24px;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .feature-box:hover {
            transform: translateY(-4px);
            border-color: var(--accent-gold);
        }
        .feature-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--accent-gold-soft);
            color: var(--accent-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .feature-box h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-primary);
        }
        .feature-box p {
            font-size: 13.5px;
            color: var(--text-secondary);
            line-height: 1.65;
        }
        .landing-footer {
            border-top: 1px solid var(--border-color);
            padding: 28px 24px;
            text-align: center;
            font-size: 13px;
            color: var(--text-secondary);
        }
    </style>
</head>
<body>
    <nav class="landing-nav">
        <div class="landing-container landing-nav-inner">
            <a href="index.php" class="landing-logo">
                <div class="landing-logo-badge">SE</div>
                <span><?php echo APP_NAME; ?></span>
            </a>
            <div class="landing-actions">
                <button type="button" class="theme-toggle-btn" data-theme-toggle onclick="toggleScentoryTheme()">
                    ☀️ <span>Light Mode</span>
                </button>
                <a href="login.php" class="btn btn-primary" style="padding: 9px 20px; min-width: auto; border-radius: 8px;">Masuk</a>
            </div>
        </div>
    </nav>

    <section class="landing-hero">
        <div class="landing-container">
            <span class="hero-pill">Retail & Operations Management</span>
            <h1>Kelola Operasional & Penjualan dalam Satu Sistem Terpadu</h1>
            <p>Pantau persediaan barang, catat transaksi kasir secara cepat, kelola pembelian pemasok, dan evaluasi laporan bisnis secara akurat.</p>
            <div class="hero-cta-group">
                <a href="login.php" class="btn btn-primary">Masuk ke Dashboard</a>
                <a href="#fitur" class="btn btn-secondary" style="background: var(--bg-surface); color: var(--text-primary); border: 1px solid var(--border-color);">Lihat Fitur Utama</a>
            </div>
        </div>
    </section>

    <section class="landing-section" id="fitur">
        <div class="landing-container">
            <div class="section-heading">
                <h2>Modul Operasional Utama</h2>
                <p>Dirancang untuk mempercepat pencatatan harian dan menjaga akurasi stok</p>
            </div>
            <div class="feature-grid">
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    </div>
                    <h3>Kasir & Point of Sale</h3>
                    <p>Pencarian barang cepat, perhitungan diskon, PPN dinamis, kembalian otomatis, serta cetak struk transaksi.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    </div>
                    <h3>Manajemen Stok & Gudang</h3>
                    <p>Pemantauan stok minimum secara real-time untuk mencegah kekosongan barang dan pencatatan pembelian dari vendor.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    </div>
                    <h3>Laporan & Hak Akses</h3>
                    <p>Rekap penjualan dan pembelian terstruktur dengan pembagian hak akses pengguna sesuai peran operasional.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="landing-footer">
        <div class="landing-container">
            &copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>