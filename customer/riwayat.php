<?php
session_start();
require_once '../config.php';

// CEK LOGIN - HARUS CUSTOMER!
if(!isset($_SESSION['customer'])) {
    header('Location: login.php');
    exit;
}
$customer = $_SESSION['customer'];

// AMBIL RIWAYAT TRANSAKSI
$riwayat = mysqli_query($conn, "
    SELECT 
        p.id_penjualan,
        DATE_FORMAT(p.tanggal, '%d/%m/%Y %H:%i') as tgl,
        COUNT(d.id_detail) as total_item,
        SUM(d.subtotal) as total_belanja
    FROM penjualan p
    JOIN detail_penjualan d ON p.id_penjualan = d.id_penjualan
    WHERE p.id_pelanggan = '{$customer['id_customer']}'
    GROUP BY p.id_penjualan
    ORDER BY p.id_penjualan DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Belanja</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
        body{background:linear-gradient(145deg,#0b0f1c,#1a1f33);padding:20px;}
        .container{max-width:1000px;margin:0 auto;}
        .card{background:rgba(0, 0, 0, 0.95);border:1px solid #c084fc;border-radius:25px;padding:25px;margin-bottom:25px;}
        .flex{display:flex;justify-content:space-between;align-items:center;}
        .text-white{color:white;}
        .text-green{color:#00b894;}
        .btn{background:#00b894;color:white;padding:12px 25px;border-radius:12px;text-decoration:none;}
        .btn-outline{background:transparent;border:2px solid #c084fc;color:white;}
        .btn-red{background:#d63031;}
        table{width:100%;border-collapse:collapse;color:white;}
        th{text-align:left;padding:15px;color:#a0b8d9;border-bottom:2px solid #c084fc;}
        td{padding:15px;border-bottom:1px solid rgba(0,184,148,0.2);}
        .badge{background:rgba(0, 0, 0, 0.2);color:#00b894;padding:5px 12px;border-radius:20px;font-size:12px;}
        .empty-state{text-align:center;padding:50px;color:#a0b8d9;}
        .empty-state i{font-size:60px;margin-bottom:15px;opacity:0.5;}
    </style>
</head>
<body>
    <div class="container">
        <div class="card flex">
            <h1 class="text-white"><i class="fas fa-history text-green"></i> Riwayat Belanja</h1>
            <div>
                <a href="dashboard.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
                <a href="logout.php" class="btn btn-red"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <div class="card">
            <?php if(mysqli_num_rows($riwayat) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Tanggal</th>
                            <th>Jumlah Item</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r = mysqli_fetch_assoc($riwayat)): ?>
                        <tr>
                            <td style="font-weight:bold; color:#00b894;">#<?= $r['id_penjualan'] ?></td>
                            <td><?= $r['tgl'] ?></td>
                            <td><?= $r['total_item'] ?> barang</td>
                            <td style="font-weight:700;">Rp <?= number_format($r['total_belanja'], 0, ',', '.') ?></td>
                            <td><span class="badge"><i class="fas fa-check-circle"></i> Selesai</span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-bag"></i>
                    <h3 style="color:white;">Belum ada transaksi</h3>
                    <p style="color:#a0b8d9; margin-top:10px;">Silahkan belanja di halaman dashboard</p>
                    <a href="dashboard.php" class="btn" style="margin-top:20px;"><i class="fas fa-store"></i> Belanja Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>