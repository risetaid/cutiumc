<?php
  include('includes/connect.php');

session_start();

//tangkap data dari form login

$NIP = $_POST['NIP'];
$password = md5($_POST['password']);

$username = mysqli_real_escape_string($con, $NIP);
$password = mysqli_real_escape_string($con, $password);
$a = "SELECT * FROM employee WHERE nip='$NIP' AND password='$password'";
echo $a;
$q = mysqli_query($con, "SELECT * FROM employee WHERE nip='$NIP' AND password='$password'");

if (mysqli_num_rows($q) == 1) {
    echo "berhasil login";
    //kalau username dan password sudah terdaftar di database
	$_SESSION['NIP'] = $NIP;
	$c = mysqli_fetch_array($q);

	//if ($c['posisi'] == "Dosen")
	header('location:form.php');

    
} else {
    //kalau username ataupun password tidak terdaftar di database
    echo "gagal login";
    header('location:index.php?error=4');
}
?>