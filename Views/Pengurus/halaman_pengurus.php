<!DOCTYPE html>
<html>
<head>
	<title>Halaman Pengurus</title>
</head>
<body>
	<?php 
	session_start();
 
	if($_SESSION['role']==""){
		header("location:index.php?pesan=gagal");
	}
 
	?>
	<h1>Halaman Pengurus</h1>
 
	<p>Halo <b><?php echo $_SESSION['nama']; ?></b> Anda telah login sebagai <b><?php echo $_SESSION['role']; ?></b>.</p>
	<a href="logout.php">LOGOUT</a>
 
	<br/>
	<br/>
 
</body>
</html>