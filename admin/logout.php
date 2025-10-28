<?php
session_start();

// Hapus semua variabel session
$_SESSION = array();

// Hapus cookie session kalau ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session sepenuhnya
session_destroy();

// Arahkan ke halaman utama (public)
header("Location: ../index.php");
exit;
?>
