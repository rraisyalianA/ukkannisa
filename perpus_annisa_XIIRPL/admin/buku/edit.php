<?php
session_start();
include "../../koneksi.php";

// 1. Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../perpustakaan/login.php");
    exit;
}

// 2. Ambil data buku berdasarkan ID
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM books WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $stok = $_POST['stok'];

    // 3. Cek apakah user mengupload foto baru
    if ($_FILES['foto']['name'] != "") {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $nama_foto_baru = date('dmYHis') . $foto;
        $path = "../../assets/img/" . $nama_foto_baru;

        if (move_uploaded_file($tmp, $path)) {
            // Update dengan foto baru (tanpa kolom tahun sesuai DB kamu)
            $query = "UPDATE books SET judul='$judul', penulis='$penulis', stok='$stok', foto='$nama_foto_baru' WHERE id='$id'";
        }
    } else {
        // Update tanpa mengganti foto
        $query = "UPDATE books SET judul='$judul', penulis='$penulis', stok='$stok' WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data buku berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        body { display: flex; font-family: sans-serif; margin: 0; background: #f4f4f4; }
        .sidebar { width: 250px; background: #4e73df; color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; margin-bottom: 5px; }
        .content { margin-left: 270px; padding: 40px; flex: 1; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-update { background: #4e73df; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        .current-img { width: 100px; margin-bottom: 10px; border-radius: 5px; display: block; }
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
        <h2>Edit Data Buku</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="<?php echo $d['judul']; ?>" required>
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" value="<?php echo $d['penulis']; ?>" required>
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" value="<?php echo $d['stok']; ?>" required>
            </div>
            <div class="form-group">
                <label>Cover Saat Ini</label>
                <img src="../../assets/img/<?php echo $d['foto']; ?>" class="current-img">
                <label>Ganti Cover (Kosongkan jika tidak ingin ganti)</label>
                <input type="file" name="foto">
            </div>
            <button type="submit" name="update" class="btn-update">Update Buku</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; text-decoration:none; color:#888;">Batal</a>
        </form>
    </div>
</div>

</body>
</html>