<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    exit("Akses ditolak.");
}

$id_user = $_SESSION['id_user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = intval($_POST['id']);
    $nama_makanan = mysqli_real_escape_string($conn, $_POST['nama_makanan']);
    $bahan_bahan = mysqli_real_escape_string($conn, $_POST['bahan_bahan']);
    $langkah_langkah = mysqli_real_escape_string($conn, $_POST['langkah_langkah']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    $check_query = "SELECT foto FROM posts WHERE id_post = $id_post AND id_user = $id_user";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) === 0) {
        exit("Resep tidak ditemukan atau Anda tidak memiliki akses.");
    }
    
    $row_lama = mysqli_fetch_assoc($check_result);
    $nama_file_foto = $row_lama['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $nama_file_asli = $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensi_file = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

        if (in_array($ekstensi_file, $ekstensi_valid)) {
            if ($nama_file_foto !== "default_makanan.webp" && file_exists('makanan/' . $nama_file_foto)) {
                unlink('makanan/' . $nama_file_foto);
            }

            $nama_file_foto = rand(100000, 999999) . "_" . time() . "." . $ekstensi_file;
            move_uploaded_file($tmp_name, 'makanan/' . $nama_file_foto);
        }
    }

    $sql = "UPDATE posts SET 
            nama_makanan = '$nama_makanan', 
            bahan_bahan = '$bahan_bahan', 
            langkah_langkah = '$langkah_langkah', 
            kategori = '$kategori', 
            foto = '$nama_file_foto' 
            WHERE id_post = $id_post AND id_user = $id_user";

    if (mysqli_query($conn, $sql)) {
        echo "Sukses";
    } else {
        echo "Gagal memperbarui database: " . mysqli_error($conn);
    }
}
?>