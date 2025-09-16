<?php

function print_maintenance() {
		?>
		<title>Site Maintenance</title>
<style>
  body { text-align: center; padding: 150px; }
  h1 { font-size: 50px; }
  body { font: 20px Helvetica, sans-serif; color: #333; }
  article { display: block; text-align: left; width: 650px; margin: 0 auto; }
  a { color: #dc8100; text-decoration: none; }
  a:hover { color: #333; text-decoration: none; }
</style>

<article>
    <h1>Dalam Perbaikan</h1>
    <div>
        <p>Aplikasi cuti untuk sementara tidak dapat digunakan.</p>
        <p>&mdash; PSDM Universitas Ma Chung</p>
    </div>
</article>
<?php
	}
    session_start();
    
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    date_default_timezone_set('Asia/Jakarta');
    
    $uri = str_replace('project-ijin/', '', $_SERVER['REQUEST_URI']); //hack path
    
    //jika session username belum dibuat, atau session username kosong
    if ($uri != '/' && $uri != 'index.php' && (!isset($_SESSION['NIP']) || empty($_SESSION['NIP']))) {
        //redirect ke halaman login
        header('location:');
    }

    include('connect.php');
    include('global.php');
    include(__DIR__.'/../class/phpmailer.php');
    include(__DIR__.'/../class/smtp.php');
    
    //declare variable global
    $namalengkap = $posisi = $departemen = $foto = $priviledge = $gperiode_awal = $gperiode_akhir = '';
	$maintenance = '1';  // 0 - false, 1 - true
    //end of declare variable global
    
    $NIP = isset($_SESSION['NIP']) ? $_SESSION['NIP'] : '';
    //get profil
    if($NIP)
    {
        $q = mysqli_query($con, "SELECT * FROM employee WHERE NIP='$NIP'");
        if (mysqli_num_rows($q) == 1)
        { 
            $c = mysqli_fetch_array($q);
            
            $namalengkap = $c['namalengkap'];
            $posisi =$c['posisi'];
            $departemen = $c['departemen'];
            $foto = $c['linkfoto'];
            $priviledge = $c['priviledge'];
        }
    }
    //end of get profil
    
    //get current periode
    $now = date('Y-m-d');
    $q = mysqli_query($con, "SELECT * FROM periode WHERE akhir >= '$now' ORDER BY id DESC LIMIT 1");
    if (mysqli_num_rows($q) == 1)
    { 
        $c = mysqli_fetch_array($q);
        
        $gperiode_awal = $c['awal'];
        $gperiode_akhir = $c['akhir'];
    }
    //end of get current periode
?>