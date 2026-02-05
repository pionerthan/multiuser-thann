<!DOCTYPE html>
<html>
<head>
	<title>Welkom</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
 
	<h1>welkom</h1>
 
	<?php 
	if(isset($_GET['pesan'])){
		if($_GET['pesan']=="gagal"){
			echo "<div class='alert'>Username dan Password tidak sesuai !</div>";
		}
	}
	?>
 
	<div class="kotak_login">
		<p class="tulisan_login">LOGIN</p>
 
		<form action="cek_login.php" method="post">
			<label>Email</label>
			<input type="email" name="email" class="form_login" placeholder="Masukan email" required="required">
 
			<label>Password</label>
			<input type="password" name="password" class="form_login" placeholder="Masukan password " required="required">
 
			<input type="submit" class="tombol_login" value="LOGIN">
 
            <div class="register-link">
                <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
            </div>

			<br/>
			<br/>
			<center>
			</center>
		</form>
		
	</div>
 
 
</body>
</html>