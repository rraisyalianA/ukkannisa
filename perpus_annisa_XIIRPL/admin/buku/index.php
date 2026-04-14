<?php
session_start();
include "../../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../perpustakaan/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Buku</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f2f5; display: flex; min-height: 100vh; }

        /* Sidebar Seragam */
        .sidebar { width: 250px; background-color: #4e73df; color: white; padding: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { color: white; text-decoration: none; padding: 12px; display: block; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover { background: rgba(255,255,255,0.2); }
        .sidebar a.active { background: rgba(0,0,0,0.2); }

        .content { margin-left: 250px; flex: 1; padding: 30px; }
        .table-container { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        table th { background-color: #f8f9fc; color: #4e73df; }

        .btn-add { background: #1cc88a; color: white; padding: 10px 15px; text-decoration: none; border-radius: 6px; display: inline-block; margin-bottom: 20px; }
        .img-preview { width: 50px; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>📚 Library</h2>
        <a href="../dashboard.php">Dashboard</a>
        <a href="index.php" class="active">Data Buku</a>
        <a href="../user/index.php">Data User</a>
        <a href="../peminjaman/index.php">Peminjaman</a>
        <hr style="margin: 15px 0; opacity: 0.2;">
        <a href="../../perpustakaan/logout.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="content">
        <h2>Data-data Buku</h2>
        <a href="tambah.php" class="btn-add">+ Tambah Buku Baru</a>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM books");
                    while($row = mysqli_fetch_assoc($query)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><img src="../../assets/img/<?php echo $row['foto']; ?>" class="img-preview"></td>
                        <td><strong><?php echo $row['judul']; ?></strong></td>
                        <td><?php echo $row['penulis']; ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" style="color: #f6c23e;">Edit</a> | 
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" style="color: #e74a3b;" onclick="return confirm('Yakin?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>