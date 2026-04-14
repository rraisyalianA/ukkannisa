<?php
include "../../koneksi.php";

if (isset($_POST['simpan'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    mysqli_query($conn, "
        INSERT INTO users (username, password, role)
        VALUES ('$username', '$password', '$role')
    ");

    header("Location: index.php");
    exit;
}
?>

<h2>Tambah User</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>

    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select><br>

    <button name="simpan">Simpan</button>
</form>