<?php
include '../koneksi.php';
session_start();
if ($_SESSION['login'] !== 'pelayan') die("Akses ditolak");

// Tampilkan error (agar tidak blank saat error)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$pesan_sukses = '';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Buat ID unik, pastikan panjang kolom ID_Pesanan di DB cukup (VARCHAR(20))
    $id_pesanan = uniqid("PSN");
    $id_menu    = mysqli_real_escape_string($conn, $_POST['id_menu']);
    $id_meja    = mysqli_real_escape_string($conn, $_POST['id_meja']);
    $waktu      = date("H:i:s");
    $status     = "Menunggu";

    // Cek apakah menu tersedia
    $cek_menu = mysqli_query($conn, "SELECT Ketersediaan FROM menu WHERE ID_Menu='$id_menu'");
    $menu_data = mysqli_fetch_assoc($cek_menu);

    if (!$menu_data || $menu_data['Ketersediaan'] <= 0) {
        $pesan_error = "❌ Menu tidak tersedia atau stok habis.";
    } else {
        // Insert pesanan ke database
        $insert = mysqli_query($conn, "
            INSERT INTO pesanan (ID_Pesanan, Waktu_Pesan, ID_Menu, ID_Meja, Status_Pesanan)
            VALUES ('$id_pesanan', '$waktu', '$id_menu', '$id_meja', '$status')
        ");

        if ($insert) {
            // Kurangi ketersediaan menu
            mysqli_query($conn, "
                UPDATE menu SET Ketersediaan = Ketersediaan - 1
                WHERE ID_Menu = '$id_menu'
            ");
            $pesan_sukses = "✅ Pesanan berhasil dicatat.";
        } else {
            $pesan_error = "❌ Gagal mencatat pesanan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catat Pesanan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            min-height: 100vh;
            background: #f4f6f9;
        }
        .sidebar {
            width: 220px;
            background-color: #2c3e50;
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            padding: 20px 0;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 20px;
            font-weight: bold;
        }
        .sidebar a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
            transition: background 0.2s;
        }
        .sidebar a:hover { background-color: #34495e; }
        .logout-link {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            background-color: #e74c3c;
        }
        .logout-link a { color: white; text-decoration: none; }
        .logout-link a:hover { text-decoration: underline; }
        .main-content {
            margin-left: 220px;
            padding: 40px;
            flex: 1;
        }
        h2 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            color: #333;
        }
        select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 25px;
            padding: 12px 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            margin-bottom: 20px;
            font-weight: bold;
        }
        .message.success { color: green; }
        .message.error { color: red; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Sekoteng ID</h2>
    <?php if ($_SESSION['login'] === 'pelayan'): ?>
        <a href="../pages/kelola_meja.php">Kelola Meja</a>
        <a href="../pages/catat_pesanan.php">Catat Pesanan</a>
    <?php endif; ?>
    <div class="logout-link">
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="main-content">
    <h2>Catat Pesanan</h2>

    <?php if ($pesan_sukses): ?>
        <div class="message success"><?= $pesan_sukses ?></div>
    <?php elseif ($pesan_error): ?>
        <div class="message error"><?= $pesan_error ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="id_meja">ID Meja:</label>
        <select name="id_meja" id="id_meja" required>
            <option value="">Pilih Meja</option>
            <?php
            $meja = mysqli_query($conn, "SELECT * FROM meja");
            while ($row = mysqli_fetch_assoc($meja)) {
                echo "<option value='{$row['ID_Meja']}'>{$row['ID_Meja']} (Kapasitas: {$row['Kapasitas']})</option>";
            }
            ?>
        </select>

        <label for="id_menu">Menu:</label>
        <select name="id_menu" id="id_menu" required>
            <option value="">Pilih Menu</option>
            <?php
            $menu = mysqli_query($conn, "SELECT * FROM menu WHERE Ketersediaan > 0");
            while ($row = mysqli_fetch_assoc($menu)) {
                $harga = number_format($row['Harga'], 0, ',', '.');
                echo "<option value='{$row['ID_Menu']}'>{$row['Nama_Menu']} (Stok: {$row['Ketersediaan']}) - Rp$harga</option>";
            }
            ?>
        </select>

        <button type="submit">Tambah Pesanan</button>
    </form>
</div>

</body>
</html>
