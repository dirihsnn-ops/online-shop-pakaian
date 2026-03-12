<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

// Ambil semua data detail penjualan + nama dari tabel pelanggan
$detail = mysqli_query($conn, "
    SELECT 
        p.id_penjualan,
        DATE_FORMAT(p.tanggal, '%d/%m/%Y %H:%i') as tgl,
        pl.nama_customer,
        pl.telepon,
        b.nama_barang,
        b.foto,
        d.jumlah,
        d.subtotal
    FROM penjualan p
    LEFT JOIN customer pl ON p.id_pelanggan = pl.id_customer
    LEFT JOIN detail_penjualan d ON p.id_penjualan = d.id_penjualan
    LEFT JOIN barang b ON d.id_barang = b.id_barang
    ORDER BY p.id_penjualan DESC
");

if (!$detail) {
    die("Query error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Penjualan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI';}
        body{background:#0b0f1c;padding:20px;color:white;}
        .card{background:rgba(18,24,38,0.95);border:1px solid #4a90e2;border-radius:25px;padding:25px;}
        table{width:100%;border-collapse:collapse;margin-top:20px;}
        th{text-align:left;padding:15px;color:#a0b8d9;border-bottom:2px solid #4a90e2;}
        td{padding:15px;border-bottom:1px solid #1e2f44;}
        .btn{background:#4a90e2;padding:10px 20px;border-radius:12px;color:white;text-decoration:none;}
        .btn-red{background:#d63031;}
        .badge{background:#1e3a5f;padding:4px 10px;border-radius:20px;font-size:12px;}
        .empty{text-align:center;padding:50px;color:#6a7e9e;}
    </style>
</head>
<body>
    <div class="card">
        <div style="display:flex;justify-content:space-between;">
            <h2><i class="fas fa-receipt"></i> Detail Penjualan</h2>
            <a href="../index.php" class="btn"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <?php if (mysqli_num_rows($detail) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($d = mysqli_fetch_assoc($detail)): ?>
                <tr>
                    <td>#<?= $d['id_penjualan'] ?></td>
                    <td><?= $d['tgl'] ?></td>
                    <td>
                        <?= htmlspecialchars($d['nama_customer'] ?? '-') ?>
                        <?php if (!empty($d['telepon'])): ?>
                            <br><small style="color:#8ba0c0;"><?= htmlspecialchars($d['telepon']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($d['nama_barang'] ?? '-') ?></td>
                    <td><?= $d['jumlah'] ?></td>
                    <td style="color:#00b894;">Rp <?= number_format($d['subtotal'] ?? 0,0,',','.') ?></td>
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