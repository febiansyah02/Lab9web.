<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Modular</title>

    <!-- CSS Modern (Path Relatif / 100% Pasti Konek) -->
    <link rel="stylesheet" href="assets/css/style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

<div class="container">

<header>
    <h1>Aplikasi Modular PHP</h1>
</header>

<nav>
    <a href="index.php?page=dashboard">Dashboard</a>
    <a href="index.php?page=user/list">Data Barang</a>
    <a href="index.php?page=user/add">Tambah Barang</a>

    <?php if(isset($_SESSION['login'])): ?>
        <a href="index.php?page=auth/logout">Logout</a>
    <?php else: ?>
        <a href="index.php?page=auth/login">Login</a>
    <?php endif; ?>
</nav>

<main>
