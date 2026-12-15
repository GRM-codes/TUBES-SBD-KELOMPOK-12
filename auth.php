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

    $role = $_SESSION["role"] ?? "";

    if (!in_array($role, $roles, true)) {
        http_response_code(403);
        exit("Akses ditolak. Anda tidak memiliki izin.");
    }
}
?>
