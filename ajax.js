window.onload = function() {
    if (document.getElementById("post-content")) {
        ambilResep('');
    }
};

function cekAksesLogin() {
    if (!LOGIN_STATUS) {
        alert("Anda harus login terlebih dahulu untuk melakukan aksi ini.");
        window.location.href = "login.php";
        return false;
    }
    return true;
}

function ambilResep(kategori, search) {
    if (kategori === undefined) kategori = '';
    if (search === undefined) search = '';
    
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "ambil_resep.php?kategori=" + encodeURIComponent(kategori) + "&search=" + encodeURIComponent(search) + "&from=index", true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var kontainer = document.getElementById("post-content");
            if (kontainer) {
                kontainer.innerHTML = xhr.responseText;
            }
        }
    };
    xhr.send();
}

function cariResep() {
    var keyword = document.getElementById("search-input").value;
    ambilResep('', keyword);
}

function FormResep() {
    if (!cekAksesLogin()) return;

    var formDiv = document.getElementById("form-tambah-container");
    if (formDiv.style.display === "none" || formDiv.style.display === "") {
        formDiv.style.display = "block";
    } else {
        formDiv.style.display = "none";
    }
}

function buatResep() {
    if (!cekAksesLogin()) return;

    var nama = document.getElementById("ins-nama").value;
    var bahan = document.getElementById("ins-bahan").value;
    var langkah = document.getElementById("ins-langkah").value;
    var kategori = document.getElementById("ins-kategori").value;
    var fotoInput = document.getElementById("ins-foto");

    if (nama.trim() === "" || bahan.trim() === "" || langkah.trim() === "" || kategori === "") {
        alert("Semua data resep wajib diisi!");
        return;
    }

    var formData = new FormData();
    formData.append("nama_makanan", nama);
    formData.append("bahan_bahan", bahan);
    formData.append("langkah_langkah", langkah);
    formData.append("kategori", kategori);
    
    if (fotoInput.files.length > 0) {
        formData.append("foto", fotoInput.files[0]);
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "submit_resep.php", true);
    
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (xhr.responseText.trim() === "Sukses") {
                document.getElementById("ins-nama").value = "";
                document.getElementById("ins-bahan").value = "";
                document.getElementById("ins-langkah").value = "";
                document.getElementById("ins-kategori").value = "";
                fotoInput.value = ""; 
                
                FormResep();
                
                if (document.getElementById("post-content")) {
                    ambilResep('');
                } else {
                    window.location.reload();
                }
            } else {
                alert(xhr.responseText);
            }
        }
    };
    xhr.send(formData);
}

function likeResep(id) {
    if (!cekAksesLogin()) return;
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "like_resep.php?id=" + encodeURIComponent(id), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (document.getElementById("post-content")) {
                ambilResep('');
            } else {
                window.location.reload();
            }
        }
    };
    xhr.send();
}

function unlikeResep(id) {
    if (!cekAksesLogin()) return;
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "unlike_resep.php?id=" + encodeURIComponent(id), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (document.getElementById("post-content")) {
                ambilResep('');
            } else {
                window.location.reload();
            }
        }
    };
    xhr.send();
}

function simpanResep(id) {
    if (!cekAksesLogin()) return;
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "simpan_resep.php?id=" + encodeURIComponent(id), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (document.getElementById("post-content")) {
                ambilResep('');
            } else {
                window.location.reload();
            }
        }
    };
    xhr.send();
}

function hapusSimpan(id) {
    if (!cekAksesLogin()) return;
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "hapus_simpan_resep.php?id=" + encodeURIComponent(id), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status == 200) {
           if (document.getElementById("post-content")) {
               ambilResep('');
           } else {
               window.location.reload();
           }
        }
    };
    xhr.send();
}

function hapusResep(postId, halamanTujuan) {
    if (confirm("Apakah Anda yakin ingin menghapus resep ini secara permanen?")) {
        
        // Menembak file proses_hapus.php bawaanmu
        fetch('hapus_resep.php?id=' + postId, {
            method: 'GET'
        })
        .then(response => response.text())
        .then(data => {
            // Jika PHP membalas dengan kata "success"
            if (data.trim() === "success") {
                // Browser langsung membanting user ke halaman asal (index.php / profile.php)
                window.location.replace(halamanTujuan);
            } else {
                alert("Gagal menghapus: " + data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Terjadi kesalahan koneksi ke server.");
        });
    }
}

function FormEdit(id) {
    if (!cekAksesLogin()) return;

    var viewDiv = document.getElementById("post-view-" + id);
    var formDiv = document.getElementById("post-edit-form-" + id);

    if (formDiv.style.display === "none" || formDiv.style.display === "") {
        formDiv.style.display = "block";
        if (viewDiv) viewDiv.style.display = "none";
    } else {
        formDiv.style.display = "none";
        if (viewDiv) viewDiv.style.display = "block";
    }
}

function prosesEditResep(id) {
    if (!cekAksesLogin()) return;

    var nama = document.getElementById("edit-nama-" + id).value;
    var bahan = document.getElementById("edit-bahan-" + id).value;
    var langkah = document.getElementById("edit-langkah-" + id).value;
    var kategori = document.getElementById("edit-kategori-" + id).value;
    var fotoInput = document.getElementById("edit-foto-" + id);

    if (nama.trim() === "" || bahan.trim() === "" || langkah.trim() === "" || kategori === "") {
        alert("Semua kolom edit resep wajib diisi!");
        return;
    }

    var formData = new FormData();
    formData.append("id", id);
    formData.append("nama_makanan", nama);
    formData.append("bahan_bahan", bahan);
    formData.append("langkah_langkah", langkah);
    formData.append("kategori", kategori);

    if (fotoInput.files.length > 0) {
        formData.append("foto", fotoInput.files[0]);
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "edit_resep.php", true);
    
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (xhr.responseText.trim() === "Sukses") {
                if (document.getElementById("post-content")) {
                    ambilResep('');
                } else {
                    window.location.reload();
                }
            } else {
                alert(xhr.responseText);
            }
        }
    };
    xhr.send(formData);
}