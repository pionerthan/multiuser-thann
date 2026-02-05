<?php 
session_start();
include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$login = mysqli_query($koneksi,"select * from user where email='$email' and password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){

	$data = mysqli_fetch_assoc($login);

	if($data['role']=="admin"){

		$_SESSION['email'] = $email;
		$_SESSION['nama']  = $data['nama']; 
		$_SESSION['role']  = "admin";

		header("location:halaman_admin.php");

	}else if($data['role']=="pegawai"){

		$_SESSION['email'] = $email;
		$_SESSION['nama']  = $data['nama']; 
		$_SESSION['role']  = "pegawai";

		header("location:halaman_pegawai.php");

	}else if($data['role']=="pengurus"){

		$_SESSION['email'] = $email;
		$_SESSION['nama']  = $data['nama'];
		$_SESSION['role']  = "pengurus";

		header("location:halaman_pengurus.php");

	}else{
		header("location:index.php?pesan=gagal");
	}

}else{
	header("location:index.php?pesan=gagal");
}
?>