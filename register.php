<!DOCTYPE html>
<html>

<head>
    <title>daftar</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

    <h1>Hai</h1>

    <div class="kotak_login">
        <p class="tulisan_login">Silahkan Daftar</p>

        <form action="register_proses.php" method="post">
            <label>Nama</label>
            <input type="text" name="nama" class="form_login" placeholder="Masukan nama" required="required">

            <label>Email</label>
            <input type="email" name="email" class="form_login" placeholder="Masukan email" required="required">

            <label>Password</label>
            <input type="password" name="password" class="form_login" placeholder="Masukan password" required="required">

            <label>Pilih Role:</label>
            <select name="role" class="form_login">
                <option value="admin">admin</option>
                <option value="pegawai">pegawai</option>
                <option value="pengurus">pengurus</option>
            </select>

            <input type="submit" class="tombol_login" value="DAFTAR">

            <br />
            <br />
            <center>
            </center>
        </form>

        <div class="register-link">
            <p>Sudah Punya Akun? <a href="index.php">Masuk disini</a></p>
        </div>

    </div>

</body>

</html>