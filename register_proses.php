<?php
include 'koneksi.php';

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$password = $_POST['password'];
$role    = $_POST['role'];

$query = "SELECT * FROM user WHERE email='$email'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    echo "<script>
            alert('Email sudah terdaftar!');
            document.location='register.php';
          </script>";
} else {
    $insert = "INSERT INTO user (nama, email, password, role) VALUES ('$nama', '$email', '$password', '$role')";

    if (mysqli_query($koneksi, $insert)) {
        echo "<script>
                alert('Pendaftaran berhasil, silakan login!');
                document.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Terjadi kesalahan, coba lagi!');
                document.location='register.php';
              </script>";
    }
}

mysqli_close($koneksi);
?>