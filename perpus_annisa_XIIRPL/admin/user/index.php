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
    <title>Data User - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f2f5; display: flex; min-height: 100vh; }

        /* Sidebar Seragam */
        .sidebar { width: 250px; background-color: #4e73df; color: white; padding: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { color: white; text-decoration: none; padding: 12px; display: block; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover { background: rgba(255,255,255,0.2); }
        .sidebar a.active { background: rgba(0,0,0,0.2); }

        /* Content Area */
        .content { margin-left: 250px; flex: 1; padding: 30px; }
        
        /* Table Style */
        .table-container { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        table th { background-color: #f8f9fc; color: #4e73df; text-transform: uppercase; font-size: 13px; }

        /* Badge Role */
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-admin { background-color: #e74a3b; color: white; }
        .badge-user { background-color: #1cc88a; color: white; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>📚 Library</h2>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../buku/index.php">Data Buku</a>
        <a href="index.php" class="active">Data User</a>
        <a href="../peminjaman/index.php">Peminjaman</a>
        <hr style="margin: 15px 0; opacity: 0.2;">
        <a href="../../perpustakaan/logout.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="content">
        <h2>Manajemen Data User</h2>
        <p style="margin-bottom: 20px; color: #666;">Daftar akun yang terdaftar di sistem perpustakaan.</p>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Role / Tingkatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM users ORDER BY role ASC");
                    while($row = mysqli_fetch_assoc($query)){
                        // Tentukan warna badge berdasarkan role
                        $role_class = ($row['role'] == 'admin') ? 'badge-admin' : 'badge-user';
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo $row['username']; ?></strong></td>
                        <td>
                            <span class="badge <?php echo $role_class; ?>">
                                <?php echo $row['role']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['username'] != $_SESSION['username']): ?>
                                <a href="hapus.php?id=<?php echo $row['id']; ?>" 
                                   style="color: #e74a3b; text-decoration: none; font-size: 14px;" 
                                   onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                            <?php else: ?>
                                <span style="color: #ccc; font-size: 14px;">(Akun Anda)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>