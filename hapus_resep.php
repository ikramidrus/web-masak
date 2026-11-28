<?php  
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    echo "unauthorized";
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "missing_id";
    exit();
}

$id_user = $_SESSION['id_user'];
$id_post = intval($_GET['id']);

// 1. Validasi: Pastikan post ini memang ada dan benar milik user yang sedang login
$sql = "SELECT id_user FROM posts WHERE id_post = $id_post";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row && $row['id_user'] == $id_user) {
    
    // 2. Bersihkan data relasi di tabel likes agar tidak terjadi error foreign key
    $sql_likes = "DELETE FROM likes WHERE id_post = $id_post";
    mysqli_query($conn, $sql_likes);

    // 3. Bersihkan data relasi di tabel simpan_resep (bookmark) agar database bersih
    $sql_simpan = "DELETE FROM simpan_resep WHERE id_post = $id_post";
    mysqli_query($conn, $sql_simpan);

    // 4. Hapus data utama dari tabel posts
    $sql_post = "DELETE FROM posts WHERE id_post = $id_post";
    $delete_success = mysqli_query($conn, $sql_post);

    if ($delete_success) {
        // KUNCI UTAMA: Berikan teks respon ini agar dibaca oleh fetch() JavaScript
        echo "success";
        exit();
    } else {
        echo "failed_delete";
    }
} else {
    echo "not_authorized";
}
?>