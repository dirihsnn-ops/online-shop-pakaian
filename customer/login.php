<?php
session_start();
require_once '../config.php';

if(isset($_SESSION['customer'])) {
    header('Location: dashboard.php');
    exit;
}

if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM customer WHERE email='$email' AND password='$password' AND status='aktif'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $customer = mysqli_fetch_assoc($result);
        $_SESSION['customer'] = $customer;
        unset($_SESSION['user']);
        
        echo "<script>
            alert('✅ Selamat datang, " . addslashes($customer['nama_customer']) . "!');
            window.location.href='dashboard.php';
        </script>";
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan - MODERNTHREADS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:system-ui,-apple-system,'Segoe UI',sans-serif;}
        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
            position:relative;
            background:#0c0c0c;
        }
        
        /* BACKGROUND FOTO BLUR */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?auto=format&fit=crop&w=600&q=60') center/cover no-repeat;
            filter: blur(8px) brightness(0.5);
            transform: scale(1.1);
            z-index: -1;
        }
        
        .login-container{max-width:450px;width:100%;}
        .login-card{
            background:rgba(26,26,26,0.9);
            border:1px solid #333;
            border-radius:30px;
            padding:40px;
            box-shadow:0 10px 30px rgba(0,0,0,0.5);
        }
        .logo{text-align:center;margin-bottom:30px;}
        .logo i{
            font-size:60px;
            background:linear-gradient(135deg,#c084fc,#f87171);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            margin-bottom:15px;
        }
        .logo h1{
            background:linear-gradient(135deg,#c084fc,#f87171);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            font-size:28px;
            font-weight:800;
        }
        .logo p{color:#ccc; margin-top:5px;}
        .form-group{margin-bottom:20px;}
        .form-group label{
            display:block;
            color:#ccc;
            margin-bottom:8px;
        }
        .input-group{
            display:flex;
            align-items:center;
            background:#0c0c0c;
            border:1px solid #333;
            border-radius:15px;
            padding:5px 15px;
            transition:0.2s;
        }
        .input-group:focus-within{
            border-color:#c084fc;
        }
        .input-group i{
            color:#c084fc;
            font-size:18px;
            margin-right:10px;
        }
        .input-group input{
            width:100%;
            padding:15px 0;
            background:transparent;
            border:none;
            color:#fff;
            font-size:16px;
            outline:none;
        }
        .input-group input::placeholder{
            color:#666;
        }
        .btn-login{
            width:100%;
            background:linear-gradient(135deg,#c084fc,#f87171);
            color:white;
            border:none;
            padding:16px;
            border-radius:15px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:0.2s;
            margin-top:10px;
        }
        .btn-login:hover{
            transform:translateY(-2px);
            box-shadow:0 5px 15px rgba(192,132,252,0.3);
        }
        .error-alert{
            background:rgba(248,113,113,0.1);
            border:1px solid #f87171;
            color:#f87171;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
        }
        .register-link{
            text-align:center;
            margin-top:25px;
            color:#888;
        }
        .register-link a{
            color:#c084fc;
            text-decoration:none;
            font-weight:600;
            transition:0.2s;
        }
        .register-link a:hover{
            color:#f87171;
        }
        .demo-account{
            background:#0c0c0c;
            border:1px solid #333;
            border-radius:15px;
            padding:15px;
            margin-top:25px;
        }
        .demo-account p{
            color:#c084fc;
            font-size:13px;
        }
        .demo-account p span{
            color:#fff;
        }
        .admin-link{
            text-align:center;
            margin-top:20px;
        }
        .admin-link a{
            color:#888;
            text-decoration:none;
            font-size:14px;
            transition:0.2s;
        }
        .admin-link a:hover{
            color:#c084fc;
        }
        .admin-link i{
            margin-right:5px;
            color:#f87171;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <i class="fas fa-tshirt"></i>
                <h1>MODERNTHREADS</h1>
                <p>Login Pelanggan</p>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="error-alert">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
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
                <button type="submit" name="login" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> LOGIN
                </button>
            </form>
            
            <div class="register-link">
                Belum punya akun? <a href="register.php">Daftar disini</a>
            </div>
            
            <!-- TOMBOL ADMIN -->
            <div class="admin-link">
                <a href="../login.php"><i class="fas fa-store"></i> Login sebagai Admin</a>
            </div>
        </div>
    </div>
</body>
</html>