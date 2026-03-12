<?php
session_start();
include '../config.php';

if(!isset($_SESSION['user'])) {
    echo "<script>alert('⚠️ Silahkan login!'); window.location.href='../login.php';</script>";
    exit;
}
$user = $_SESSION['user'];

// TAMBAH BARANG
if(isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $foto = mysqli_real_escape_string($conn, $_POST['foto'] ?? '');
    
    $query = "INSERT INTO barang (nama_barang, harga, stok, foto) VALUES ('$nama', '$harga', '$stok', '$foto')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('✅ Barang berhasil ditambahkan!'); window.location.href='barang.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal: " . mysqli_error($conn) . "');</script>";
    }
    exit;
}

// HAPUS BARANG
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang = $id");
    echo "<script>alert('✅ Barang dihapus!'); window.location.href='barang.php';</script>";
    exit;
}

// UPDATE BARANG
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $foto = mysqli_real_escape_string($conn, $_POST['foto'] ?? '');
    
    $query = "UPDATE barang SET nama_barang='$nama', harga='$harga', stok='$stok', foto='$foto' WHERE id_barang=$id";
    mysqli_query($conn, $query);
    echo "<script>alert('✅ Barang diupdate!'); window.location.href='barang.php';</script>";
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM barang ORDER BY id_barang DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
        body{background:linear-gradient(145deg,#0b0f1c,#1a1f33);padding:20px;}
        .container{max-width:1300px;margin:0 auto;}
        .card{background:rgba(18,24,38,0.95);border:1px solid #4a90e2;border-radius:25px;padding:25px;margin-bottom:25px;}
        .flex{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;}
        .bg-blue{background:linear-gradient(145deg,#4a90e2,#6c5ce7);}
        .btn{background:#4a90e2;color:white;padding:12px 25px;border-radius:12px;text-decoration:none;border:none;cursor:pointer;}
        .btn-green{background:linear-gradient(145deg,#00b894,#00cec9);}
        .btn-red{background:#d63031;}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:15px;}
        table{width:100%;border-collapse:collapse;color:white;}
        th{text-align:left;padding:15px;color:#a0b8d9;border-bottom:2px solid #4a90e2;}
        td{padding:15px;border-bottom:1px solid rgba(74,144,226,0.2);}
        .product-img{width:60px;height:60px;border-radius:12px;object-fit:cover;border:2px solid #4a90e2;}
        .product-icon{width:60px;height:60px;background:rgba(74,144,226,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;color:#4a90e2;}
        .badge-success{background:rgba(0,184,148,0.2);color:#00b894;padding:5px 12px;border-radius:20px;}
        .badge-warning{background:rgba(253,203,110,0.2);color:#fdcb6e;padding:5px 12px;border-radius:20px;}
        input, select{width:100%;padding:12px;background:white;border:2px solid #4a90e2;border-radius:12px;color:black;}
        .modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.8);align-items:center;justify-content:center;}
        .modal-content{background:rgba(18,24,38,0.95);border:2px solid #4a90e2;border-radius:25px;padding:30px;width:90%;max-width:500px;}
        .note{color:#a0b8d9;font-size:12px;margin-top:5px;}
        @media (max-width:768px){.grid-4{grid-template-columns:1fr;}}
    </style>
</head>
<body>
    <div class="container">
        <div class="card flex">
            <div class="flex" style="gap:15px;">
                <div class="bg-blue" style="width:55px;height:55px;border-radius:15px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-box text-white"></i></div>
                <h2 class="text-white">Manajemen Barang</h2>
            </div>
            <a href="../index.php" class="btn" style="background:transparent;border:2px solid #4a90e2;">Kembali</a>
        </div>
        
        <div class="card">
            <h3 style="color:white;margin-bottom:20px;">➕ Tambah Barang Baru</h3>
            <form method="POST">
                <div class="grid-4">
                    <input type="text" name="nama" placeholder="Nama Barang" required>
                    <input type="number" name="harga" placeholder="Harga" required>
                    <input type="number" name="stok" placeholder="Stok" required>
                    <input type="text" name="foto" placeholder="URL Gambar (Google)">
                    <button type="submit" name="simpan" class="btn btn-green" style="grid-column:span 4; padding:15px;"><i class="fas fa-save"></i> SIMPAN BARANG</button>
                </div>
                <p class="note"><i class="fas fa-info-circle"></i> Cara: Google Images → Klik kanan gambar → Salin alamat gambar</p>
            </form>
        </div>
        
        <div class="card">
            <div class="flex" style="margin-bottom:20px;">
                <h3 style="color:white;"><i class="fas fa-list"></i> Daftar Barang</h3>
                <span style="background:rgba(74,144,226,0.2); color:#4a90e2; padding:8px 16px; border-radius:20px;">Total: <?= mysqli_num_rows($data) ?> barang</span>
            </div>
            
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) > 0): ?>
                            <?php while($b = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($b['foto'])): ?>
                                        <img src="<?= $b['foto'] ?>" class="product-img" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="product-icon" style="display:none;"><i class="fas fa-box"></i></div>
                                    <?php else: ?>
                                        <div class="product-icon"><i class="fas fa-box"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td style="font-family:monospace;">#<?= $b['id_barang'] ?></td>
                                <td style="font-weight:600;"><?= htmlspecialchars($b['nama_barang']) ?></td>
                                <td><span class="badge-success">Rp <?= number_format($b['harga'],0,',','.') ?></span></td>
                                <td>
                                    <?php if($b['stok'] > 10): ?>
                                        <span class="badge-success"><?= $b['stok'] ?> unit</span>
                                    <?php elseif($b['stok'] > 0): ?>
                                        <span class="badge-warning"><?= $b['stok'] ?> unit</span>
                                    <?php else: ?>
                                        <span style="color:#d63031;">Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button onclick='edit(<?= json_encode($b) ?>)' style="background:#fdcb6e; border:none; color:black; padding:8px 12px; border-radius:8px; margin-right:5px; cursor:pointer;"><i class="fas fa-edit"></i></button>
                                    <a href="?hapus=<?= $b['id_barang'] ?>" onclick="return confirm('Hapus <?= htmlspecialchars($b['nama_barang']) ?>?')" style="background:#d63031; color:white; padding:8px 12px; border-radius:8px; text-decoration:none;"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; padding:50px; color:#a0b8d9;"><i class="fas fa-box-open" style="font-size:48px; margin-bottom:15px;"></i><p>Belum ada data barang</p></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="flex" style="margin-bottom:20px;">
                <h3 style="color:white;">✏️ Edit Barang</h3>
                <button onclick="closeModal()" style="background:none; border:none; color:white; font-size:24px; cursor:pointer;">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="id" id="edit_id">
                <input type="text" name="nama" id="edit_nama" placeholder="Nama Barang" required style="width:100%; margin-bottom:15px; padding:12px;">
                <input type="number" name="harga" id="edit_harga" placeholder="Harga" required style="width:100%; margin-bottom:15px; padding:12px;">
                <input type="number" name="stok" id="edit_stok" placeholder="Stok" required style="width:100%; margin-bottom:15px; padding:12px;">
                <input type="text" name="foto" id="edit_foto" placeholder="URL Gambar" style="width:100%; margin-bottom:10px; padding:12px;">
                <p class="note">*Kosongi jika tidak ingin ganti foto</p>
                <div style="display:flex; gap:10px; margin-top:20px;">
                    <button type="submit" name="update" class="btn btn-green" style="flex:1; padding:12px;"><i class="fas fa-save"></i> UPDATE</button>
                    <button type="button" onclick="closeModal()" class="btn" style="flex:1; background:rgba(255,255,255,0.1);">BATAL</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
    function edit(b) {
        document.getElementById('modal').style.display = 'flex';
        document.getElementById('edit_id').value = b.id_barang;
        document.getElementById('edit_nama').value = b.nama_barang;
        document.getElementById('edit_harga').value = b.harga;
        document.getElementById('edit_stok').value = b.stok;
        document.getElementById('edit_foto').value = b.foto || '';
    }
    function closeModal() { document.getElementById('modal').style.display = 'none'; }
    window.onclick = function(e) { if(e.target == document.getElementById('modal')) closeModal(); }
    </script>
</body>
</html>