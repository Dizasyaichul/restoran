<?php
session_start();
include 'koneksi.php';

function generateIDPelayan($conn) {
    $res = mysqli_query($conn, "SELECT MAX(ID_Pelayan) AS max_id FROM pelayan");
    $data = mysqli_fetch_assoc($res);
    $last = $data['max_id'] ?? 'PL000';
    $num = (int)substr($last, 2) + 1;
    return 'PL' . str_pad($num, 3, '0', STR_PAD_LEFT);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    $nama = trim($_POST['nama'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Username dan Password wajib diisi.";
    } else {
        // Cek duplikat username di role yang dipilih
        $cek = mysqli_query($conn, "SELECT * FROM $role WHERE Username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan di $role.";
        } else {
            // Registrasi berdasarkan role
            if ($role == 'pelayan') {
                if (empty($nama)) {
                    $error = "Nama pelayan wajib diisi.";
                } else {
                    $id = generateIDPelayan($conn);
                    $query = mysqli_query($conn, "INSERT INTO pelayan (ID_Pelayan, Username, Nama, Password) VALUES ('$id', '$username', '$nama', '$password')");
                }
            } else {
                $query = mysqli_query($conn, "INSERT INTO $role (Username, Password) VALUES ('$username', '$password')");
            }

            if (isset($query) && $query) {
                $_SESSION['pesan'] = "Registrasi berhasil sebagai $role. Silakan login.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Terjadi kesalahan saat registrasi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Akun</title>
    <style>
        body {
            background: linear-gradient(to bottom, #f9f9f9, #e0e0e0);
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }
        .register-container {
            background-color: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 16px rgba(0,0,0,0.15);
            width: 360px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-top: 15px;
        }
        input, select {
            width: 100%;
            padding: 10px 14px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            width: 100%;
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1e7e34;
        }
        .error {
            color: red;
            margin-top: 15px;
            text-align: center;
        }
        .link-login {
            text-align: center;
            margin-top: 15px;
        }
    </style>
    <script>
        function toggleNamaField(role) {
            const namaGroup = document.getElementById("nama-group");
            namaGroup.style.display = (role === "pelayan") ? "block" : "none";
        }
    </script>
</head>
<body>

<div class="register-container">
    <h2>Register Akun</h2>
    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="post">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan Username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan Password" required>
        </div>
        <div class="form-group">
            <label>Daftar Sebagai</label>
            <select name="role" required onchange="toggleNamaField(this.value)">
                <option value="">-- Pilih Role --</option>
                <option value="kasir">Kasir</option>
                <option value="pelayan">Pelayan</option>
                <option value="koki">Koki</option>
            </select>
        </div>
        <div class="form-group" id="nama-group" style="display:none;">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan Nama Pelayan">
        </div>
        <button type="submit">Daftar</button>
        <div class="link-login">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </form>
</div>

</body>
</html>
