<?php
include '../koneksi.php';
session_start();

if ($_SESSION['login'] !== 'kasir') {
    die("Akses ditolak. Halaman ini hanya bisa diakses oleh kasir.");
}

// Fungsi generate ID_Menu otomatis
function generateIDMenu($conn) {
    $result = mysqli_query($conn, "SELECT MAX(ID_Menu) AS max_id FROM menu");
    $data = mysqli_fetch_assoc($result);
    $last = $data['max_id'] ?? 'MN000';
    $num = (int)substr($last, 2) + 1;
    return 'MN' . str_pad($num, 3, '0', STR_PAD_LEFT);
}

// Proses simpan menu
if (isset($_POST['simpan'])) {
    $id_menu = $_POST['id_menu'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $mode = $_POST['mode'];

    if ($mode == 'tambah') {
        mysqli_query($conn, "INSERT INTO menu VALUES('$id_menu', '$nama', '$harga', '$stok')");
        $_SESSION['pesan'] = "Menu berhasil ditambahkan.";
    } else {
        mysqli_query($conn, "UPDATE menu SET Nama_Menu='$nama', Harga='$harga', Ketersediaan='$stok' WHERE ID_Menu='$id_menu'");
        $_SESSION['pesan'] = "Menu berhasil diperbarui.";
    }

    header("Location: menu.php");
    exit;
}

// Proses hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM menu WHERE ID_Menu='$id'");
    $_SESSION['pesan'] = "Menu berhasil dihapus.";
    header("Location: menu.php");
    exit;
}

// Ambil semua data menu
$menus = mysqli_query($conn, "SELECT * FROM menu");

// Data edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM menu WHERE ID_Menu='$id_edit'"));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Menu</title>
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
        .logout-link a {
            color: white;
            text-decoration: none;
        }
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
    <a href="menu.php">Kelola Menu</a>
    <a href="riwayat_pesanan.php">Riwayat Pembayaran</a>
    <div class="logout-link">
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="main-content">
    <h2>Kelola Menu</h2>

    <?php if (!empty($_SESSION['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['pesan']; unset($_SESSION['pesan']); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <a href="?mode=tambah" class="btn btn-success mb-3">+ Tambah Menu</a>
    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Menu</th>
                <th>Harga</th>
                <th>Ketersediaan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($menus)): ?>
                <tr>
                    <td><?= $row['ID_Menu'] ?></td>
                    <td><?= $row['Nama_Menu'] ?></td>
                    <td>Rp<?= number_format($row['Harga'], 0, ',', '.') ?></td>
                    <td><?= $row['Ketersediaan'] ?></td>
                    <td>
                        <a href="?edit=<?= $row['ID_Menu'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="?hapus=<?= $row['ID_Menu'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php if (isset($_GET['mode']) || isset($_GET['edit'])): ?>
<!-- Modal Tambah/Edit -->
<div class="modal fade show" style="display:block; background-color: rgba(0,0,0,0.5);" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= isset($edit_data) ? 'Edit Menu' : 'Tambah Menu' ?></h5>
                <a href="menu.php" class="btn-close"></a>
            </div>
            <div class="modal-body">
                <input type="hidden" name="mode" value="<?= isset($edit_data) ? 'edit' : 'tambah' ?>">
                <label>ID Menu:</label>
                <input type="text" name="id_menu" class="form-control" value="<?= $edit_data['ID_Menu'] ?? generateIDMenu($conn) ?>" readonly>
                <label class="mt-2">Nama Menu:</label>
                <input type="text" name="nama" class="form-control" required value="<?= $edit_data['Nama_Menu'] ?? '' ?>">
                <label class="mt-2">Harga:</label>
                <input type="number" name="harga" class="form-control" required value="<?= $edit_data['Harga'] ?? '' ?>">
                <label class="mt-2">Ketersediaan:</label>
                <input type="number" name="stok" class="form-control" required value="<?= $edit_data['Ketersediaan'] ?? '' ?>">
            </div>
            <div class="modal-footer">
                <a href="menu.php" class="btn btn-secondary">Batal</a>
                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
</body>
</html>
