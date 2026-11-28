<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    exit("Akses ditolak.");
}

$id_user = $_SESSION['id_user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_makanan = mysqli_real_escape_string($conn, $_POST['nama_makanan']);
    $bahan_bahan = mysqli_real_escape_string($conn, $_POST['bahan_bahan']);
    $langkah_langkah = mysqli_real_escape_string($conn, $_POST['langkah_langkah']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    
    $nama_file_baru = "default.png"; 

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $nama_file_asli = $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensi_file = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

        if (in_array($ekstensi_file, $ekstensi_valid)) {
            $nama_file_baru = rand(100000, 999999) . "_" . time() . "." . $ekstensi_file;
            
            move_uploaded_file($tmp_name, 'makanan/' . $nama_file_baru);
        }
    }

    $sql = "INSERT INTO posts (id_user, nama_makanan, bahan_bahan, langkah_langkah, kategori, foto, created_at) 
            VALUES ($id_user, '$nama_makanan', '$bahan_bahan', '$langkah_langkah', '$kategori', '$nama_file_baru', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "Sukses";
    } else {
        echo "Gagal query: " . mysqli_error($conn);
    }
}
?>