<?php
session_start();


$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$from = isset($_GET['from']) ? $_GET['from'] : ''; 

$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;


$apiUrl = "http://localhost/4904-tubes-monokotil/rest/list_makanan.php";
$queryString = "?kategori=" . urlencode($kategori) . "&search=" . urlencode($search) . "&id_user=" . intval($id_user);


$resepJson = @file_get_contents($apiUrl . $queryString);

if ($resepJson === FALSE) {
    exit();
}


$resepList = json_decode($resepJson, true);

if (!empty($resepList)) {
    foreach ($resepList as $resep) {
        $postId = $resep['id_post'];
        
        echo "<div id='post-container-$postId'>";
            
            echo "<div class='recipe-card' id='post-view-$postId'>";
                echo "<a href='detail_resep.php?id=$postId&from=$from'>";
                echo "<img src='makanan/{$resep['foto']}' class='recipe-img' alt='{$resep['nama_makanan']}'>";
                echo "</a>";
                
                echo "<div class='recipe-body'>";
                    echo "<span class='recipe-category'>{$resep['kategori']}</span>";
                    echo "<h3><a href='detail_resep.php?id=$postId&from=$from'>{$resep['nama_makanan']}</a></h3>";
                    echo "<p class='recipe-meta'>Oleh {$resep['author_name']} • {$resep['created_at']}</p>";
                    echo "<p>Suka: {$resep['like_count']}</p>";
                    
                    if ($resep['is_own_post'] === true) {
                        if ($from === 'index') {
                            echo "";
                        } else {
                            // Tampilkan tombol jika diakses dari halaman selain index yang membutuhkan ajax
                            echo "<button type='button' onclick='FormEdit($postId)'>Edit Resep</button> ";
                            echo "<button type='button' onclick='hapusResep($postId)'>Hapus Resep</button>";
                        }
                    } else {
                        // Tampilan interaksi resep milik orang lain
                        echo $resep['user_liked'] ? "<button onclick='unlikeResep($postId)'>Unlike</button> " : "<button onclick='likeResep($postId)'>Like</button> ";
                        echo $resep['user_saved'] ? "<button onclick='hapusSimpan($postId)'>Hapus Simpan</button>" : "<button onclick='simpanResep($postId)'>Simpan Resep</button>";
                    }
                echo "</div>";
            echo "</div>";
            
        echo "</div>"; // Penutup post-container
    }
} else {
    echo "<p>Tidak ada resep ditemukan.</p>";
}
?>