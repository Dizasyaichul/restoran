<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $roles = ['kasir', 'pelayan', 'koki'];
    foreach ($roles as $role) {
        $query = mysqli_query($conn, "SELECT * FROM $role WHERE Username='$username' AND Password='$password'");
        if (mysqli_num_rows($query) > 0) {
            $_SESSION['login'] = $role;
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit;
        }
    }
    $error = "Login gagal. Periksa kembali username dan password.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Restoran</title>
    <style>
        body {
            background: linear-gradient(to bottom, #f9f9f9, #e0e0e0);
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }
        .login-container {
            background-color: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 16px rgba(0,0,0,0.15);
            width: 320px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-top: 15px;
        }
        input[type="text"], input[type="password"] {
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
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login Restoran</h2>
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
        <button type="submit">Masuk</button>
        <div class="link-login">
            Belum Punya Akun? <a href="register.php">Register</a>
        </div>
    </form>
</div>

</body>
</html>
