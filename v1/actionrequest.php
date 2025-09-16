<?php

// require_once "Mail.php";
    // require 'vendor/autoload.php'; // Removed - vendor directory deleted
    // use PHPMailer\PHPMailer\PHPMailer; // Removed - using custom PHPMailer class
    include('class/phpmailer.php'); // Use custom PHPMailer class
 	include('includes/system.php');
	include('func.php');

    $title = 'Izin & Cuti Daring - Universitas Ma Chung';
    $stylebody = 'class="nav-md"';
    
    $addcssjs = '<!-- editor -->
    <link href="http://netdna.bootstrapcdn.com/font-awesome/3.0.2/css/font-awesome.css" rel="stylesheet">
    <link href="css/editor/external/google-code-prettify/prettify.css" rel="stylesheet">
    <link href="css/editor/index.css" rel="stylesheet">
    <!-- select2 -->
    <link href="css/select/select2.min.css" rel="stylesheet">
    <!-- switchery -->
    <link rel="stylesheet" href="css/switchery/switchery.min.css" />';
    
    $sidebar = get_sidebar();
    $topmenu = get_topmenu();
    $rightprofil = get_rightprofil();
	$loadapproval = load_approval();
	$sisacuti = get_sisacuti();
    $content = '';

	$NIP = $_SESSION['NIP'];
    $act = isset($_GET['act']) ? $_GET['act'] : '';
    $id = isset($_GET['id']) ? $_GET['id'] : '';
    $submit = isset($_POST['submit']) ? $_POST['submit'] : '';
      if ($NIP==0 || $NIP=='') {
		header('Location: index.php');
		die('Login required');
	}   
	
    //default value
    $tanggalizin = date('d/m/Y');
    $jenis = 0;
    $jamawal = '08:00:00';
    $jamakhir = '09:00:00';
    $keterangan = '';
    $cuti = 1;
	
	$preview = '';
    
    if($act == 'edit') //edit periode cuti by id
    {
        $result = mysqli_query($con,"SELECT * FROM izin WHERE id = $id");
        if(mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_array($result);
            foreach($value as $k => $v)
            {
                $$k = $v;
            }
        }
        $tanggalizin = date('d/m/Y', strtotime($tanggalizin));
		$preview = $linksurattugas ? '<a href="upload/'.$linksurattugas.'" target="_blank"><img src="upload/'.$linksurattugas.'" width="400" /></a><br /><br />' : '';
    }
    elseif($act == 'cancel')
    {
        $insert = "DELETE FROM izin WHERE id = $id";
					//echo $insert;
		
		if($con->query($insert) === true){
			$content = 'Ijin Anda sudah dibatalkan';
		}
    }
    
    $arr_awal = explode(':', $jamawal);
    $arr_akhir = explode(':', $jamakhir);
    
    $jamawal = (int)$arr_awal[0];
    $menitawal = (int)$arr_awal[1];
    $jamakhir = (int)$arr_akhir[0];
    $menitakhir = (int)$arr_akhir[1];
    
    $option_jam_awal = $option_menit_awal = $option_jam_akhir = $option_menit_akhir = '';
    $start_jam = 8;
    $start_menit = 15;
    
    for($a = 0; $a < 9; $a++)
    {
        $temp_jam = $start_jam + $a;
        $option_jam_awal .= '<option value="'.$temp_jam.'" '.($jamawal == $temp_jam ? 'selected' : '').'>'.$temp_jam.'</option>';
    }
    
    for($a = 0; $a <= 3 ; $a++)
    {
        $temp_menit = $start_menit * $a;
        $option_menit_awal .= '<option value="'.$temp_menit.'" '.($menitawal == $temp_menit ? 'selected' : '').'>'.str_pad($temp_menit, 2, '0', STR_PAD_LEFT).'</option>';
    }
    
    for($a = 0; $a < 10; $a++)
    {
        $temp_jam = $start_jam + $a;
        $option_jam_akhir .= '<option value="'.$temp_jam.'" '.($jamakhir == $temp_jam ? 'selected' : '').'>'.$temp_jam.'</option>';
    }
    
    for($a = 0; $a <= 3; $a++)
    {
        $temp_menit = $start_menit * $a;
        $option_menit_akhir .= '<option value="'.$temp_menit.'" '.($menitakhir == $temp_menit ? 'selected' : '').'>'.str_pad($temp_menit, 2, '0', STR_PAD_LEFT).'</option>';
    }
    
    $form = '<input type="hidden" name="id" value="'.$id.'" />
    <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Tanggal izin: <span class="required">*</span>
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input id="birthday" class="date-picker form-control col-md-7 col-xs-12" required="required" type="text" data-parsley-id="2523"
												name="tglijin" value="'.$tanggalizin.'"><ul class="parsley-errors-list" id="parsley-id-2523"></ul>
                                            <ul class="parsley-errors-list" id="parsley-id-2523"></ul>
                                            </div>
                </div>
            
            
            <div class="col-md-6 col-sm-6 col-xs-12">
			<input type="hidden" name="ambil" value="1" disabled '.($cuti == 1 ? 'checked' : '').'>  <!--Ambil Jatah Cuti</br> -->
			
			</div>
			<div class="col-md-12 col-sm-3 col-xs-12">
			<div class="ln_solid"></div>
			</div>            
			<!-- Izin untuk -->
		   <div class="form-group">
                  <label class="col-md-3 col-sm-3 col-xs-12 control-label">Izin untuk:</label>
                  <div class="col-md-9 col-sm-9 col-xs-12">
                                                
                                                <div class="radio">
                                                   <input type="radio" name="jenis" value="1" '.($jenis == 1 ? 'checked' : '').' required>Tugas Universitas</input>
                                                </div>
                                                <div class="radio">
                                                    <input type="radio" name="jenis" value="2" '.($jenis == 2 ? 'checked' : '').' required>Sakit dengan surat dokter</input>
                                                </div>
                                                <div class="radio">
                                                    <input type="radio" name="jenis" value="3" '.($jenis == 3 ? 'checked' : '').' required>Absen (potong cuti)</input>
                                                </div>
												<div class="radio">
                                                    <input type="radio" name="jenis" value="6" '.($jenis == 6 ? 'checked' : '').' required>Izin (cuti habis/tidak memiliki cuti)</input>
                                                </div>
                                            </div>
           </div>
 
           <!-- jam awal -->        
           <div class="form-group">                   
                  <label class="col-md-3 col-sm-3 col-xs-12 control-label">Jam awal:</label>
                  <div class="col-md-3 col-sm-3 col-xs-12">
                                                <select class="form-control" name="jamawal" id="jamawal">
                                                    '.$option_jam_awal.'
                                                </select>
                                            </div>
                  <div class="col-md-4 col-sm-3 col-xs-12">
                                                <select class="form-control" name="menitawal" id="menitawal">
                                                    '.$option_menit_awal.'
                                                </select>
                                            </div>
           </div>
           <!-- jam akhir --> 
                            
           <div class="form-group">     
                  <label class="col-md-3 col-sm-3 col-xs-12 control-label">Jam akhir:</label>
                  <div class="col-md-3 col-sm-3 col-xs-12">
                                                <select class="form-control" name="jamakhir" id="jamakhir">
                                                    '.$option_jam_akhir.'
                                                </select>
                                            </div>
           </div>
           <div class="form-group">
            <div class="col-md-4 col-sm-3 col-xs-12">
                                                <select class="form-control" name="menitakhir" id="menitakhir">
                                                    '.$option_menit_akhir.'         
                                                </select>
                                            
                                            </div>
            
			<!-- notice jam -->
			<div class="clearfix"></div>
			<div id="noticejam" class="text-danger col-md-12 col-sm-3 col-xs-12"></div>
            
			<!-- solid line -->
			<div class="col-md-12 col-sm-3 col-xs-12">
			<div class="ln_solid"></div>
			</div>
            </div>
			
            <!-- keterangan -->
			<label class="col-md-3 col-sm-3 col-xs-12 control-label">Keterangan:</label>
            
			<textarea id="message" required="required" class="form-control" name="keterangan"  data-parsley-id="6093">'.$keterangan.'</textarea>                                    
 			<div class="col-md-12 col-sm-3 col-xs-12">
			<div class="ln_solid"></div>

            <!-- URL -->
			<label class="col-md-3 col-sm-3 col-xs-12 control-label">URL:</label>
            
			<textarea id="URL" class="form-control" name="url"></textarea>                                    
 			<div class="col-md-12 col-sm-3 col-xs-12">
			<div class="ln_solid"></div>

			</div>';
    
    $keterangan = $awal = $akhir = '';
	
    $pesan = '';
	$eror		= false;
	
	if($submit)
    {
		$id = $_POST['id'];
        $ijin = $_POST['tglijin'];
        $jenis = $_POST['jenis'];
        $jamawal = $_POST['jamawal'];
        $menitawal = $_POST['menitawal'];
        $jamakhir = $_POST['jamakhir'];
        $menitakhir = $jamakhir == '17' ? '0' : $_POST['menitakhir'];
        $keterangan = $_POST['keterangan'];
        $URL = $_POST['url'];
		
        $ambil = 1; //isset($_POST['ambil']) ? 1 : 0;
		
		// tidak perlu surat dokter
		/*$foto = $_FILES['foto'];
		
		$folder		= __DIR__.'/upload/';
		if(!is_dir($folder)) mkdir($folder);
		//type file yang bisa diupload
		$file_type	= array('jpg','jpeg','png');
		//tukuran maximum file yang dapat diupload
		$max_size	= 3000000; // 3MB
		//Mulai memorises data
		$file_name = $editfoto = '';
		if(!empty($foto['name']))
		{
			$file_name	= $foto['name'];
			$file_size	= $foto['size'];
			//cari extensi file dengan menggunakan fungsi explode
			$explode	= explode('.',$file_name);
			$extensi	= $explode[count($explode)-1];
		
			//check apakah type file sudah sesuai

			
			if($file_size > $max_size){
				$eror   = true;
				$pesan = '- Ukuran file melebihi batas maximum<br />';
			}
			//check ukuran file apakah sudah sesuai
		
			if($eror == true){
				echo '<div id="eror">'.$pesan.'</div>';
			}
			else{
				//mulai memproses upload file
				if(move_uploaded_file($foto['tmp_name'], $folder.$file_name)){
					//catat nama file ke database
					
				} else{
					echo "Proses upload eror";
				}
			}
			
			if($id <> '')
			{
				$editfoto = "linksurattugas = '$file_name',";
			}
		} */
    
        $waktuawal = str_pad($jamawal, 2, '0', STR_PAD_LEFT).":".str_pad($menitawal, 2, '0', STR_PAD_LEFT).":00";
        $waktuakhir = str_pad($jamakhir, 2, '0', STR_PAD_LEFT).":".str_pad($menitakhir, 2, '0', STR_PAD_LEFT).":00";
        $dateformat = substr($ijin, -4) . '-' . substr($ijin, 3, 2) . '-' . substr($ijin, 0, 2);
        
        //perhitungan konversi untuk ke menit
        $a = $jamakhir - $jamawal; //jam cuti yang diambil
        $b = $menitakhir - $menitawal; //menit cuti yang diambil
		if ($b < 0) {
			$a--;
			$b += 60;
		}
        $c = ($a*60) + $b;
		
		$d = get_sisacutiint();
    
        //ambil jatah cuti dan cek apakah akan diambilkan dari jatah cuti
        if ($jenis==3) // absen
			$ambil=1;
		else  			// tugas/sakit/izin tanpa potong cuti
			$ambil=0;
		//$content .= "sisa cuti $d $jenis";
        if($ambil == 1){
            $content .= "Anda mengajukan pemotongan jatah cuti ".$a." jam ".$b." menit.<br>";   
        }
		
		//$content .= "jenis: $jenis";
		
		//$content .="jenis $jenis";
    
        //ambil real time jam pengajuan izin
        $date = date("Y-m-d");
        
        $sql = mysqli_query($con, "select * from approval where nip='$NIP'");
        if(mysqli_num_rows($sql) >= 1){
            $val = mysqli_fetch_array($sql);
            $app1 = $val['approvedby1'];
            $app2 = $val['approvedby2'];
        }
        
        $sql = mysqli_query($con, "select namalengkap, email from employee where nip='$app1'");
        if(mysqli_num_rows($sql) == 1){
            $val = mysqli_fetch_array($sql);
            $namaapp1 = $val['namalengkap'];
            $emailapp1 = $val['email'];
        }
        
        $maxquery = mysqli_query($con, "SELECT max(id) as max FROM izin");
        while($valuemax = mysqli_fetch_array($maxquery)){
            $max = $valuemax['max'];
            $newid = $max + 1;
        }
		
		//cek double date
		// isapprove = 3 -- data dihapus admin
		// isapprove = 2 -- disapprove
		// jika sudah dihapus, boleh mengajukan di jam yang sama
		$cek = mysqli_query($con,"SELECT tanggalizin, jamawal, jamakhir FROM izin 
		WHERE tanggalizin >= '$gperiode_awal' AND tanggalizin <= '$gperiode_akhir' 
		AND nip='$NIP' AND isapprove<2");
		
		$stacktanggal = $stackjamawal = $stackjamakhir = array();
		
		if(mysqli_num_rows($cek) > 0){
			while($value = mysqli_fetch_assoc($cek))
			{
				$stacktanggal[] = $value['tanggalizin'];
				$stackjamawal[] = $value['jamawal'];
				$stackjamakhir[] = $value['jamakhir'];
				$a = $value['tanggalizin'];
			}
		}
		//print_r($stacktanggal);
        $double = 0;
		foreach($stacktanggal as $key => $prevtanggal)
		{
			if(strtotime($dateformat) == strtotime($prevtanggal))
			{
				$tempfrom = $dateformat . ' ' . $waktuawal;
				$tempto = $dateformat . ' ' . $waktuakhir;
				$tempfrom_compare = $prevtanggal . ' ' . $stackjamawal[$key];
				$tempto_compare = $prevtanggal . ' ' . $stackjamakhir[$key];
				//echo $tempfrom . ' - ' . $tempto . ' ||| ' . $tempfrom_compare . ' - ' . $tempto_compare . '<br />';
				if(check_time_overlap($tempfrom, $tempto, $tempfrom_compare, $tempto_compare))
				{
					$double++;
				}
			}
		}
        $gakcukup = 0;
		$perlusurat = 0;
		$file_name = "";
		$editfoto="";
		if (($d<$c) && ($ambil == 1)) {
			$gakcukup = 1;
			$double = 1;
		}
		error_reporting(E_ALL ^ E_NOTICE);
		
		
	    /* if (($jenis==2) && empty($foto['name'])) {
			$double = 2;    // surat keterangan dokter tidak ada
			// $perlusurat = 1;
		} */
		
		if ($jenis==6) {  // tidak memiliki jatah cuti
			if ($d > 0) {
				$double = 3;
			}
		}
		
		if($double == 0)
		{
			
			if($id == '')
			{
				$keterangan2 = mysqli_real_escape_string($con, $keterangan);
				$insert = "INSERT INTO izin (nip,tanggalpengajuan,
				tanggalizin,jamawal,jamakhir,keterangan,isapprove,
				approvedby,tglapprove,linksurattugas,cuti,jenis,waktuijin) 
				values ('$NIP','$date','$dateformat','$waktuawal','$waktuakhir',
				'$keterangan2',0,'$app1',NULL,'$file_name',$ambil,$jenis,'$c')";
		   //echo $insert;
			}
			else
			{
				$keterangan2 = mysqli_real_escape_string($con, $keterangan);
				$insert = "UPDATE izin SET
					tanggalpengajuan = '$date',
					tanggalizin = '$dateformat',
					jamawal = '$waktuawal',
					jamakhir = '$waktuakhir',
					keterangan = '$keterangan2',
					$editfoto
					cuti = $ambil,
					jenis = $jenis,
					waktuijin = $c
					WHERE id = $id";
					//echo $insert;
			}
			
			//$insert = mysqli_real_escape_string($con, $insert);
			//echo $insert;
			
			if($con->query($insert) === true){
				if($ambil == 1){
					$content .= "Izin Anda Telah Diajukan dan email notifikasi dikirim ke $loadapproval ($emailapp1)<br>";
				    
					//$content .= "Sisa Cuti Anda ".$harikonv." Hari ".$jamkonv." Jam<br><br />";
				}
				else{
					$content .= "Izin Anda telah diajukan dan tidak memotong jatah cuti. Email notifikasi dikirim ke $loadapproval $emailapp1<br>";
				}

				//send mail approval
$from = "Aplikasi Cuti <cuti@machung.ac.id>";
$to = $emailapp1; //"Windra <windra.swastika@machung.ac.id>";
// $to = "windra.swastika@machung.ac.id";
$subject = 'Pengajuan Izin ' . $namalengkap;
$body = "Yth. " . $namaapp1 .",<br>
	<br>
	".
	$namalengkap ." mengajukan izin pada:<br>
	<br>
	Tanggal: " . date('d F Y', strtotime($dateformat)) . "<br>
	Pukul: " . $waktuawal ."-".$waktuakhir."<br>
	Keperluan: " . ($jenis == 1 ? "Tugas Universitas" : ($jenis == 2 ? "Sakit" : ($jenis == 3 ? "Absen" :"Izin (cuti habis/tidak memiliki cuti)"))) ."<br>
	Keterangan: ". $keterangan ."<br>
	<br>
	". ($jenis == 2 ? "Mohon memeriksa lampiran Surat Keterangan Sakit dari dokter " .
	"terlebih dahulu. Apabila Surat Keterangan Sakit telah sesuai, " .
	"mohon memberikan approval Anda melalui <a href='https://cutiumc.site'>aplikasi cuti</a>. <br>" .
	"Jika lampiran tidak ada atau tidak sesuai, mohon tidak memberikan approval Anda.<br>".
	"<a href='".$URL."'>Link Lampiran</a><br>": "Silahkan memberikan approval Anda melalui <a href='https://cutiumc.site'>aplikasi cuti</a>.<br>") . "
	<br>
	Terima kasih,<br>
	Admin Aplikasi Cuti UMC<br>";


// ----- PENGIRIMAN EMAIL Menggunakan PHPMailer 

   $mail = new PHPMailer;
   $mail->isSMTP();
   $mail->SMTPDebug = 0;
   $mail->Host = 'smtp.hostinger.com';
   $mail->Port = 587;
   $mail->SMTPAuth = true;
   $mail->Username = 'info@cutiumc.site';
   $mail->Password = 'Cpanel2512!';
   $mail->setFrom('info@cutiumc.site', 'Aplikasi Cuti');
   $mail->addReplyTo('cuti@machung.ac.id', 'Cuti UMC');
   // $mail->addAddress('windra.swastika@machung.ac.id', 'Windra');
   $mail->addAddress($to, $namaapp1);
   $mail->Subject = $subject;
   $mail->IsHTML(true);
   $mail->Body = $body;

   // $mail->msgHTML(file_get_contents('message.html'), __DIR__);
   //$mail->addAttachment('attachment.txt');
   if (!$mail->send()) {
       echo 'Mailer Error: ' . $mail->ErrorInfo;
   } else {
      // echo 'The email message was sent.';
   }

// -------------------------------

/*
$host = "smtp.gmail.com";
$port = "587";
$username = "aplikasicutiumc@gmail.com";
$password = "lala12345";

$headers = array ('From' => $from,
  'To' => $to,
  'Subject' => $subject);
$smtp = Mail::factory('smtp',
  array ('host' => $host,
    'port' => $port,
    'auth' => true,
    'username' => $username,
    'password' => $password));

$mail = $smtp->send($to, $headers, $body);
/*				
				
				$subject = 'Pengajuan Izin ' . $namalengkap;
				$body = "Dear " . $namaapp1 .",
	
	".
	$namalengkap ." mengajukan izin pada:
	
	Tanggal: " . date('d F Y', strtotime($dateformat)) . "
	Pukul: " . $waktuawal ."-".$waktuakhir."
	Keperluan: " . ($jenis == 1 ? "Tugas Universitas" : ($jenis == 2 ? "Sakit" : "Absen")) ."
	Keterangan: ". $keterangan ."
	
	Silahkan memberikan approval Anda melalui aplikasi cuti. 
	
	Terima kasih.";
	
				mail($emailapp1, $subject, $body); */
			}
			else{
				$content .= "<span class='text-danger'><b>data tidak berhasil disimpan.</b></span><br />";
			}
		}
		elseif ($double == 2) {
			
			if ($perlusurat == 1) {
				$content .= "<span class='text-danger'><b>Pengajuan izin gagal disimpan.<br>
				Surat keterangan dokter belum diunggah.</b></span>";
			}
		} elseif ($double == 3) {
			$content .= "<span class='text-danger'><b>Pengajuan izin gagal disimpan.<br>
				Izin tanpa pemotongan cuti hanya bisa diajukan jika sisa cuti 0.</b></span>";
		}
		else {
			
			if ($gakcukup == 0) {
			$content .= "<span class='text-danger'>
			<b>Tanggal yang Anda ajukan berbenturan dengan cuti/izin Anda yang lain.<br />
			Silahkan cek lagi history cuti/izin Anda.</b></span><br />";
		} else {
			
				$content .= "<span class='text-danger'>
			<b>Cuti Anda tidak mencukupi.<br />
			</b></span><br />";
		}
				
		}
    }
    
    //list izin
    $listizin = '';
    
    $result = mysqli_query($con,"SELECT * FROM izin WHERE tanggalizin >= '$gperiode_awal' AND tanggalizin <= '$gperiode_akhir' AND nip = '$NIP' AND (jenis = 1 OR jenis = 2 OR jenis = 3 OR jenis = 4 OR jenis = 6) AND isapprove<3 ORDER BY tanggalizin ASC");
    $no = 1;
    if(mysqli_num_rows($result) > 0){
        while($value = mysqli_fetch_assoc($result))
        {
            $listizin .= '<tr style="border-bottom:1px solid #ccc;">
                                <td>'.$no.'</td>
                                <td>'.date('d/m/Y', strtotime($value['tanggalizin'])).'<br />'.substr($value['jamawal'],0,5).'-'.substr($value['jamakhir'],0,5).'</td>
                                <td>'.$value['keterangan'].'</td>
                                <td>'.($value['isapprove'] == 0 ? '<span>waiting</span>' : ($value['isapprove'] == 1 ? '<span class="text-success">approved</span>' : '<span class="text-danger">disapproved</span>')).'</td>
                                <td>'.($value['isapprove'] == 0 ? '<a href="?act=edit&id='.$value['id'].'"><span class="fa fa-pencil" title="Edit"></span></a> | <a href="?act=cancel&id='.$value['id'].'"><span class="fa fa-trash" title="Delete"></span></a>' : '').'</td>
                            </tr>';
            $no++;
        }
    }
    
	$inputfile="<input type=\"file\" name=\"foto\" >";
	
    $body = <<<EOF
    <div class="container body">


        <div class="main_container">

            <div class="col-md-3 left_col">
                <div class="left_col scroll-view">

                    $sidebar
                    <!-- /menu footer buttons -->
                    
                    <div class="sidebar-footer hidden-small">
                        <a data-toggle="tooltip" data-placement="top" title="Settings">
                            <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                            <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="Lock">
                            <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="Logout">
                            <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                        </a>
                    </div>
                    <!-- /menu footer buttons -->
                    
                </div>
            </div>



            <!-- top navigation -->
            
            $topmenu
            
            <!-- /top navigation -->
            <!-- page content -->
			<div class="right_col" role="main">
                $content
                <!-- tanggal -->
                <div class="col-md-12 col-sm-3 col-xs-12">
                    <div class="ln_solid"></div>
                </div>
                <!-- list izin -->
                <div class="col-md-6 col-sm-12 col-xs-12">
                    <h2>Pengajuan Izin</h2>
					<div class="col-md-12 col-sm-3 col-xs-12">
                </div>
                    <table class="display">
                        <thead>
                            <tr>
                                <th width="20px;">No</th>
                                <th width="150px;">Pengajuan</th>
                                <th width="200px;">Keterangan</th>
                                <th width="50px;">Status</th>
                                <th width="20px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            $listizin
                        </tbody>
                    </table>
                </div>
                <div class="">

                    <div class="row">

                        
                        <!-- form izin -->
  <form method="POST" action="actionrequest.php" enctype="multipart/form-data" id="formIzin">				 
    <div class=col-md-6 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Form Izin<small></small></h2>
            <ul class="nav navbar-right panel_toolbox">
                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="#">Settings 1</a>
                        </li>
                        <li><a href="#">Settings 2</a>
                        </li>
                    </ul>
                </li>
                <li><a class="close-link"><i class="fa fa-close"></i></a>
                </li>
            </ul>
            <div class="clearfix"></div>
        </div>
        
        <div class="x_content">
            
            <br />
            <!-- tanggal -->
			$sisacuti
			$form
			
			<!-- upload surat tugas -->
			$preview
			<div class="form-group">
                <!-- <label class="control-label col-md-3 col-sm-6 col-xs-12" for="first-name">
				Pengantar
                </label>
                
				<div class="col-md-6 col-sm-6 col-xs-12">
                $inputfile
                </div> -->
             </div>
			<div class="clearfix"></div>
			<div class="form-group">
				<!-- <label class="col-xs-12">*File harus berupa .jpg, .jpeg, atau .png</label> -->
				<label class="col-xs-12">Untuk Tugas Universitas atau izin sakit, unggah bukti pendukung pada Onedrive dan masukkan link pada URL di atas</label>
				</label></div>
            <!-- upload surat tugas -->                            
            
            <!-- approval -->
            
			<div class="form-group">                   
                  <label class="col-md-12 col-sm-3 col-xs-12 control-label">Persetujuan oleh:</label>
                  <div class="col-md-12 col-sm-3 col-xs-12">
                    $loadapproval
                  </div>

            </div>
            
 			<div class="col-md-12 col-sm-3 col-xs-12">
			<div class="ln_solid"></div>
			</div>   
			<div class="form-group">          
			<div class="col-md-6 col-sm-6 col-xs-12">

            <input class="btn btn-primary" type="submit" name="submit" value="PROSES">
            </div>
            </div>
            <!-- Izin untuk -->                               
        </div>
    </div>                      
                    </div>  
                        <!-- form izin -->
                        
               		</div>
           		 </div>  
            </div>
	</form>
            <!-- /page content -->

                <!-- footer content -->
                <footer>
                    <div class="">
                        <p class="pull-right">|
                            <span class="lead"> <i class="fa fa-paw"></i> </span> |
                        </p>
                    </div>
                    <div class="clearfix"></div>
                </footer>
                <!-- /footer content -->

            </div>

    </div>

        <div id="custom_notifications" class="custom-notifications dsp_none">
            <ul class="list-unstyled notifications clearfix" data-tabbed_notifications="notif-group">
            </ul>
            <div class="clearfix"></div>
            <div id="notif-group" class="tabbed_notifications"></div>
        </div>

        <script src="js/bootstrap.min.js"></script>

        <!-- chart js -->
        <script src="js/chartjs/chart.min.js"></script>
        <!-- bootstrap progress js -->
        <script src="js/progressbar/bootstrap-progressbar.min.js"></script>
        <script src="js/nicescroll/jquery.nicescroll.min.js"></script>
        <!-- icheck -->
        <script src="js/icheck/icheck.min.js"></script>
        <!-- tags -->
        <script src="js/tags/jquery.tagsinput.min.js"></script>
        <!-- switchery -->
        <script src="js/switchery/switchery.min.js"></script>
        <!-- daterangepicker -->
        <script type="text/javascript" src="js/moment.min2.js"></script>
        <script type="text/javascript" src="js/datepicker/daterangepicker.js"></script>
        <!-- richtext editor -->
        <script src="js/editor/bootstrap-wysiwyg.js"></script>
        <script src="js/editor/external/jquery.hotkeys.js"></script>
        <script src="js/editor/external/google-code-prettify/prettify.js"></script>
        <!-- select2 -->
        <script src="js/select/select2.full.js"></script>
        <!-- form validation -->
        <script type="text/javascript" src="js/parsley/parsley.min.js"></script>
        <!-- textarea resize -->
        <script src="js/textarea/autosize.min.js"></script>
        <script>
            autosize($('.resizable_textarea'));
        </script>
        <!-- Autocomplete -->
        <script type="text/javascript" src="js/autocomplete/countries.js"></script>
        <script src="js/autocomplete/jquery.autocomplete.js"></script>
        <script type="text/javascript">
            $(function () {
                'use strict';
                var countriesArray = $.map(countries, function (value, key) {
                    return {
                        value: value,
                        data: key
                    };
                });
                // Initialize autocomplete with custom appendTo:
                $('#autocomplete-custom-append').autocomplete({
                    lookup: countriesArray,
                    appendTo: '#autocomplete-container'
                });
            });
        </script>
        <script src="js/custom.js"></script>


        <!-- select2 -->
        <script>
            $(document).ready(function () {
                $(".select2_single").select2({
                    placeholder: "Select a state",
                    allowClear: true
                });
                $(".select2_group").select2({});
                $(".select2_multiple").select2({
                    maximumSelectionLength: 4,
                    placeholder: "With Max Selection limit 4",
                    allowClear: true
                });
            });
        </script>
        <!-- /select2 -->
        <!-- input tags -->
        <script>
            function onAddTag(tag) {
                alert("Added a tag: " + tag);
            }

            function onRemoveTag(tag) {
                alert("Removed a tag: " + tag);
            }

            function onChangeTag(input, tag) {
                alert("Changed a tag: " + tag);
            }

            $(function () {
                $('#tags_1').tagsInput({
                    width: 'auto'
                });
            });
        </script>
        <!-- /input tags -->
        <!-- form validation -->
        <script type="text/javascript">
            $(document).ready(function () {
                $.listen('parsley:field:validate', function () {
                    validateFront();
                });
                $('#demo-form .btn').on('click', function () {
                    $('#demo-form').parsley().validate();
                    validateFront();
                });
                var validateFront = function () {
                    if (true === $('#demo-form').parsley().isValid()) {
                        $('.bs-callout-info').removeClass('hidden');
                        $('.bs-callout-warning').addClass('hidden');
                    } else {
                        $('.bs-callout-info').addClass('hidden');
                        $('.bs-callout-warning').removeClass('hidden');
                    }
                };
            });

            $(document).ready(function () {
                $.listen('parsley:field:validate', function () {
                    validateFront();
                });
                $('#demo-form2 .btn').on('click', function () {
                    $('#demo-form2').parsley().validate();
                    validateFront();
                });
                var validateFront = function () {
                    if (true === $('#demo-form2').parsley().isValid()) {
                        $('.bs-callout-info').removeClass('hidden');
                        $('.bs-callout-warning').addClass('hidden');
                    } else {
                        $('.bs-callout-info').addClass('hidden');
                        $('.bs-callout-warning').removeClass('hidden');
                    }
                };
            });
            try {
                hljs.initHighlightingOnLoad();
            } catch (err) {}
        </script>
        <!-- /form validation -->
        <!-- editor -->
        <script>
            $(document).ready(function () {
                $('.xcxc').click(function () {
                    $('#descr').val($('#editor').html());
                });
            });

            $(function () {
                function initToolbarBootstrapBindings() {
                    var fonts = ['Serif', 'Sans', 'Arial', 'Arial Black', 'Courier',
                'Courier New', 'Comic Sans MS', 'Helvetica', 'Impact', 'Lucida Grande', 'Lucida Sans', 'Tahoma', 'Times',
                'Times New Roman', 'Verdana'],
                        fontTarget = $('[title=Font]').siblings('.dropdown-menu');
                    $.each(fonts, function (idx, fontName) {
                        fontTarget.append($('<li><a data-edit="fontName ' + fontName + '" style="font-family:\'' + fontName + '\'">' + fontName + '</a></li>'));
                    });
                    $('a[title]').tooltip({
                        container: 'body'
                    });
                    $('.dropdown-menu input').click(function () {
                            return false;
                        })
                        .change(function () {
                            $(this).parent('.dropdown-menu').siblings('.dropdown-toggle').dropdown('toggle');
                        })
                        .keydown('esc', function () {
                            this.value = '';
                            $(this).change();
                        });

                    $('[data-role=magic-overlay]').each(function () {
                        var overlay = $(this),
                            target = $(overlay.data('target'));
                        overlay.css('opacity', 0).css('position', 'absolute').offset(target.offset()).width(target.outerWidth()).height(target.outerHeight());
                    });
                    if ("onwebkitspeechchange" in document.createElement("input")) {
                        var editorOffset = $('#editor').offset();
                        $('#voiceBtn').css('position', 'absolute').offset({
                            top: editorOffset.top,
                            left: editorOffset.left + $('#editor').innerWidth() - 35
                        });
                    } else {
                        $('#voiceBtn').hide();
                    }
                };

                function showErrorAlert(reason, detail) {
                    var msg = '';
                    if (reason === 'unsupported-file-type') {
                        msg = "Unsupported format " + detail;
                    } else {
                        console.log("error uploading file", reason, detail);
                    }
                    $('<div class="alert"> <button type="button" class="close" data-dismiss="alert">&times;</button>' +
                        '<strong>File upload error</strong> ' + msg + ' </div>').prependTo('#alerts');
                };
                initToolbarBootstrapBindings();
                $('#editor').wysiwyg({
                    fileUploadError: showErrorAlert
                });
                window.prettyPrint && prettyPrint();
            });
        </script>
        <script type="text/javascript">
			$(document).ready(function () {
				$('#birthday').daterangepicker({
					format: 'DD/MM/YYYY',
					singleDatePicker: true,
					calender_style: "picker_4"
				}, function (start, end, label) {
					console.log(start.toISOString(), end.toISOString(), label);
				});
				$('#formIzin').on('submit', function(e){
					var jamawal = parseInt($('#jamawal').val());
					var menitawal = parseInt($('#menitawal').val());
					var jamakhir = parseInt($('#jamakhir').val());
					var menitakhir = parseInt($('#menitakhir').val());
					
					if(jamawal > jamakhir)
					{
						$('#noticejam').html('<br /><b>Periksa kembali jam pengajuan Anda</b>');
						e.preventDefault();
					}
					else if(jamawal == jamakhir && menitawal > menitakhir)
					{
						$('#noticejam').html('<br /><b>Periksa kembali menit pengajuan Anda</b>');
						e.preventDefault();
					}
					else
					{
						return;
					}
				});
			});
		</script>
        <!-- /editor -->
EOF;

	write($title, $body, $stylebody, $addcssjs);
	
?>