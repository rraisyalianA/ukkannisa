<?php
session_start();
include "../../koneksi.php";

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../perpustakaan/login.php");
    exit;
}

$id = $_GET['id'];

// Ambil nama file foto dulu supaya bisa dihapus dari folder assets
$data = mysqli_query($conn, "SELECT foto FROM books WHERE id='$id'");
$d = mysqli_fetch_array($data);
$foto = $d['foto'];

// Hapus file gambar dari folder
if (file_exists("../../assets/img/" . $foto)) {
    unlink("../../assets/img/" . $foto);
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM books WHERE id='$id'");

header("Location: index.php");
?>