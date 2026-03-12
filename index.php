<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user'])) {
    echo "<script>alert('⚠️ Silahkan login!'); window.location.href='login.php';</script>";
    exit;
}
$user = $_SESSION['user'];

// HITUNG OMSET
$omset = 0;
$cek_hari_ini = mysqli_query($conn, "SELECT COUNT(*) as total FROM penjualan WHERE DATE(tanggal) = CURDATE()");
$transaksi_hari_ini = mysqli_fetch_assoc($cek_hari_ini)['total'];

if($transaksi_hari_ini > 0) {
    $result_omset = mysqli_query($conn, "
        SELECT COALESCE(SUM(d.subtotal), 0) as total
        FROM detail_penjualan d
        INNER JOIN penjualan p ON d.id_penjualan = p.id_penjualan
        WHERE DATE(p.tanggal) = CURDATE()
    ");
    $row = mysqli_fetch_assoc($result_omset);
    $omset = $row['total'];
}

$barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM barang"))['t'] ?? 0;
$pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM customer"))['t'] ?? 0;
$transaksi = $transaksi_hari_ini;

$recent = mysqli_query($conn, "
    SELECT 
        p.id_penjualan,
        DATE_FORMAT(p.tanggal, '%d/%m/%Y') as tgl,
        COALESCE(pl.nama_customer, '-') as nama,
        COALESCE(SUM(d.subtotal), 0) as total,
        COUNT(d.id_penjualan) as item
    FROM penjualan p
    LEFT JOIN customer pl ON p.id_pelanggan = pl.id_customer
    LEFT JOIN detail_penjualan d ON p.id_penjualan = d.id_penjualan
    GROUP BY p.id_penjualan
    ORDER BY p.id_penjualan DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Online Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
        body{background:linear-gradient(145deg,#0b0f1c,#1a1f33);padding:20px;}
        .container{max-width:1300px;margin:0 auto;}
        .card{background:rgba(18,24,38,0.95);border:1px solid rgba(74,144,226,0.3);border-radius:25px;padding:25px;margin-bottom:25px;}
        .flex{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:25px;}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:25px;}
        .text-white{color:white;}
        .text-blue{color:#4a90e2;}
        .bg-blue{background:linear-gradient(145deg,#4a90e2,#6c5ce7);}
        .stat-card{background:rgba(18,24,38,0.9);border:1px solid rgba(74,144,226,0.2);border-radius:20px;padding:25px;display:flex;justify-content:space-between;}
        .menu-item{background:rgba(18,24,38,0.9);border:1px solid rgba(255,255,255,0.05);border-radius:20px;padding:30px;text-align:center;text-decoration:none;display:block;}
        .menu-item:hover{border-color:#4a90e2;transform:scale(1.02);}
        .icon{width:60px;height:60px;border-radius:15px;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;}
        .btn{background:#4a90e2;color:white;padding:12px 25px;border-radius:12px;text-decoration:none;display:inline-block;}
        .btn-red{background:#d63031;}
        .trans-item{display:flex;justify-content:space-between;align-items:center;padding:15px;background:rgba(255,255,255,0.02);border-radius:15px;margin-bottom:10px;}
        .trans-id{background:rgba(74,144,226,0.15);padding:8px 15px;border-radius:10px;color:#4a90e2;}
        @media (max-width:768px){.grid-3,.grid-4{grid-template-columns:1fr;}}
    </style>
</head>
<body>
    <div class="container">
        <div class="card flex">
            <div class="flex" style="gap:15px;">
                <div class="bg-blue" style="width:65px;height:65px;border-radius:20px;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-store text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-white" style="font-size:28px;">ONLINE<span class="text-blue">SHOP</span></h1>
                    <p style="color:#a0b8d9;"><?= date('d F Y') ?></p>
                    <p style="color:#4a90e2; font-size:12px;"><i class="fas fa-user-shield"></i> <?= htmlspecialchars($user['nama_lengkap'] ?? 'Admin') ?></p>
                </div>
            </div>
            <div style="display:flex; gap:10px;">
                <div style="background:rgba(74,144,226,0.15);border:1px solid #4a90e2;padding:15px 25px;border-radius:15px;">
                    <p style="color:#a0b8d9;font-size:12px;">OMSET HARI INI</p>
                    <h2 style="color:white;font-size:32px;">Rp <?= number_format($omset, 0, ',', '.') ?></h2>
                    <p style="color:#4a90e2;font-size:11px;text-align:right;"><?= $transaksi ?> transaksi</p>
                </div>
                <a href="logout.php" class="btn btn-red" style="display:flex; align-items:center; gap:8px;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <div class="grid-3" style="margin-bottom:30px;">
            <div class="stat-card">
                <div><p style="color:#a0b8d9;">Barang</p><p style="color:white;font-size:36px;"><?= $barang ?></p></div>
                <div class="bg-blue" style="width:60px;height:60px;border-radius:18px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-box text-white"></i></div>
            </div>
            <div class="stat-card">
                <div><p style="color:#a0b8d9;">Pelanggan</p><p style="color:white;font-size:36px;"><?= $pelanggan ?></p></div>
                <div style="background:linear-gradient(145deg,#00b894,#00cec9);width:60px;height:60px;border-radius:18px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-users text-white"></i></div>
            </div>
            <div class="stat-card">
                <div><p style="color:#a0b8d9;">Transaksi</p><p style="color:white;font-size:36px;"><?= $transaksi ?></p></div>
                <div style="background:linear-gradient(145deg,#e17055,#d63031);width:60px;height:60px;border-radius:18px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-shopping-cart text-white"></i></div>
            </div>
        </div>
        
        <div class="grid-4" style="margin-bottom:30px;">
            <a href="admin/barang.php" class="menu-item">
                <div class="icon bg-blue"><i class="fas fa-box text-white text-xl"></i></div>
                <h4 style="color:white;">Barang</h4>
                <p style="color:#a0b8d9;font-size:13px;">Kelola stok & harga</p>
            </a>
            <a href="admin/pelanggan.php" class="menu-item">
                <div class="icon" style="background:linear-gradient(145deg,#00b894,#00cec9);"><i class="fas fa-users text-white text-xl"></i></div>
                <h4 style="color:white;">Pelanggan</h4>
                <p style="color:#a0b8d9;font-size:13px;">Data pelanggan toko</p>
            </a>
            <a href="admin/detail_penjualan.php" class="menu-item">
                <div class="icon" style="background:linear-gradient(145deg,#e17055,#d63031);"><i class="fas fa-clipboard-list text-white text-xl"></i></div>
                <h4 style="color:white;">Detail Penjualan</h4>
                <p style="color:#a0b8d9;font-size:13px;">Semua transaksi</p>
            </a>
            <a href="admin/laporan.php" class="menu-item">
                <div class="icon" style="background:linear-gradient(145deg,#fdcb6e,#e67e22);"><i class="fas fa-chart-line text-white text-xl"></i></div>
                <h4 style="color:white;">Laporan</h4>
                <p style="color:#a0b8d9;font-size:13px;">Analisa penjualan</p>
            </a>
        </div>
        
        <div class="card">
            <div class="flex" style="margin-bottom:20px;">
                <h3 style="color:white;"><i class="fas fa-history text-blue"></i> Transaksi Terakhir</h3>
                <span style="background:rgba(74,144,226,0.2);border:1px solid #4a90e2;color:#4a90e2;padding:8px 18px;border-radius:30px;">5 Terbaru</span>
            </div>
            
            <?php if($recent && mysqli_num_rows($recent) > 0): ?>
                <?php while($r = mysqli_fetch_assoc($recent)): ?>
                <div class="trans-item">
                    <div style="display:flex;align-items:center;gap:15px;">
                        <span class="trans-id">#<?= $r['id_penjualan'] ?></span>
                        <div>
                            <h4 style="color:white;"><?= htmlspecialchars($r['nama']) ?></h4>
                            <p style="color:#a0b8d9;font-size:12px;"><?= $r['item'] ?> item • <?= $r['tgl'] ?></p>
                        </div>
                    </div>
                    <span style="color:white;font-size:20px;font-weight:700;">Rp <?= number_format($r['total'], 0, ',', '.') ?></span>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align:center;padding:40px;color:#a0b8d9;">
                    <i class="fas fa-inbox" style="font-size:50px;margin-bottom:15px;opacity:0.5;"></i>
                    <p style="margin-bottom:10px;">Belum ada transaksi hari ini</p>
                    <a href="admin/detail_penjualan.php" class="btn" style="margin-top:15px;"><i class="fas fa-plus"></i> Transaksi Baru</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div style="display:flex; justify-content:flex-end; margin-top:10px;">
            <a href="customer/login.php" class="btn" style="background:#00b894;">
                <i class="fas fa-user-circle"></i> Login Pelanggan
            </a>
        </div>
    </div>
</body>
</html>