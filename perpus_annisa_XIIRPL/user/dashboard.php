<?php
session_start();

// Cek apakah session role sudah ada dan apakah rolenya adalah user
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    // Arahkan ke folder perpustakaan/login.php
    header("Location: ../perpustakaan/login.php");
    exit;
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="container">

    <div class="sidebar">
        <h2>📚 Library</h2>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="buku.php">📖 Daftar Buku</a></li>
            <li><a href="peminjaman.php">📦 Peminjaman</a></li>
            <li><a href="../perpustakaan/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <h2>Selamat Datang 👋, <?php echo $_SESSION['username']; ?>!</h2>
        <p>Anda login sebagai User.</p>
    </div>

</div>