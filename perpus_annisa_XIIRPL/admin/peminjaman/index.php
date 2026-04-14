<?php
session_start();
include "../../koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../perpustakaan/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f2f5; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 250px; background-color: #4e73df; color: white; padding: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { color: white; text-decoration: none; padding: 12px; display: block; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); }

        /* Main Content */
        .content { margin-left: 250px; flex: 1; padding: 30px; }
        
        /* Table Style */
        .table-container { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        table th { background-color: #f8f9fc; color: #4e73df; }

        /* Status Badge */
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .badge-pending { background-color: #ffeeba; color: #856404; }
        .badge-success { background-color: #d4edda; color: #155724; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>📚 Admin</h2>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../buku/index.php">Data Buku</a>
        <a href="../user/index.php">Data User</a>
        <a href="index.php" class="active">Peminjaman</a>
        <hr style="margin: 15px 0; opacity: 0.2;">
        <a href="../../perpustakaan/logout.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="content">
        <h2>Laporan Peminjaman Buku</h2>
        <p style="margin-bottom: 20px; color: #666;">Daftar transaksi peminjaman oleh user.</p>

        <div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Tanggal Pinjam</th> <th>Judul Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            // Pastikan query mengambil semua kolom termasuk tgl_pinjam
            $query = mysqli_query($conn, "SELECT * FROM borrowed ORDER BY id DESC");
            
            while($row = mysqli_fetch_assoc($query)){
                $status_class = ($row['status'] == 'pending') ? 'badge-pending' : 'badge-success';
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><strong><?php echo $row['username']; ?></strong></td>
                
                <td><?php echo date('d-m-Y H:i', strtotime($row['tgl_pinjam'])); ?></td>
                
                <td><?php echo $row['books_judul']; ?></td>
                <td>
                    <span class="badge <?php echo $status_class; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <?php if($row['status'] == 'pending'): ?>
                        <a href="konfirmasi.php?id=<?php echo $row['id']; ?>" style="color: #4e73df; text-decoration: none; font-weight: bold;">Setujui</a>
                    <?php else: ?>
                        <span style="color: #ccc;">Selesai</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>