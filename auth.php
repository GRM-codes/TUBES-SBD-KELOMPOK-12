<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function wajibLogin() {
    if (!isset($_SESSION["id_user"])) {
        header("Location: login.php");
        exit;
    }
}

function wajibRole($roles) {
    wajibLogin();

    if (!in_array($_SESSION["role"], $roles, true)) {
        http_response_code(403);
        exit("Akses ditolak. Anda tidak memiliki izin.");
    }
}
?>
