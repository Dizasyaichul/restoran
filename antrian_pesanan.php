<?php
include '../koneksi.php';
session_start();
if ($_SESSION['login'] !== 'koki') die("Akses ditolak");

// Fungsi buat ID pesanan otomatis
function generateIDPesanan($conn) {
    $result = mysqli_query($conn, "SELECT MAX(ID_Pesanan) AS max_id FROM pesanan");
    $data = mysqli_fetch_assoc($result);
    $last = $data['max_id'] ?? 'PSN000';
    $num = (int)substr($last, 3) + 1;
    return 'PSN' . str_pad($num, 3, '0', STR_PAD_LEFT);
}

// Tambah/Edit pesanan
if (isset($_POST['simpan'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_pesanan']);
    $menu = mysqli_real_escape_string($conn, $_POST['id_menu']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $meja = mysqli_real_escape_string($conn, $_POST['id_meja'] ?? '');
    $waktu = date('H:i:s');

    if ($_POST['mode'] === 'tambah') {
        $query = "INSERT INTO pesanan (ID_Pesanan, Waktu_Pesan, ID_Menu, ID_Meja, Status_Pesanan) 
                  VALUES ('$id', '$waktu', '$menu', '$meja', '$status')";
        mysqli_query($conn, $query);
        $_SESSION['pesan'] = "Pesanan berhasil ditambahkan.";
    } else {
        $query = "UPDATE pesanan 
                  SET ID_Menu='$menu', ID_Meja='$meja', Status_Pesanan='$status' 
                  WHERE ID_Pesanan='$id'";
        mysqli_query($conn, $query);
        $_SESSION['pesan'] = "Pesanan berhasil diperbarui.";
    }

    header("Location: antrian_pesanan.php");
    exit;
}

// Hapus pesanan
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM pesanan WHERE ID_Pesanan='$id'");
    $_SESSION['pesan'] = "Pesanan berhasil dihapus.";
    header("Location: antrian_pesanan.php");
    exit;
}

// Ambil data antrian pesanan
$antrian = mysqli_query($conn, "
    SELECT p.ID_Pesanan, m.Nama_Menu, p.Status_Pesanan 
    FROM pesanan p 
    JOIN menu m ON p.ID_Menu = m.ID_Menu 
    WHERE p.Status_Pesanan != 'Selesai'
");

// Ambil data menu & meja
$menu_list = mysqli_query($conn, "SELECT * FROM menu WHERE Ketersediaan > 0");
$meja_list = mysqli_query($conn, "SELECT * FROM meja");

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pesanan WHERE ID_Pesanan='$id'"));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Antrian Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
            font-size: 20px;
            font-weight: bold;
        }
        .sidebar a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
        }
        .sidebar a:hover {
            background-color: #34495e;
        }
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
            flex: 1;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Sekoteng ID</h2>
    <a href="antrian_pesanan.php">Antrian Pesanan</a>
    <div class="logout-link">
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="main-content">
    <?php if (!empty($_SESSION['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['pesan']; unset($_SESSION['pesan']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h2>Antrian Pesanan</h2>
    <a href="?mode=tambah" class="btn btn-success mb-3">+ Tambah Pesanan</a>

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Menu</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($antrian)): ?>
            <tr>
                <td><?= $row['ID_Pesanan'] ?></td>
                <td><?= $row['Nama_Menu'] ?></td>
                <td><?= $row['Status_Pesanan'] ?></td>
                <td>
                    <a href="?edit=<?= $row['ID_Pesanan'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <a href="?hapus=<?= $row['ID_Pesanan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php if (isset($_GET['mode']) && $_GET['mode'] === 'tambah' || isset($_GET['edit'])): ?>
<!-- Modal Tambah/Edit -->
<div class="modal fade show" style="display:block; background-color: rgba(0,0,0,0.5);" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><?= isset($edit_data) ? 'Edit' : 'Tambah' ?> Pesanan</h5>
        <a href="antrian_pesanan.php" class="btn-close"></a>
      </div>
      <div class="modal-body">
        <input type="hidden" name="mode" value="<?= isset($edit_data) ? 'edit' : 'tambah' ?>">
        <label>ID Pesanan:</label>
        <input type="text" name="id_pesanan" class="form-control" value="<?= $edit_data['ID_Pesanan'] ?? generateIDPesanan($conn) ?>" readonly>

        <label class="mt-2">Menu:</label>
        <select name="id_menu" class="form-control" required>
            <?php mysqli_data_seek($menu_list, 0); while ($m = mysqli_fetch_assoc($menu_list)): ?>
                <option value="<?= $m['ID_Menu'] ?>" <?= (isset($edit_data) && $edit_data['ID_Menu'] == $m['ID_Menu']) ? 'selected' : '' ?>>
                    <?= $m['Nama_Menu'] ?> (Stok: <?= $m['Ketersediaan'] ?>) - Rp<?= number_format($m['Harga'], 0, ',', '.') ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label class="mt-2">Meja:</label>
        <select name="id_meja" class="form-control" required>
            <?php mysqli_data_seek($meja_list, 0); while ($mj = mysqli_fetch_assoc($meja_list)): ?>
                <option value="<?= $mj['ID_Meja'] ?>" <?= (isset($edit_data) && $edit_data['ID_Meja'] == $mj['ID_Meja']) ? 'selected' : '' ?>>
                    <?= $mj['ID_Meja'] ?> (Kapasitas: <?= $mj['Kapasitas'] ?>) - <?= $mj['Status'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label class="mt-2">Status:</label>
        <select name="status" class="form-control">
            <option value="Menunggu" <?= (isset($edit_data) && $edit_data['Status_Pesanan'] == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
            <option value="Diproses" <?= (isset($edit_data) && $edit_data['Status_Pesanan'] == 'Diproses') ? 'selected' : '' ?>>Diproses</option>
        </select>
      </div>
      <div class="modal-footer">
        <a href="antrian_pesanan.php" class="btn btn-secondary">Batal</a>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

</body>
</html>
