<?php
session_start();
unset($_SESSION['user']); // HAPUS SESSION ADMIN AJA
session_destroy();
echo "<script>alert('✅ Admin logout!'); window.location.href='login.php';</script>";
?>