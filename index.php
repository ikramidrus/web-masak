<?php
include 'connection.php';
session_start();

$is_logged_in = isset($_SESSION['id_user']);
$id_user = $is_logged_in ? $_SESSION['id_user'] : 0;

$user_data = ['photo' => 'default_profile.png'];
if ($is_logged_in) {
    $user_nav = mysqli_query($conn, "SELECT photo FROM users WHERE id_user = $id_user");
    if ($user_nav && mysqli_num_rows($user_nav) > 0) {
        $user_data = mysqli_fetch_assoc($user_nav);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Masak-U</title>
</head>
<body>

    <header>
        <div>
            <h1>Masak-U</h1>
        </div>
        <nav>
            <section class="search-filter">
                <div class="search-input-wrapper">
                    <input type="text" id="search-input" placeholder="Cari resep masakan atau bahan..." onkeyup="cariResep()">
                </div>
            </section>
            
            <?php if ($is_logged_in): ?>
                <a href="profile.php" title="Lihat Profil Saya">
                    <img src="profile/<?php echo $user_data['photo']; ?>" alt="Foto Profil" width="35" height="35">
                </a>
            <?php else: ?>
                <a href="login.php"><strong>Masuk / Login</strong></a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <div class="dash-top-row">

            <section class="add-recipe-section">
                <h2>Punya Resep Baru?</h2>
                <button type="button" onclick="FormResep()">
                    + Tambah Resepmu
                </button>

                <div id="form-tambah-container" style="display: none;">
                    <h3>Tambah Resepmu</h3>
                    <p><input type="text" id="ins-nama" placeholder="Nama Makanan (Contoh: Nasi Goreng Gila)"></p>
                    <p><textarea id="ins-bahan" placeholder="Bahan-bahan dan Takaran..." rows="4"></textarea></p>
                    <p><textarea id="ins-langkah" placeholder="Urutan Langkah Memasak Lengkap..." rows="4"></textarea></p>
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
                    <br>
                    <button type="button" onclick="buatResep()">Tambahkan</button>
                    <button type="button" onclick="FormResep()">Batal</button>
                </div>
            </section>

            <section class="category-filter">
                <h2>Kategori</h2>
                <button onclick="ambilResep('')">Semua</button>
                <button onclick="ambilResep('Makanan Berat')">Makanan Berat</button>
                <button onclick="ambilResep('Makanan Ringan')">Makanan Ringan</button>
                <button onclick="ambilResep('Minuman')">Minuman</button>
            </section>

        </div> <section class="recipes-section">
            <h2>Resep Dari Pengguna Lainnya</h2>
            <div id="post-content">
            </div>
        </section>
    </main>
    
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <h3>Masak-U</h3>
                <p>Berbagi resep masakan dengan mudah untuk seluruh pencinta kuliner di Indonesia.</p>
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
        var LOGIN_STATUS = <?php echo $is_logged_in ? 'true' : 'false'; ?>;
    </script>
    <script src="ajax.js"></script>

</body>
</html>