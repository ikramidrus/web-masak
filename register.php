<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);

    $photo = 'default.png';
    if (!empty($_FILES['photo']['name'])) {
        $photo = time() . '_' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], 'profile/' . $photo);
    }

    $sql = "INSERT INTO users (username, password, name, photo)
        VALUES ('$username', '$password', '$fullname', '$photo')";
        
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Registrasi Berhasil! Silakan Login Kembali.');
                window.location.href = 'login.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_real_escape_string($conn, mysqli_error($conn)) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <title>Register</title>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <h2>Daftar Akun Baru</h2>
                <p>Silakan isi data diri Anda untuk memulai.</p>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <label>Full Name</label>
                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" name="fullname" class="form-control" placeholder="Nama Lengkap Anda" required>
                </div>

                <label>Username</label>
                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fas fa-at"></i>
                    </span>
                    <input type="text" name="username" class="form-control" placeholder="Pilih username" required>
                </div>

                <label>Password</label>
                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>

                <label>Upload Foto Profil</label>
                <div class="mb-3">
                    <input type="file" name="photo" class="form-control">
                </div>

                <button type="submit" class="btn btn-login">
                    Daftar Sekarang
                </button>

                <div class="register-link">
                    Sudah punya akun?
                    <a href="login.php">Login di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>