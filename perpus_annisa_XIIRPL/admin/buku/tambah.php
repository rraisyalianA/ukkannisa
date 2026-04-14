<?php
session_start();
include "../../koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../perpustakaan/login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $stok = $_POST['stok'];

    // Proses Upload Foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    
    // Beri nama unik agar file tidak tertimpa jika namanya sama
    $nama_foto_baru = date('dmYHis') . $foto;
    $path = "../../assets/img/" . $nama_foto_baru;

    if (move_uploaded_file($tmp, $path)) {
        // Query disesuaikan: Tanpa kolom 'tahun' karena di DB kamu tidak ada
        $query = "INSERT INTO books (judul, penulis, stok, foto) VALUES ('$judul', '$penulis', '$stok', '$nama_foto_baru')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Buku berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Gagal mengunggah gambar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        body { display: flex; font-family: sans-serif; margin: 0; background: #f4f4f4; }
        .sidebar { width: 250px; background: #4e73df; color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; margin-bottom: 5px; }
        .content { margin-left: 270px; padding: 40px; flex: 1; }
        
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; }
        .form-box h2 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-save { background: #1cc88a; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>📚 Admin</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="index.php">Buku</a>
    <a href="../user/index.php">User</a>
    <a href="../peminjaman/index.php">Peminjaman</a>
    <a href="../../perpustakaan/logout.php">Logout</a>
</div>

<div class="content">
    <div class="form-box">
        <h2>Tambah Buku Baru</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" required>
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" required>
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" required>
            </div>
            <div class="form-group">
                <label>Cover Buku (Gambar)</label>
                <input type="file" name="foto" required>
            </div>
            <button type="submit" name="simpan" class="btn-save">Simpan Buku</button>
            <a href="index.php" class="btn-back">Kembali ke Daftar</a>
        </form>
    </div>
</div>

</body>
</html>