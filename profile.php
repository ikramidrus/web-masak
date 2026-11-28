<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}

$id_user = $_SESSION['id_user'];

$user_query = "SELECT name, username, photo FROM users WHERE id_user = $id_user";
$user_result = mysqli_query($conn, $user_query);
$user_data = mysqli_fetch_assoc($user_result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <header>
        <h1>Masak-U</h1>
        <nav>
            <a href="index.php">Dashboard</a>
        </nav>
    </header>

    <main>
        <section class="profile-container">
            <div class="profile-header">
                <img src="profile/<?php echo $user_data['photo']; ?>" alt="Foto Profil">
                <h2><?php echo htmlspecialchars($user_data['name']); ?></h2>
                <p>@<?php echo htmlspecialchars($user_data['username']); ?></p>

                <div class="profile-actions">
                    <button type="button" onclick="FormResep()">+ Buat Resep Baru</button>
                    <a href="logout.php"><button type="button">Keluar</button></a>
                </div>
            </div>

            <div id="form-tambah-container" style="display:none;">
                <h3>Formulir Resep Baru Masak-U</h3>
                <p><input type="text" id="ins-nama" placeholder="Nama Makanan..."></p>
                <p><textarea id="ins-bahan" placeholder="Bahan-bahan..." rows="3"></textarea></p>
                <p><textarea id="ins-langkah" placeholder="Langkah-langkah..." rows="3"></textarea></p>
                <p>
                    <select id="ins-kategori">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Makanan Berat">Makanan Berat</option>
                        <option value="Makanan Ringan">Makanan Ringan</option>
                        <option value="Minuman">Minuman</option>
                    </select>
                </p>
                <p>
                    <label>Unggah Foto:</label><br>
                    <input type="file" id="ins-foto">
                </p>
                <button type="button" onclick="buatResep()">Tambahkan</button>
                <button type="button" onclick="FormResep()">Tutup</button>
            </div>
        </section>

        <section class="my-recipes">
            <h3>Daftar resep buatan anda</h3>
            <?php
            $my_recipes_query = "SELECT id_post, nama_makanan, bahan_bahan, langkah_langkah, kategori, foto, created_at FROM posts WHERE id_user = $id_user ORDER BY id_post DESC";
            $my_recipes_result = mysqli_query($conn, $my_recipes_query);

            if (mysqli_num_rows($my_recipes_result) == 0) {
                echo "<p>Anda belum membuat resep.</p>";
            }

            while ($row = mysqli_fetch_assoc($my_recipes_result)) {
                $postId = $row['id_post'];
                $namaMakanan = htmlspecialchars($row['nama_makanan'], ENT_QUOTES, 'UTF-8');
                $bahanBahan = htmlspecialchars($row['bahan_bahan'], ENT_QUOTES, 'UTF-8');
                $langkahLangkah = htmlspecialchars($row['langkah_langkah'], ENT_QUOTES, 'UTF-8');
                
                echo "<div class='recipe-card' id='post-container-$postId'>";
                echo "<div id='post-view-$postId'>";
                echo "<h4><a href='detail_resep.php?id=$postId&from=profile'>$namaMakanan</a></h4>";
                echo "<a href='detail_resep.php?id=$postId&from=profile'>";
                echo "<img src='makanan/" . $row['foto'] . "' alt='Foto Makanan' width='150'><br>";
                echo "</a>";
                echo "<small>Dibuat pada: " . $row['created_at'] . "</small><br><br>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </section>

        <section class="saved-recipes">
            <h3>Resep yang disimpan</h3>
            <?php
            $saved_query = "SELECT posts.id_post AS id_post, posts.nama_makanan, posts.foto, posts.created_at, users.name 
                FROM simpan_resep 
                JOIN posts ON simpan_resep.id_post = posts.id_post
                JOIN users ON posts.id_user = users.id_user 
                WHERE simpan_resep.id_user = $id_user 
                ORDER BY simpan_resep.id_simpan DESC";
            
            $saved_result = mysqli_query($conn, $saved_query);

            if (mysqli_num_rows($saved_result) == 0) {
                echo "<p>Belum ada resep yang disimpan.</p>";
            }

            while ($row = mysqli_fetch_assoc($saved_result)) {
                $postId = $row['id_post'];
    
                echo "<div>";
   
                echo "<h4><a href='detail_resep.php?id=$postId&from=profile'>" . htmlspecialchars($row['nama_makanan'], ENT_QUOTES, 'UTF-8') . "</a></h4>";
                echo "<a href='detail_resep.php?id=$postId&from=profile'>";
                echo "<img src='makanan/" . $row['foto'] . "' alt='Foto Makanan' width='150'>";
                echo "</a><br>";
                echo "<p><strong>Oleh:</strong> " . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</p>";
                echo "<small>Diterbitkan: " . $row['created_at'] . "</small><br><br>";
                
                echo "<button onclick='hapusSimpan($postId)'>Hapus Simpan</button>";
                echo "</div>";
            }
            ?>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <h3>Masak-U</h3>
                <p>Berbagi resep masakan rumahan dengan mudah, cepat, dan interaktif untuk seluruh pencinta kuliner di Indonesia.</p>
            </div>
        
            <div class="footer-links">
                <h4>Navigasi Pintas</h4>
                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="profile.php">Profil Saya</a></li>
                    <li><a href="#search-input">Cari Resep</a></li>
                </ul>
            </div>
        
            <div class="footer-contact">
                <h4>Hubungi Kami</h4>
                <p>Email: support@masaku.id</p>
                <p>Phone: +62 812-6070-6250</p>
            
                <div class="social-icons">
                    <a href="https://www.facebook.com" title="Facebook">FB</a>
                    <a href="https://www.instagram.com" title="Instagram">IG</a>
                    <a href="https://www.x.com" title="X">X</a>
                </div>
            </div>
        </div>
    
        <div class="footer-bottom">
            <p>© 2026 Masak-U. All rights reserved.</p>
        </div>
    </footer>

    <script>
        var LOGIN_STATUS = true;
    </script>
    <script src="ajax.js"></script>

</body>
</html>