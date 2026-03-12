<?php
session_start();
include '../config.php';

// Cek login admin
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

// Ambil data customer
$data = mysqli_query($conn, "SELECT * FROM customer ORDER BY id_customer DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Customer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }
        body {
            background: linear-gradient(145deg, #0b0f1c, #1a1f33);
            color: white;
            padding: 30px 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header-card {
            background: rgba(20, 35, 55, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid #2a3a55;
            border-radius: 30px;
            padding: 20px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .header-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .header-title .icon-bg {
            background: linear-gradient(145deg, #00b894, #00cec9);
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }
        .header-title h2 {
            font-size: 26px;
            background: linear-gradient(to right, #fff, #b0d0ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-back {
            background: rgba(255,255,255,0.05);
            border: 1px solid #3a4a6a;
            border-radius: 30px;
            padding: 10px 25px;
            color: #b0c8e0;
            text-decoration: none;
        }
        .btn-back:hover {
            border-color: #00b894;
            color: white;
        }
        table {
            width: 100%;
            background: rgba(18,28,40,0.7);
            backdrop-filter: blur(8px);
            border-radius: 30px;
            padding: 20px;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 15px;
            color: #9cb8d8;
            border-bottom: 2px solid #00b894;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid rgba(0,184,148,0.1);
        }
        .badge {
            background: rgba(0,184,148,0.2);
            color: #00b894;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #6a809e;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <div class="header-title">
                <div class="icon-bg">
                    <i class="fas fa-users"></i>
                </div>
                <h2>Daftar Customer</h2>
            </div>
            <a href="../index.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <?php if (mysqli_num_rows($data) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td>#<?= $row['id_customer'] ?></td>
                        <td><?= htmlspecialchars($row['nama_customer']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['telepon'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
                        <td><span class="badge"><?= $row['status'] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 50px; background: rgba(0,0,0,0.2); border-radius: 30px;">
                <p>Belum ada customer.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>