<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masak-U</title>
</head>
<body>

    <header>
        <h1>Masak-U</h1>
        <nav>
            <a href="index.php">Kembali ke Dashboard</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Tambah Resep Baru</h2>
            <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
                
                <div>
                    <label for="nama_makanan">Nama Makanan / Masakan:</label><br>
                    <input type="text" id="nama_makanan" name="nama_makanan" placeholder="Contoh: Nasi Goreng Gila" required>
                </div>
                <br>

                <div>
                    <label for="bahan_bahan">Bahan-Bahan:</label><br>
                    <textarea id="bahan_bahan" name="bahan_bahan" rows="6" cols="50" placeholder="Tuliskan bahan di sini..." required></textarea>
                </div>
                <br>

                <div>
                    <label for="langkah_langkah">Langkah-Langkah Memasak:</label><br>
                    <textarea id="langkah_langkah" name="langkah_langkah" rows="6" cols="50" placeholder="Tuliskan urutan memasak di sini..." required></textarea>
                </div>
                <br>

                <div>
                    <label for="kategori">Kategori:</label><br>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Makanan Berat">Makanan Berat</option>
                        <option value="Makanan Ringan">Makanan Ringan</option>
                        <option value="Minuman">Minuman</option>
                    </select>
                </div>
                <br>

                <div>
                    <label for="foto_makanan">Foto Hasil Masakan:</label><br>
                    <input type="file" id="foto_makanan" name="foto_makanan" accept="image/*" required>
                </div>
                <br>

                <div>
                    <button type="submit">Bagikan Resep</button>
                    <a href="index.php"><button type="button">Batal</button></a>
                </div>
            </form>
        </section>
    </main>

</body>
</html>