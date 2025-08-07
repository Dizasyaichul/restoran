<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../koneksi.php';
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== 'kasir') {
    die("Akses ditolak");
}

// Proses simpan pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pembayaran = $_POST['id_pembayaran'] ?? 'PB' . date('His');
    $id_pesanan = $_POST['id_pesanan'] ?? '';
    $metode = $_POST['metode'] ?? '';
    $total = $_POST['total'] ?? 0;
    $waktu = date("H:i:s");
    $mode = $_POST['mode'] ?? 'tambah';

    if ($mode === 'tambah') {
        $insert = mysqli_query($conn, "INSERT INTO pembayaran (ID_Pembayaran, ID_Pesanan, Total, Waktu_Bayar, Metode_Pembayaran, Status) 
                                       VALUES ('$id_pembayaran', '$id_pesanan', '$total', '$waktu', '$metode', 'Aktif')");
    } else {
        $insert = mysqli_query($conn, "UPDATE pembayaran SET ID_Pesanan='$id_pesanan', Total='$total', Waktu_Bayar='$waktu', Metode_Pembayaran='$metode' 
                                       WHERE ID_Pembayaran='$id_pembayaran'");
    }

    // ✅ Redirect agar tidak kirim ulang POST saat refresh/back
    header("Location: riwayat_pesanan.php");
    exit;
}


// Proses hapus (soft-delete)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "UPDATE pembayaran SET Status='Tidak Aktif' WHERE ID_Pembayaran='$id'");
    header("Location: riwayat_pesanan.php");
    exit;
}

// Data riwayat
$riwayat = mysqli_query($conn, "
    SELECT b.ID_Pembayaran, b.ID_Pesanan, m.Nama_Menu, b.Total, b.Waktu_Bayar, b.Metode_Pembayaran
    FROM pembayaran b
    JOIN pesanan p ON b.ID_Pesanan = p.ID_Pesanan
    JOIN menu m ON p.ID_Menu = m.ID_Menu
    WHERE b.Status = 'Aktif'
    ORDER BY b.Waktu_Bayar DESC
");
$pesanan_list = mysqli_query($conn, "SELECT ID_Pesanan FROM pesanan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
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
            font-size: 22px;
            font-weight: bold;
            color: #fff;
        }
        .sidebar a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
        }
        .sidebar a:hover { background-color: #34495e; }
        .logout-link {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            background-color: #e74c3c;
        }
        .logout-link a { color: white; text-decoration: none; }
        .main-content {
            margin-left: 220px;
            padding: 40px;
            width: calc(100% - 220px);
        }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>Sekoteng ID</h2>
        <a href="menu.php">Kelola Menu</a>
    <a href="riwayat_pesanan.php">Riwayat Pembayaran</a>
    <div class="logout-link">
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="main-content">
    <h2>Riwayat Pembayaran</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalPembayaran">
        + Tambah Pembayaran
    </button>

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Pesanan</th>
                <th>Menu</th>
                <th>Total</th>
                <th>Jam</th>
                <th>Metode</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($riwayat)): ?>
            <tr>
                <td><?= $row['ID_Pembayaran'] ?></td>
                <td><?= $row['ID_Pesanan'] ?></td>
                <td><?= $row['Nama_Menu'] ?></td>
                <td>Rp<?= number_format($row['Total'], 0, ',', '.') ?></td>
                <td><?= $row['Waktu_Bayar'] ?></td>
                <td><?= $row['Metode_Pembayaran'] ?></td>
                <td>
                    <a href="?hapus=<?= $row['ID_Pembayaran'] ?>" 
                       onclick="return confirm('Apakah Anda yakin ingin menghapus pembayaran ini?')" 
                       class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Pembayaran -->
<div class="modal fade" id="modalPembayaran" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Tambah Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <!-- Field Form -->
        <label>ID Pesanan:</label>
        <select name="id_pesanan" class="form-control" required>
          <option value="">Pilih Pesanan</option>
          <?php
          while ($row = mysqli_fetch_assoc($pesanan_list)) {
              echo "<option value='{$row['ID_Pesanan']}'>{$row['ID_Pesanan']}</option>";
          }
          ?>
        </select>

        <label class="mt-2">Total:</label>
        <input type="number" name="total" class="form-control" required>

        <label class="mt-2">Metode Pembayaran:</label>
        <select name="metode" class="form-control" required>
            <option value="Cash">Cash</option>
            <option value="QRIS">QRIS</option>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>