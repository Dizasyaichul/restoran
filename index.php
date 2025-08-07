<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sekoteng ID</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            height: 100vh;
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            background-color: #2c3e50;
            color: white;
            padding-top: 40px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
            transition: background 0.2s;
        }

        .sidebar a:hover {
            background-color: #34495e;
        }

        .main-content {
            margin-left: 220px;
            padding: 40px;
            flex: 1;
        }

        .logout-link {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            background-color: #e74c3c;
        }

        .logout-link a {
            color: white;
            text-decoration: none;
        }

        .logout-link a:hover {
            text-decoration: underline;
        }

        .welcome {
            margin-bottom: 30px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Sekoteng ID</h2>
    
    <?php if ($_SESSION['login'] === 'pelayan'): ?>
        <a href="pages/kelola_meja.php">Kelola Meja</a>
        <a href="pages/catat_pesanan.php">Catat Pesanan</a>
    <?php endif; ?>

    <?php if ($_SESSION['login'] === 'koki'): ?>
        <a href="pages/antrian_pesanan.php">Antrian Pesanan</a>
    <?php endif; ?>

    <?php if ($_SESSION['login'] === 'kasir'): ?>
        <a href="pages/riwayat_pesanan.php">Riwayat Pesanan</a>
    <?php endif; ?>

    <div class="logout-link">
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="welcome">
        <h2>Selamat Datang di Restoran Sekoteng ID</h2>
        <p>Login sebagai: <strong><?= $_SESSION['login'] ?></strong> (<?= $_SESSION['username'] ?>)</p>
    </div>

    <p>Pilih menu di sidebar untuk memulai.</p>
</div>

</body>
</html>
