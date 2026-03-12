<?php
session_start();
unset($_SESSION['customer']);
unset($_SESSION['keranjang']);
session_destroy();
header('Location: login.php');
exit;
?>