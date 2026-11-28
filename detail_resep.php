<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: profile.php');
    exit();
}

$id_post = intval($_GET['id']);
$id_user = $_SESSION['id_user'];

$kembali_ke = 'index.php';

if (isset($_GET['from'])) {
    if ($_GET['from'] === 'profile') {
        $kembali_ke = 'profile.php';
    } elseif ($_GET['from'] === 'index') {
        $kembali_ke = 'index.php';
    }
}

$sql = "SELECT posts.*, users.name 
        FROM posts 
        JOIN users ON posts.id_user = users.id_user 
        WHERE posts.id_post = $id_post";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<h2>Resep tidak ditemukan atau telah dihapus oleh pemiliknya.</h2>";
    echo "<a href='$kembali_ke'>Kembali</a>";
    exit();
}

$row = mysqli_fetch_assoc($result);

$namaMakanan = htmlspecialchars($row['nama_makanan'], ENT_QUOTES, 'UTF-8');
$name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
$createdAt = $row['created_at'];
$foto = $row['foto'];

$bahanBahanMentah = htmlspecialchars($row['bahan_bahan'], ENT_QUOTES, 'UTF-8');
$langkahLangkahMentah = htmlspecialchars($row['langkah_langkah'], ENT_QUOTES, 'UTF-8');

$bahanBahan = nl2br($bahanBahanMentah);
$langkahLangkah = nl2br($langkahLangkahMentah);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masak-U - <?php echo $namaMakanan; ?></title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="ajax.js"></script>
    <script>
        var LOGIN_STATUS = <?php echo isset($_SESSION['id_user']) ? 'true' : 'false'; ?>;
    </script>
</head>
<body>

    <header class="main-header">
        <h1>Masak-U</h1>
    </header>

    <main class="detail-container">
        <article class="detail-card">
            
            <div id="post-view-<?php echo $id_post; ?>">
                <h2><?php echo $namaMakanan; ?></h2>

                <p class="kategori">
                 <?php echo $row['kategori']; ?>
                </p>

                <p>
                 <small>
                Oleh: <strong><?php echo $name; ?></strong> |
                Diterbitkan pada: <?php echo $createdAt; ?>
                 </small>
                </p>
                
                <div class="detail-image">
                    <img src="makanan/<?php echo $foto; ?>" alt="<?php echo $namaMakanan; ?>">
                </div>
                <br>

                <section class="ingredients">
                    <h3>Bahan-Bahan:</h3>
                    <p><?php echo $bahanBahan; ?></p>
                </section>

                <section class="instructions">
                    <h3>Langkah-Langkah Pembuatan:</h3>
                    <p><?php echo $langkahLangkah; ?></p>
                </section>
                
                <br>
                
                <?php if ($row['id_user'] == $id_user): ?>
                    <div class="owner-controls" style="margin-bottom: 15px;">
                        <button type="button" onclick="FormEdit(<?php echo $id_post; ?>)">Edit Resep</button>
                        <button type="button" onclick="hapusResep(<?php echo $id_post; ?>, '<?php echo $kembali_ke; ?>')">Hapus Resep</button>
                    </div>
                <?php endif; ?>

                <a href="<?php echo $kembali_ke; ?>">
                    <button type="button">Kembali</button>
                </a>
            </div>

            <?php if ($row['id_user'] == $id_user): ?>
                <div id="post-edit-form-<?php echo $id_post; ?>" style="display: none;">
                    <h2>Edit Resep Anda</h2>
                    
                    <p>
                        <label>Nama Makanan:</label><br>
                        <input type="text" id="edit-nama-<?php echo $id_post; ?>" value="<?php echo $namaMakanan; ?>">
                    </p>
                    
                    <p>
                        <label>Bahan-bahan Baru:</label><br>
                        <textarea id="edit-bahan-<?php echo $id_post; ?>" rows="5"><?php echo $bahanBahanMentah; ?></textarea>
                    </p>
                    
                    <p>
                        <label>Langkah Memasak Baru:</label><br>
                        <textarea id="edit-langkah-<?php echo $id_post; ?>" rows="5"><?php echo $langkahLangkahMentah; ?></textarea>
                    </p>
                    
                    <p>
                        <label>Kategori Hidangan:</label><br>
                        <select id="edit-kategori-<?php echo $id_post; ?>" style="width: 100%; padding: 8px; margin-top: 5px;">
                            <option value="Makanan Berat" <?php echo ($row['kategori'] == 'Makanan Berat') ? 'selected' : ''; ?>>Makanan Berat</option>
                            <option value="Makanan Ringan" <?php echo ($row['kategori'] == 'Makanan Ringan') ? 'selected' : ''; ?>>Makanan Ringan</option>
                            <option value="Minuman" <?php echo ($row['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                        </select>
                    </p>
                    
                    <p>
                        <label>Ganti Foto Resep:</label><br>
                        <input type="file" id="edit-foto-<?php echo $id_post; ?>"">
                    </p>
                    <br>
                    
                    <button type="button" onclick="prosesEditResep(<?php echo $id_post; ?>)">Simpan Perubahan</button> 
                    <button type="button" onclick="FormEdit(<?php echo $id_post; ?>)">Batal</button>
                </div>
            <?php endif; ?>

        </article>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <h3>Masak-U</h3>
                <p>Berbagi resep masakan dengan mudah, untuk seluruh pencinta kuliner di Indonesia.</p>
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

</body>
</html>