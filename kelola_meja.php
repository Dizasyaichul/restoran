<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../koneksi.php';
session_start();
if ($_SESSION['login'] !== 'pelayan') die("Akses ditolak");

// Generate ID otomatis
function generateIDMeja($conn) {
    $result = mysqli_query($conn, "SELECT MAX(ID_Meja) AS max_id FROM meja");
    $data = mysqli_fetch_assoc($result);
    $last = $data['max_id'] ?? 'MJ000';
    $num = (int)substr($last, 2) + 1;
    return 'MJ' . str_pad($num, 3, '0', STR_PAD_LEFT);
}

// Simpan meja (tambah atau edit)
if (isset($_POST['simpan'])) {
    $id = $_POST['id_meja'];
    $kapasitas = $_POST['kapasitas'] ?? 0;
    $status = $_POST['status'] ?? 'Kosong';

    if ($_POST['mode'] === 'tambah') {
        mysqli_query($conn, "INSERT INTO meja (ID_Meja, Kapasitas, Status) VALUES('$id', '$kapasitas', '$status')");
        $_SESSION['pesan'] = "✅ Meja berhasil ditambahkan.";
    } else {
        mysqli_query($conn, "UPDATE meja SET Kapasitas='$kapasitas', Status='$status' WHERE ID_Meja='$id'");
        $_SESSION['pesan'] = "✅ Meja berhasil diperbarui.";
    }

    header("Location: kelola_meja.php");
    exit;
}

// Soft delete (ubah status jadi Nonaktif)
if (isset($_GET['hapus']) && !empty($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "UPDATE meja SET Status='Nonaktif' WHERE ID_Meja='$id'");
    $_SESSION['pesan'] = "ℹ️ Meja dinonaktifkan (soft delete).";
    header("Location: kelola_meja.php");
    exit;
}

// Ambil data meja (hanya yang aktif)
$result = mysqli_query($conn, "SELECT * FROM meja WHERE Status != 'Nonaktif'");

// Data edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM meja WHERE ID_Meja='$id_edit'"));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Meja</title>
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
    <a href="kelola_meja.php">Kelola Meja</a>
    <a href="catat_pesanan.php">Catat Pesanan</a>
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

    <h2>Kelola Meja</h2>
    <a href="?mode=tambah" class="btn btn-success mb-3">+ Tambah Meja</a>

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-primary">
            <tr>
                <th>ID Meja</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['ID_Meja'] ?></td>
                <td><?= $row['Kapasitas'] ?></td>
                <td><?= $row['Status'] ?></td>
                <td>
                    <a href="?edit=<?= $row['ID_Meja'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <a href="?hapus=<?= $row['ID_Meja'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus meja ini?')">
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
        <h5 class="modal-title"><?= isset($edit_data) ? 'Edit' : 'Tambah' ?> Meja</h5>
        <a href="kelola_meja.php" class="btn-close"></a>
      </div>
      <div class="modal-body">
        <input type="hidden" name="mode" value="<?= isset($edit_data) ? 'edit' : 'tambah' ?>">
        <label>ID Meja:</label>
        <input type="text" name="id_meja" class="form-control" value="<?= $edit_data['ID_Meja'] ?? generateIDMeja($conn) ?>" readonly>
        <label class="mt-2">Kapasitas:</label>
        <input type="number" name="kapasitas" class="form-control" value="<?= $edit_data['Kapasitas'] ?? '' ?>" required>
        <label class="mt-2">Status:</label>
        <select name="status" class="form-control">
            <option value="Kosong" <?= (isset($edit_data) && $edit_data['Status'] == 'Kosong') ? 'selected' : '' ?>>Kosong</option>
            <option value="Terisi" <?= (isset($edit_data) && $edit_data['Status'] == 'Terisi') ? 'selected' : '' ?>>Terisi</option>
        </select>
      </div>
      <div class="modal-footer">
        <a href="kelola_meja.php" class="btn btn-secondary">Batal</a>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

</body>
</html>
