<?php
session_start();

// hapus variabel sessionnya
$_SESSION = array();

// Unset semua data session
session_unset();

// Hancurkan session
session_destroy();

// Back to login
header("location: ../pages/login/index.php");
exit();
