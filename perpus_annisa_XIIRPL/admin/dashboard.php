<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../perpustakaan/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f2f5; display: flex; min-height: 100vh; }

        /* Sidebar Seragam */
        .sidebar { width: 250px; background-color: #4e73df; color: white; padding: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { color: white; text-decoration: none; padding: 12px; display: block; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); }

        /* Content Area */
        .content { margin-left: 250px; flex: 1; padding: 30px; }
        
        /* Stats Cards */
        .dashboard-cards { display: flex; gap: 20px; flex-wrap: wrap; }
        .card { 
            background: white; padding: 20px; border-radius: 12px; width: 250px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 5px solid #4e73df;
            display: flex; justify-content: space-between; align-items: center;
        }
        .card h3 { font-size: 14px; color: #888; text-transform: uppercase; }
        .card p { font-size: 24px; font-weight: bold; color: #333; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>📚 Library</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="buku/index.php">Data Buku</a>
        <a href="user/index.php">Data User</a>
        <a href="peminjaman/index.php">Peminjaman</a>
        <hr style="margin: 15px 0; opacity: 0.2;">
        <a href="../perpustakaan/logout.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="content">
        <h2>Dashboard Admin</h2>
        <p style="margin-bottom: 20px;">Selamat datang kembali, <strong><?php echo $_SESSION['username']; ?></strong></p>

        <div class="dashboard-cards">
            <div class="card">
                <div><h3>Total Buku</h3><p>45</p></div>
                <div style="font-size: 30px; opacity: 0.3;">📚</div>
            </div>
            <div class="card" style="border-left-color: #1cc88a;">
                <div><h3>Total User</h3><p>12</p></div>
                <div style="font-size: 30px; opacity: 0.3;">👥</div>
            </div>
            <div class="card" style="border-left-color: #f6c23e;">
                <div><h3>Peminjaman</h3><p>8</p></div>
                <div style="font-size: 30px; opacity: 0.3;">📌</div>
            </div>
        </div>
    </div>

</body>
</html>