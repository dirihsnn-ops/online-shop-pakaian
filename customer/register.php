<?php
session_start();
require_once '../config.php';

if(isset($_SESSION['customer'])) {
    header('Location: dashboard.php');
    exit;
}

if(isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    $cek = mysqli_query($conn, "SELECT * FROM customer WHERE email='$email'");
    if(mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $query = "INSERT INTO customer (nama_customer, email, password, telepon, alamat) VALUES ('$nama', '$email', '$password', '$telepon', '$alamat')";
        if(mysqli_query($conn, $query)) {
            echo "<script>alert('✅ Registrasi berhasil! Silahkan login.'); window.location.href='login.php';</script>";
        } else {
            $error = "Registrasi gagal: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
        body{
            background:linear-gradient(145deg,#0b0f1c,#1a1f33);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
        }
        .register-container{max-width:550px;width:100%;}
        .register-card{
            background:rgba(18,24,38,0.95);
            border:1px solid #00b894;
            border-radius:30px;
            padding:40px;
            box-shadow:0 20px 50px rgba(0,0,0,0.5);
        }
        .logo{text-align:center;margin-bottom:30px;}
        .logo i{
            font-size:60px;
            color:#00b894;
            margin-bottom:15px;
        }
        .logo h1{color:white;font-size:28px;}
        .logo span{color:#00b894;}
        .form-group{margin-bottom:20px;}
        .form-group label{
            display:block;
            color:#a0b8d9;
            margin-bottom:8px;
        }
        .input-group{
            display:flex;
            align-items:center;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(0,184,148,0.3);
            border-radius:15px;
            padding:5px 15px;
        }
        .input-group i{
            color:#00b894;
            font-size:18px;
            margin-right:10px;
        }
        .input-group input,
        .input-group textarea{
            width:100%;
            padding:15px 0;
            background:transparent;
            border:none;
            color:white;
            font-size:16px;
            outline:none;
        }
        .input-group textarea{min-height:80px;resize:vertical;}
        .btn-register{
            width:100%;
            background:linear-gradient(145deg,#00b894,#00cec9);
            color:white;
            border:none;
            padding:16px;
            border-radius:15px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s;
            margin-top:10px;
        }
        .btn-register:hover{
            transform:translateY(-3px);
            box-shadow:0 10px 25px rgba(0,184,148,0.4);
        }
        .error-alert{
            background:rgba(214,48,49,0.2);
            border:1px solid #d63031;
            color:#ff6b6b;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
        }
        .login-link{
            text-align:center;
            margin-top:25px;
            color:#a0b8d9;
        }
        .login-link a{
            color:#00b894;
            text-decoration:none;
            font-weight:600;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="logo">
                <i class="fas fa-user-plus"></i>
                <h1>DAFTAR<span>PELANGGAN</span></h1>
                <p style="color:#a0b8d9;">Buat akun baru untuk belanja</p>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="error-alert">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="Masukkan email" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <div class="input-group">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="telepon" placeholder="Contoh: 08123456789" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <div class="input-group">
                        <i class="fas fa-map-marker-alt"></i>
                        <textarea name="alamat" placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>
                </div>
                <button type="submit" name="register" class="btn-register">
                    <i class="fas fa-user-plus"></i> DAFTAR
                </button>
            </form>
            
            <div class="login-link">
                Sudah punya akun? <a href="login.php">Login disini</a>
            </div>
        </div>
    </div>
</body>
</html>