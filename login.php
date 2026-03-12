<?php
session_start();
require_once 'config.php';

if(isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $user;
        unset($_SESSION['customer']);
        
        echo "<script>
            alert('✅ Login Admin berhasil! Selamat datang, " . $user['nama_lengkap'] . "');
            window.location.href='index.php';
        </script>";
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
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
        .login-container{max-width:450px;width:100%;}
        .login-card{
            background:rgba(18,24,38,0.95);
            border:1px solid #5f1472;
            border-radius:30px;
            padding:40px;
            box-shadow:0 20px 50px rgba(0,0,0,0.5);
        }
        .logo{text-align:center;margin-bottom:30px;}
        .logo i{
            font-size:60px;
            color:#4a90e2;
            margin-bottom:15px;
        }
        .logo h1{
            color:white;
            font-size:28px;
        }
        .logo span{color:#4a90e2;}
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
            border:1px solid rgba(74,144,226,0.3);
            border-radius:15px;
            padding:5px 15px;
        }
        .input-group i{
            color:#4a90e2;
            font-size:18px;
            margin-right:10px;
        }
        .input-group input{
            width:100%;
            padding:15px 0;
            background:transparent;
            border:none;
            color:white;
            font-size:16px;
            outline:none;
        }
        .btn-login{
            width:100%;
            background:linear-gradient(145deg,#5f1472,#6c5ce7);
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
        .btn-login:hover{
            transform:translateY(-3px);
            box-shadow:0 10px 25px rgba(74,144,226,0.4);
        }
        .error-alert{
            background:rgba(214,48,49,0.2);
            border:1px solid #d63031;
            color:#ff6b6b;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
        }
        .demo-account{
            background:rgba(74,144,226,0.1);
            border:1px solid #5f1472;
            border-radius:15px;
            padding:15px;
            margin-top:25px;
        }
        .demo-account p{color:#4a90e2;font-size:13px;}
        .customer-link{
            text-align:center;
            margin-top:20px;
        }
        .customer-link a{
            color:white;
            text-decoration:none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <i class="fas fa-store"></i>
                <h1>ADMIN<span>PANEL</span></h1>
                <p style="color:#a0b8d9;">ModernTheards</p>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="error-alert">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" placeholder="Masukkan username" required>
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
                    <i class="fas fa-sign-in-alt"></i> LOGIN ADMIN
                </button>
            </form>
            
            <div class="customer-link">
                <a href="customer/login.php"><i class="fas fa-user"></i> Login Pelanggan</a>
            </div>
        </div>
    </div>
</body>
</html>