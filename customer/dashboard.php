<?php
session_start();
require_once '../config.php';

if(!isset($_SESSION['customer'])) {
    header('Location: login.php');
    exit;
}
$customer = $_SESSION['customer'];

// KERANJANG - PAKE KODE LO YANG ASLI
if(isset($_POST['tambah_keranjang'])) {
    $id_barang = $_POST['id_barang'];
    $barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$id_barang'"));
    
    if($barang['stok'] < 1) {
        echo "<script>alert('Stok habis!');</script>";
    } else {
        if(!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];
        
        $found = false;
        foreach($_SESSION['keranjang'] as $key => $item) {
            if($item['id_barang'] == $id_barang) {
                $_SESSION['keranjang'][$key]['jumlah']++;
                $found = true;
                break;
            }
        }
        if(!$found) {
            $_SESSION['keranjang'][] = [
                'id_barang' => $barang['id_barang'],
                'nama_barang' => $barang['nama_barang'],
                'harga' => $barang['harga'],
                'jumlah' => 1,
                'foto' => $barang['foto'],
                'stok' => $barang['stok']
            ];
        }
        echo "<script>alert('Ditambahkan!'); window.location.href='dashboard.php';</script>";
    }
    exit;
}

if(isset($_GET['hapus_keranjang'])) {
    $index = $_GET['hapus_keranjang'];
    unset($_SESSION['keranjang'][$index]);
    $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
    echo "<script>window.location.href='dashboard.php';</script>";
    exit;
}

// CHECKOUT - UDAH GUE TAMBAHIN NAMA CUSTOMER!
if(isset($_POST['checkout'])) {
    if(empty($_SESSION['keranjang'])) {
        echo "<script>alert('Keranjang kosong!');</script>";
        exit;
    }
    
    mysqli_begin_transaction($conn);
    try {
        mysqli_query($conn, "INSERT INTO penjualan (tanggal, id_pelanggan) VALUES (NOW(), '{$customer['id_customer']}')");
        $id_penjualan = mysqli_insert_id($conn);
        
        foreach($_SESSION['keranjang'] as $item) {
            $subtotal = $item['harga'] * $item['jumlah'];
            $nama_customer = mysqli_real_escape_string($conn, $customer['nama_customer']);
            
            // ✅ SEKARANG NAMA CUSTOMER IKUT TERSIMPAN DI DETAIL_PENJUALAN!
            mysqli_query($conn, "INSERT INTO detail_penjualan (id_detail, id_penjualan, id_barang, nama_customer, jumlah, subtotal) 
                                  VALUES (null, '$id_penjualan', '{$item['id_barang']}', '$nama_customer', '{$item['jumlah']}', '$subtotal')");
            
            mysqli_query($conn, "UPDATE barang SET stok = stok - {$item['jumlah']} WHERE id_barang = '{$item['id_barang']}'");
        }
        
        mysqli_commit($conn);
        unset($_SESSION['keranjang']);
        echo "<script>alert('Checkout berhasil!'); window.location.href='riwayat.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Gagal: " . $e->getMessage() . "');</script>";
    }
    exit;
}

// AMBIL PRODUK
$produk = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY id_barang DESC");

// HITUNG KERANJANG
$total_keranjang = 0;
$jumlah_item = 0;
if(isset($_SESSION['keranjang'])) {
    foreach($_SESSION['keranjang'] as $item) {
        $total_keranjang += $item['harga'] * $item['jumlah'];
        $jumlah_item += $item['jumlah'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODERNTHREADS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:system-ui,-apple-system,'Segoe UI',sans-serif;}
        body{background:#0c0c0c;color:#fff;}
        
        /* Navbar */
        .navbar{
            position:fixed;top:0;width:100%;
            background:rgba(12,12,12,0.95);
            border-bottom:1px solid #333;
            padding:1rem 5%;
            display:flex;justify-content:space-between;align-items:center;
            z-index:1000;
        }
        .logo{
            font-size:1.8rem;font-weight:800;
            background:linear-gradient(135deg,#c084fc,#f87171);
            -webkit-background-clip:text;-webkit-text-fill-color:transparent;
            cursor:pointer;
        }
        .nav-links{display:flex;gap:2rem;align-items:center;}
        .nav-links a{
            color:#fff;text-decoration:none;
            transition:0.2s;cursor:pointer;
        }
        .nav-links a:hover{color:#c084fc;}
        .location-btn{
            background:#1a1a1a;color:#c084fc;padding:0.5rem 1rem;
            border-radius:50px;font-size:0.9rem;border:1px solid #333;
            cursor:pointer;display:flex;align-items:center;gap:0.5rem;
        }
        .cart-icon{
            position:relative;cursor:pointer;
            background:none;border:none;color:#fff;font-size:1.5rem;
        }
        .badge{
            position:absolute;top:-8px;right:-8px;
            background:#f87171;color:#fff;
            border-radius:50%;width:20px;height:20px;
            font-size:12px;display:flex;align-items:center;justify-content:center;
        }
        .riwayat-btn{
            background:linear-gradient(135deg,#c084fc,#f87171);
            color:#fff;padding:0.5rem 1.2rem;border-radius:50px;
            text-decoration:none;font-size:0.9rem;
        }
        .logout-btn{
            background:linear-gradient(135deg,#c084fc,#f87171);
            color:#fff;padding:0.5rem 1.2rem;border-radius:50px;
            text-decoration:none;font-size:0.9rem;
        }
        
        /* Hero */
        .hero{
            margin-top:80px;height:60vh;
            background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),
                        url('https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?auto=format&fit=crop&w=2000&q=80');
            background-size:cover;background-position:center;
            display:flex;align-items:center;justify-content:center;text-align:center;
        }
        .hero h1{font-size:4rem;margin-bottom:1rem;}
        .hero p{font-size:1.2rem;margin-bottom:2rem;opacity:0.9;}
        
        /* Search */
        .search-section{
            width:90%;max-width:1200px;margin:-30px auto 2rem;
        }
        .search-container{
            background:#1e1e1e;border-radius:50px;
            display:flex;align-items:center;padding:0.3rem;
            border:1px solid #333;
        }
        .search-box{
            flex:1;background:transparent;border:none;
            color:#fff;padding:1rem 1.5rem;font-size:1rem;
            outline:none;
        }
        .search-btn{
            background:linear-gradient(135deg,#c084fc,#f87171);
            border:none;color:#fff;padding:0.8rem 2rem;
            border-radius:50px;margin-right:0.3rem;cursor:pointer;
        }
        
        /* Filter */
        .filter-section{
            width:90%;max-width:1200px;margin:2rem auto;
            background:#1a1a1a;border-radius:20px;padding:1.5rem;
        }
        .filter-grid{
            display:flex;flex-wrap:wrap;gap:1.5rem;align-items:center;
        }
        .category-filter{display:flex;gap:0.5rem;flex-wrap:wrap;}
        .category-btn{
            padding:0.5rem 1.5rem;border-radius:50px;
            border:1px solid #333;background:#0c0c0c;
            color:#fff;cursor:pointer;transition:0.2s;
        }
        .category-btn.active{
            background:linear-gradient(135deg,#c084fc,#f87171);
            border-color:transparent;
        }
        .price-control{
            display:flex;align-items:center;gap:0.5rem;
            background:#0c0c0c;border:1px solid #333;
            border-radius:50px;padding:0.3rem;
        }
        .price-btn{
            width:35px;height:35px;border-radius:50%;
            background:#1a1a1a;border:1px solid #333;
            color:#fff;font-size:1.2rem;cursor:pointer;
            display:flex;align-items:center;justify-content:center;
        }
        .price-btn:hover{background:#c084fc;border-color:#c084fc;}
        .price-value{
            padding:0 1rem;font-weight:600;color:#c084fc;
        }
        .price-range{
            width:200px;margin-left:0.5rem;
        }
        .sort-select{
            padding:0.5rem 1.5rem;border-radius:50px;
            background:#0c0c0c;border:1px solid #333;color:#fff;
        }
        
        /* Products */
        .product-grid{
            width:90%;max-width:1200px;margin:2rem auto;
            display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
            gap:1.5rem;
        }
        .product-card{
            background:#1a1a1a;border-radius:20px;overflow:hidden;
            border:1px solid #333;transition:0.3s;
        }
        .product-card:hover{transform:translateY(-5px);border-color:#c084fc;}
        .product-image{
            height:250px;background-size:cover;background-position:center;
            cursor:pointer;
        }
        .product-info{padding:1.5rem;}
        .product-title{font-size:1.2rem;font-weight:600;margin-bottom:0.5rem;}
        .product-price{
            font-size:1.3rem;font-weight:700;
            background:linear-gradient(135deg,#c084fc,#f87171);
            -webkit-background-clip:text;-webkit-text-fill-color:transparent;
            margin:0.5rem 0;
        }
        .product-stok{color:#888;font-size:0.9rem;margin-bottom:1rem;}
        .add-to-cart{
            width:100%;background:linear-gradient(135deg,#c084fc,#f87171);
            border:none;color:#fff;padding:0.8rem;border-radius:50px;
            font-weight:600;cursor:pointer;
        }
        
        /* Sidebar */
        .sidebar{
            position:fixed;top:0;right:-400px;width:400px;height:100vh;
            background:#1a1a1a;border-left:1px solid #333;
            transition:0.3s;z-index:2000;display:flex;flex-direction:column;
        }
        .sidebar.open{right:0;}
        .sidebar-header{
            padding:1.5rem;background:linear-gradient(135deg,#c084fc,#f87171);
            display:flex;justify-content:space-between;
        }
        .close-sidebar{
            background:none;border:none;color:#fff;font-size:1.5rem;cursor:pointer;
        }
        .sidebar-items{flex:1;overflow-y:auto;padding:1.5rem;}
        .cart-item{
            display:flex;gap:1rem;margin-bottom:1rem;
            padding-bottom:1rem;border-bottom:1px solid #333;
        }
        .cart-item-image{
            width:70px;height:70px;border-radius:10px;
            background-size:cover;background-position:center;
        }
        .cart-item-details{flex:1;}
        .cart-item-title{font-weight:600;}
        .cart-item-price{color:#c084fc;}
        .remove-btn{
            color:#f87171;text-decoration:none;font-size:1.2rem;
        }
        .sidebar-footer{
            padding:1.5rem;border-top:1px solid #333;
            background:#0c0c0c;
        }
        .cart-total{
            display:flex;justify-content:space-between;
            font-size:1.2rem;font-weight:600;margin-bottom:1rem;
        }
        .checkout-btn{
            width:100%;background:linear-gradient(135deg,#4ade80,#22c55e);
            border:none;color:#fff;padding:1rem;border-radius:50px;
            font-weight:600;cursor:pointer;
        }
        
        /* Modal Product */
        .modal{
            position:fixed;top:50%;left:50%;transform:translate(-50%,-50%) scale(0.9);
            background:#1a1a1a;padding:2rem;border-radius:20px;
            z-index:3000;max-width:500px;width:90%;
            opacity:0;visibility:hidden;transition:0.3s;
        }
        .modal.active{opacity:1;visibility:visible;transform:translate(-50%,-50%) scale(1);}
        .modal-image{height:250px;border-radius:10px;margin-bottom:1rem;}
        .modal-close{
            position:absolute;top:1rem;right:1rem;
            background:#333;border:none;color:#fff;
            width:35px;height:35px;border-radius:50%;cursor:pointer;
        }
        
        /* Popup Lokasi dengan Marker Merah */
        .popup-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
            justify-content: center;
            align-items: center;
            z-index: 4000;
            backdrop-filter: blur(5px);
        }
        
        .popup-box {
            background: #1a1a1a;
            width: 90%;
            max-width: 700px;
            padding: 2rem;
            border-radius: 30px;
            border: 1px solid #c084fc;
            color: #fff;
            max-height: 85vh;
            overflow: auto;
        }
        
        .popup-box h2 {
            color: #c084fc;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .map-container {
            width: 100%;
            height: 350px;
            border-radius: 20px;
            overflow: hidden;
            margin: 1.5rem 0;
            border: 1px solid #333;
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }
        
        .info-lokasi {
            background: #0c0c0c;
            padding: 1.5rem;
            border-radius: 20px;
            margin: 1.5rem 0;
            border-left: 4px solid #c084fc;
        }
        
        .info-lokasi i {
            color: #c084fc;
            width: 25px;
        }
        
        .close-popup {
            background: linear-gradient(135deg,#c084fc,#f87171);
            color: #fff;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            display: block;
            margin: 0 auto;
        }
        
        /* Overlay */
        .overlay{
            position:fixed;inset:0;background:rgba(0,0,0,0.8);
            z-index:1999;opacity:0;visibility:hidden;transition:0.3s;
        }
        .overlay.active{opacity:1;visibility:visible;}
        
        /* Footer */
        footer{
            background:#1a1a1a;padding:3rem 5% 1rem;
            margin-top:3rem;border-top:1px solid #333;
        }
        .footer-container{
            max-width:1200px;margin:0 auto;
            display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:2rem;
        }
        .footer-col h3{color:#c084fc;margin-bottom:1rem;}
        .footer-col ul{list-style:none;}
        .footer-col ul li{margin-bottom:0.5rem;}
        .footer-col ul li a{color:#888;text-decoration:none;cursor:pointer;}
        .footer-col ul li a:hover{color:#fff;}
        .social-links{display:flex;gap:1rem;margin-top:1rem;}
        .social-links a{color:#fff;font-size:1.3rem;}
        .copyright{text-align:center;padding-top:2rem;margin-top:2rem;border-top:1px solid #333;color:#888;}
        
        /* Toast */
        .toast{
            position:fixed;bottom:2rem;right:2rem;
            background:#1a1a1a;color:#fff;padding:1rem 2rem;
            border-radius:50px;border-left:4px solid #4ade80;
            transform:translateX(400px);transition:0.3s;z-index:5000;
        }
        .toast.show{transform:translateX(0);}
        
        @media (max-width:768px){
            .hero h1{font-size:2.5rem;}
            .sidebar{width:100%;right:-100%;}
            .map-container{height:250px;}
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo" onclick="scrollToTop()">MODERNTHREADS</div>
        <div class="nav-links">
            <a onclick="scrollToHero()">Home</a>
            <a onclick="scrollToProducts()">Shop</a>
            <div class="location-btn" id="openPopupLokasi">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <span style="color:#888;">Hi, <?= htmlspecialchars($customer['nama_customer']) ?></span>
            <button class="cart-icon" id="cartBtn">
                🛒 <span class="badge"><?= $jumlah_item ?></span>
            </button>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="home">
        <div>
            <h1>FASHION 2026</h1>
            <p>Premium quality for modern lifestyle</p>
            <button class="add-to-cart" style="width:200px;margin:0 auto;" onclick="scrollToProducts()">
                Shop Now
            </button>
        </div>
    </section>

    <!-- Search -->
    <div class="search-section">
        <div class="search-container">
            <input type="text" class="search-box" id="searchInput" placeholder="Cari produk...">
            <button class="search-btn" id="searchBtn" onclick="searchAndScroll()">Cari</button>
        </div>
    </div>

    <!-- Filter -->
    <div class="filter-section">
        <div class="filter-grid">
            <div class="category-filter">
                <button class="category-btn active" data-category="all">Semua</button>
                <button class="category-btn" data-category="baju">Baju</button>
                <button class="category-btn" data-category="celana">Celana</button>
                <button class="category-btn" data-category="jaket">Jaket</button>
                <button class="category-btn" data-category="aksesoris">Aksesoris</button>
            </div>
            
            <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
                <div class="price-control">
                    <button class="price-btn" id="minPriceBtn">−</button>
                    <span class="price-value" id="priceValue">Rp 500k</span>
                    <button class="price-btn" id="plusPriceBtn">+</button>
                </div>
                <input type="range" id="priceFilter" min="50000" max="1000000" value="500000" step="10000" class="price-range">
            </div>

            <select class="sort-select" id="sortSelect">
                <option value="default">Urutkan</option>
                <option value="price-asc">Harga Terendah</option>
                <option value="price-desc">Harga Tertinggi</option>
            </select>
        </div>
    </div>

    <!-- Products -->
    <div class="product-grid" id="productGrid">
        <?php while($p = mysqli_fetch_assoc($produk)): 
            // Tentukan kategori berdasarkan nama - FIX THEIV MASUK JAKET!
            $kategori = 'baju'; // default
            $nama_lower = strtolower($p['nama_barang']);
            
            // CEK JAKET DULU (TERMASUK THEIV)
            if(strpos($nama_lower, 'jaket') !== false) {
                $kategori = 'jaket';
            }
            elseif(strpos($nama_lower, 'theiv') !== false) {
                $kategori = 'jaket';
            }
            elseif(strpos($nama_lower, 'north face') !== false) {
                $kategori = 'jaket';
            }
            elseif(strpos($nama_lower, 'tnf') !== false) {
                $kategori = 'jaket';
            }
            elseif(strpos($nama_lower, 'jacket') !== false) {
                $kategori = 'jaket';
            }
            elseif(strpos($nama_lower, 'hoodie') !== false) {
                $kategori = 'jaket';
            }
            elseif(strpos($nama_lower, 'sweater') !== false) {
                $kategori = 'jaket';
            }
            elseif(strpos($nama_lower, 'vest') !== false) {
                $kategori = 'jaket';
            }
            elseif(strpos($nama_lower, 'outer') !== false) {
                $kategori = 'jaket';
            }
            // BARU CEK CELANA
            elseif(strpos($nama_lower, 'celana') !== false) {
                $kategori = 'celana';
            }
            elseif(strpos($nama_lower, 'jeans') !== false) {
                $kategori = 'celana';
            }
            elseif(strpos($nama_lower, 'pants') !== false) {
                $kategori = 'celana';
            }
            elseif(strpos($nama_lower, 'trousers') !== false) {
                $kategori = 'celana';
            }
            elseif(strpos($nama_lower, 'chino') !== false) {
                $kategori = 'celana';
            }
            // CEK AKSESORIS
            elseif(strpos($nama_lower, 'topi') !== false || 
                   strpos($nama_lower, 'cap') !== false ||
                   strpos($nama_lower, 'hat') !== false ||
                   strpos($nama_lower, 'kacamata') !== false ||
                   strpos($nama_lower, 'glasses') !== false ||
                   strpos($nama_lower, 'jam') !== false ||
                   strpos($nama_lower, 'watch') !== false ||
                   strpos($nama_lower, 'kalung') !== false ||
                   strpos($nama_lower, 'necklace') !== false ||
                   strpos($nama_lower, 'gelang') !== false ||
                   strpos($nama_lower, 'bracelet') !== false ||
                   strpos($nama_lower, 'cincin') !== false ||
                   strpos($nama_lower, 'ring') !== false ||
                   strpos($nama_lower, 'tas') !== false ||
                   strpos($nama_lower, 'bag') !== false) {
                $kategori = 'aksesoris';
            }
            // Selain itu tetap baju
        ?>
        <div class="product-card" data-category="<?= $kategori ?>" data-price="<?= $p['harga'] ?>">
            <div class="product-image" style="background-image: url(<?= !empty($p['foto']) ? $p['foto'] : 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80' ?>);" onclick="showModal('<?= $p['id_barang'] ?>', '<?= addslashes($p['nama_barang']) ?>', '<?= $p['harga'] ?>', '<?= addslashes($p['foto']) ?>', '<?= $p['stok'] ?>')"></div>
            <div class="product-info">
                <div class="product-title"><?= htmlspecialchars($p['nama_barang']) ?></div>
                <div class="product-price">Rp <?= number_format($p['harga'],0,',','.') ?></div>
                <div class="product-stok">Stok: <?= $p['stok'] ?></div>
                <form method="POST">
                    <input type="hidden" name="id_barang" value="<?= $p['id_barang'] ?>">
                    <input type="hidden" name="jumlah" value="1">
                    <button type="submit" name="tambah_keranjang" class="add-to-cart">+ Keranjang</button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Cart Sidebar -->
    <div class="sidebar" id="cartSidebar">
        <div class="sidebar-header">
            <h2>Keranjang</h2>
            <button class="close-sidebar" id="closeCart">✕</button>
        </div>
        <div class="sidebar-items">
            <?php if(empty($_SESSION['keranjang'])): ?>
                <div style="text-align:center;padding:2rem;">Keranjang kosong</div>
            <?php else: ?>
                <?php foreach($_SESSION['keranjang'] as $idx => $item): ?>
                <div class="cart-item">
                    <div class="cart-item-image" style="background-image: url(<?= $item['foto'] ?: 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80' ?>);"></div>
                    <div class="cart-item-details">
                        <div class="cart-item-title"><?= $item['nama_barang'] ?></div>
                        <div class="cart-item-price">Rp <?= number_format($item['harga'],0,',','.') ?> x <?= $item['jumlah'] ?></div>
                        <a href="?hapus_keranjang=<?= $idx ?>" class="remove-btn" onclick="return confirm('Hapus?')">Hapus</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="sidebar-footer">
            <div class="cart-total">
                <span>Total</span>
                <span>Rp <?= number_format($total_keranjang,0,',','.') ?></span>
            </div>
            <form method="POST">
                <button type="submit" name="checkout" class="checkout-btn" <?= empty($_SESSION['keranjang']) ? 'disabled style="opacity:0.5"' : '' ?>>Checkout</button>
            </form>
        </div>
    </div>

    <!-- Modal Product -->
    <div class="modal" id="productModal">
        <button class="modal-close" id="closeModal">✕</button>
        <div class="modal-image" id="modalImage"></div>
        <h2 id="modalTitle"></h2>
        <p id="modalDesc" style="margin:1rem 0;color:#888;">Stok tersedia</p>
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <span class="product-price" id="modalPrice"></span>
            <form method="POST" id="modalForm">
                <input type="hidden" name="id_barang" id="modalId">
                <input type="hidden" name="jumlah" value="1">
                <button type="submit" name="tambah_keranjang" class="add-to-cart" style="width:auto;padding:0.8rem 2rem;">Tambah</button>
            </form>
        </div>
    </div>

    <!-- POPUP LOKASI DENGAN MARKER MERAH -->
    <div class="popup-overlay" id="popupLokasi">
        <div class="popup-box">
            <h2><i class="fas fa-map-marker-alt" style="color: #c084fc;"></i> Lokasi Toko Kami</h2>
            
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.067776975888!2d107.7568113151858!3d-6.966444100000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c2f8c0a96a1b%3A0xef14d9b1a6ddb8e5!2sSMK%20Ugina%20Rancaekek!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                    allowfullscreen="" 
                    loading="lazy"
                    title="Lokasi MODERNTHREADS">
                </iframe>
            </div>
            
            <div class="info-lokasi">
                <p style="font-weight:600; font-size:1.2rem; margin-bottom:1rem;"><i class="fas fa-store"></i> MODERNTHREADS Store</p>
                <p><i class="fas fa-map-pin"></i> SMK Lugina Rancaekek, Jl. Pendidikan No. 123, Rancaekek, Bandung</p>
                <p><i class="fas fa-clock"></i> Jam Operasional: 09:00 - 21:00 WIB</p>
                <p><i class="fas fa-phone"></i> Telepon: +62 22 8794 1234</p>
                <p><i class="fas fa-globe"></i> Email: info@modernthreads.com</p>
                <p style="margin-top:1rem; color:#c084fc;"><i class="fas fa-check-circle"></i> Marker merah menunjukkan lokasi tepat toko kami</p>
            </div>
            
            <button class="close-popup" id="closePopupLokasi">Tutup</button>
        </div>
    </div>

    <!-- Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Toast -->
    <div class="toast" id="toast">Notifikasi</div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>MODERNTHREADS</h3>
                <p style="color:#888;">Premium fashion for modern lifestyle.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                 <a href="riwayat.php" class="riwayat-btn">
                <i class="fas fa-history"></i>
            </a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Links</h3>
                <ul>
                    <li><a onclick="scrollToHero()">Home</a></li>
                    <li><a onclick="scrollToProducts()">Shop</a></li>
                    <li><a onclick="showToast('✨ MODERNTHREADS - Fashion Premium sejak 2026')">About</a></li>
                    <li><a id="footerLokasi">Location</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> info@modernthreads.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> SMK Lugina Rancaekek</li>
                </ul>
            </div>
        </div>
        <div class="copyright">© 2026 MODERNTHREADS</div>
    </footer>

    <script>
        // Elements
        const cartBtn = document.getElementById('cartBtn');
        const cartSidebar = document.getElementById('cartSidebar');
        const closeCart = document.getElementById('closeCart');
        const overlay = document.getElementById('overlay');
        const modal = document.getElementById('productModal');
        const closeModal = document.getElementById('closeModal');
        const toast = document.getElementById('toast');
        const popupLokasi = document.getElementById('popupLokasi');
        const openPopupBtns = document.querySelectorAll('#openPopupLokasi, #footerLokasi');
        const closePopup = document.getElementById('closePopupLokasi');

        // Cart Sidebar
        cartBtn.addEventListener('click', () => {
            cartSidebar.classList.add('open');
            overlay.classList.add('active');
        });

        closeCart.addEventListener('click', () => {
            cartSidebar.classList.remove('open');
            overlay.classList.remove('active');
        });

        // Modal Product
        function showModal(id, name, price, image, stok) {
            document.getElementById('modalImage').style.backgroundImage = `url(${image || 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80'})`;
            document.getElementById('modalTitle').textContent = name;
            document.getElementById('modalPrice').textContent = `Rp ${parseInt(price).toLocaleString()}`;
            document.getElementById('modalDesc').textContent = `Stok tersedia: ${stok} pcs`;
            document.getElementById('modalId').value = id;
            modal.classList.add('active');
            overlay.classList.add('active');
        }

        closeModal.addEventListener('click', () => {
            modal.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Popup Lokasi
        openPopupBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                popupLokasi.style.display = 'flex';
            });
        });

        closePopup.addEventListener('click', () => {
            popupLokasi.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            if(e.target === popupLokasi) {
                popupLokasi.style.display = 'none';
            }
        });

        // Overlay
        overlay.addEventListener('click', () => {
            cartSidebar.classList.remove('open');
            modal.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Scroll functions
        function scrollToHero() {
            document.getElementById('home').scrollIntoView({behavior:'smooth'});
        }

        function scrollToProducts() {
            document.querySelector('.product-grid').scrollIntoView({behavior:'smooth'});
        }

        function scrollToTop() {
            window.scrollTo({top:0, behavior:'smooth'});
        }

        // Toast
        function showToast(msg) {
            toast.textContent = msg;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 2000);
        }

        // Search & Filter
        const searchInput = document.getElementById('searchInput');
        const priceFilter = document.getElementById('priceFilter');
        const priceValue = document.getElementById('priceValue');
        const minPriceBtn = document.getElementById('minPriceBtn');
        const plusPriceBtn = document.getElementById('plusPriceBtn');
        const sortSelect = document.getElementById('sortSelect');
        const categoryBtns = document.querySelectorAll('.category-btn');
        const products = document.querySelectorAll('.product-card');

        function updatePriceDisplay(value) {
            priceValue.textContent = `Rp ${Math.round(value/1000)}k`;
        }

        function searchAndScroll() {
            filterProducts();
            scrollToProducts();
        }

        minPriceBtn.addEventListener('click', () => {
            let val = parseInt(priceFilter.value) - 50000;
            if(val < 50000) val = 50000;
            priceFilter.value = val;
            updatePriceDisplay(val);
            filterProducts();
        });

        plusPriceBtn.addEventListener('click', () => {
            let val = parseInt(priceFilter.value) + 50000;
            if(val > 1000000) val = 1000000;
            priceFilter.value = val;
            updatePriceDisplay(val);
            filterProducts();
        });

        priceFilter.addEventListener('input', (e) => {
            updatePriceDisplay(e.target.value);
            filterProducts();
        });

        searchInput.addEventListener('keypress', (e) => {
            if(e.key === 'Enter') searchAndScroll();
        });

        function filterProducts() {
            const searchText = searchInput.value.toLowerCase();
            const maxPrice = parseInt(priceFilter.value);
            const activeCategory = document.querySelector('.category-btn.active').dataset.category;

            products.forEach(p => {
                const title = p.querySelector('.product-title').textContent.toLowerCase();
                const price = parseInt(p.dataset.price);
                const category = p.dataset.category;
                
                const matchSearch = title.includes(searchText);
                const matchPrice = price <= maxPrice;
                const matchCategory = activeCategory === 'all' || category === activeCategory;
                
                p.style.display = matchSearch && matchPrice && matchCategory ? 'block' : 'none';
            });
        }

        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                categoryBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                filterProducts();
            });
        });

        sortSelect.addEventListener('change', (e) => {
            const productsArray = Array.from(products).filter(p => p.style.display !== 'none');
            const sorted = productsArray.sort((a, b) => {
                const priceA = parseInt(a.dataset.price);
                const priceB = parseInt(b.dataset.price);
                return e.target.value === 'price-asc' ? priceA - priceB : priceB - priceA;
            });
            
            const grid = document.getElementById('productGrid');
            sorted.forEach(p => grid.appendChild(p));
        });

        // Initial
        filterProducts();
        updatePriceDisplay(500000);

        // Success message
        <?php if(isset($_GET['success'])): ?>
        showToast('✅ <?= $_GET['success'] ?>');
        <?php endif; ?>
    </script>
</body>
</html>