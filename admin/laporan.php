<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

// Hitung omset hari ini
$omset_hari = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COALESCE(SUM(d.subtotal),0) as total
    FROM penjualan p
    JOIN detail_penjualan d ON p.id_penjualan = d.id_penjualan
    WHERE DATE(p.tanggal) = CURDATE()
"))['total'] ?? 0;

// Hitung omset bulan ini
$omset_bulan = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COALESCE(SUM(d.subtotal),0) as total
    FROM penjualan p
    JOIN detail_penjualan d ON p.id_penjualan = d.id_penjualan
    WHERE MONTH(p.tanggal) = MONTH(CURDATE()) AND YEAR(p.tanggal) = YEAR(CURDATE())
"))['total'] ?? 0;

// Ambil semua transaksi
$transaksi = mysqli_query($conn, "
    SELECT 
        p.id_penjualan,
        DATE_FORMAT(p.tanggal, '%d/%m/%Y') as tgl,
        pl.nama_customer,
        COUNT(d.id_detail) as total_item,
        SUM(d.subtotal) as total
    FROM penjualan p
    LEFT JOIN customer pl ON p.id_pelanggan = pl.id_customer
    LEFT JOIN detail_penjualan d ON p.id_penjualan = d.id_penjualan
    GROUP BY p.id_penjualan
    ORDER BY p.id_penjualan DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI';}
        body{background:#0b0f1c;padding:20px;color:white;}
        .card{background:rgba(18,24,38,0.95);border:1px solid #f39c12;border-radius:25px;padding:25px;margin-bottom:20px;}
        .flex{display:flex;gap:20px;flex-wrap:wrap;}
        .stat-box{
            flex:1;
            background:#121e2a;
            border:1px solid #2a4055;
            border-radius:20px;
            padding:20px;
            min-width:200px;
        }
        .stat-box h3{color:#f39c12;font-size:2rem;}
        table{width:100%;border-collapse:collapse;margin-top:20px;}
        th{text-align:left;padding:15px;color:#a0b8d9;border-bottom:2px solid #f39c12;}
        td{padding:15px;border-bottom:1px solid #1e2f44;}
        .btn{background:#f39c12;padding:10px 20px;border-radius:12px;color:white;text-decoration:none;}
        .empty{text-align:center;padding:50px;color:#6a7e9e;}
    </style>
</head>
<body>
    <div class="card">
        <div style="display:flex;justify-content:space-between;">
            <h2><i class="fas fa-chart-line"></i> Laporan Penjualan</h2>
            <a href="../index.php" class="btn"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <div class="flex" style="margin-top:20px;">
            <div class="stat-box">
                <p>Omset Hari Ini</p>
                <h3>Rp <?= number_format($omset_hari,0,',','.') ?></h3>
            </div>
            <div class="stat-box">
                <p>Omset Bulan Ini</p>
                <h3>Rp <?= number_format($omset_bulan,0,',','.') ?></h3>
            </div>
        </div>

        <?php if (mysqli_num_rows($transaksi) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($t = mysqli_fetch_assoc($transaksi)): ?>
                <tr>
                    <td>#<?= $t['id_penjualan'] ?></td>
                    <td><?= $t['tgl'] ?></td>
                    <td><?= htmlspecialchars($t['nama_customer'] ?? '-') ?></td>
                    <td><?= $t['total_item'] ?> item</td>
                    <td style="color:#00b894;">Rp <?= number_format($t['total'] ?? 0,0,',','.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="empty">
                <i class="fas fa-inbox fa-3x"></i>
                <p>Belum ada data transaksi</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>