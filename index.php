<?php
session_start();
require_once __DIR__ . "/config/database.php";

// ambil parameter routing
$page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
$page = explode("/", $page);

$folder = $page[0];
$file   = isset($page[1]) ? $page[1] : "index";

// jika dashboard → tampilkan view
if ($folder === "dashboard") {
    include __DIR__ . "/views/dashboard.php";
    exit;
}

// jika belum login → paksa ke login kecuali auth/*
if (!isset($_SESSION['login']) && $folder !== "auth") {
    header("Location: index.php?page=auth/login");
    exit;
}

// path module
$path = __DIR__ . "/modules/$folder/$file.php";

if (file_exists($path)) {
    include $path;
} else {
    include __DIR__ . "/views/header.php";
    echo "<h2>404 - Halaman tidak ditemukan</h2>";
    include __DIR__ . "/views/footer.php";
}
?>
