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
	$content = '';
	
	$p = mysqli_query($con, "SELECT max(id) as maximal FROM periode");
	if(mysqli_num_rows($p) == 1){
		$max = mysqli_fetch_array($p);
		$value = $max['maximal'];
	}

	$q = mysqli_query($con, "SELECT * FROM periode WHERE id='$value'");
	if(mysqli_num_rows($q) == 1){
		$periode = mysqli_fetch_array($q);
		$awal = $periode['awal'];
		$akhir = $periode['akhir'];
	}
	$date_awal = date('d F Y', strtotime($awal));
	$date_akhir = date('d F Y', strtotime($akhir));
	$periode = $date_awal." - ".$date_akhir;
	
	$nip = $_SESSION['NIP'];
	
	    if ($NIP==0 || $NIP=='') {
		header('Location: index.php');
		die('Login required');
	}
    $act = isset($_GET['act']) ? $_GET['act'] : '';
    $id = isset($_GET['id']) ? $_GET['id'] : '';
	$submit = isset($_POST['submit']) ? $_POST['submit'] : '';
	
	//menghitung sisa cuti
	/*$b = mysqli_query($con,"SELECT sisacuti FROM employee WHERE nip='$nip'");
	if(mysqli_num_rows($b) == 1)
	{
		$get = mysqli_fetch_array($b);
		$sisa = $get['sisacuti'];
	}
	
	$a = mysqli_query($con,"SELECT * FROM izin WHERE tanggalizin >= '$gperiode_awal' AND tanggalizin <= '$gperiode_akhir' AND nip='$nip' AND isapprove=1 AND cuti = 1");
    */
	$sisacuti = get_sisacuti();
	$sisa = get_sisacutiint();
	$no = 0;
	/* while($info = mysqli_fetch_array($a))
	{
		$waktuijin = $info['waktuijin'];
		$sisa -= $waktuijin;
		//$sisacuti .= $no.". Anda Ijin Pada Tanggal ".$format." Waktu ".$konv3." Jam ".$konv." Menit "."<br>";
	}
	$menit = $sisa%(60*8); //sisa menit
	$jam = $menit/60;
	$jamkonv = (int)$jam; //sisa jam
	$hari = $sisa/(60*8);
	$harikonv = (int)$hari;
	$sisacuti .= "Sisa Cuti Anda ".$harikonv." Hari ".$jamkonv." Jam<br><br />";
	*/
	
	$disabledizin = $disabledsampai = ($sisa >= 480 ? '' : 'disabled');
	
	$tanggalizin = date('d/m/Y');
	$sampai = '';
	$keterangan = '';
	
	if($act == 'edit') //edit periode cuti by id
    {
		$disabledizin = '';
        $disabledsampai = 'disabled';
		$result = mysqli_query($con,"SELECT * FROM izin WHERE id = $id");
        if(mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_array($result);
            foreach($value as $k => $v)
            {
                $$k = $v;
            }
        }
        $tanggalizin = date('d/m/Y', strtotime($tanggalizin));
    }
	elseif($act == 'cancel')
	{
		$insert = "DELETE FROM izin WHERE id = $id";
					//echo $insert;
		
		if($con->query($insert) === true){
			$content = 'Cuti Anda sudah dibatalkan.';

		}
		$id = '';
	}
	

	
	$formcuti = '';
	
	$formcuti = '<input type="hidden" name="id" value="'.$id.'" />
	<fieldset>
	<label class="col-md-3 col-sm-3 col-xs-12 control-label">Tanggal :</label>
		<div class="control-group">
			<div class="controls">
				<div class="col-md-6 xdisplay_inputx form-group">
					<input name="tglcuti" id="single_cal1" type="text" class="form-control" value="'.$tanggalizin.'" '.$disabledizin.'>

				</div>
			</div>
		</div>
	</fieldset>
	<fieldset>
	<label class="col-md-3 col-sm-3 col-xs-12 control-label">Sampai :</label>
		<div class="control-group">
			<div class="controls">
				<div class="col-md-6 xdisplay_inputx form-group">
					<input name="sampai" id="single_cal2" type="text" class="form-control" value="'.$sampai.'" '.$disabledsampai.'>

				</div>
			</div>
		</div>
	</fieldset>
	<!-- tanggal -->
	
	<!-- notice tanggal -->
	<div class="clearfix"></div>
	<div id="noticetanggal" class="text-danger col-md-12 col-sm-3 col-xs-12"></div>
    
	<!-- keterangan -->
	<label class="col-md-3 col-sm-3 col-xs-12 control-label">Keterangan:</label>
	<textarea id="message" required="required" class="form-control" name="keterangan" data-parsley-trigger="keyup" data-parsley-minlength="20" data-parsley-maxlength="100" data-parsley-minlength-message="Come on! You need to enter at least a 20 caracters long comment.." data-parsley-validation-threshold="10" data-parsley-id="6093" '.$disabledizin.'>'.$keterangan.'</textarea>
	<div class="col-md-12 col-sm-3 col-xs-12">
	<div class="ln_solid"></div>
	</div>    ';
	
	if($submit)
    {
		$id = $_POST['id'];
		$ijin = $_POST['tglcuti'] ? $_POST['tglcuti'] : date('d/m/Y');
		$sampai = $_POST['sampai'] ? $_POST['sampai'] : $ijin;
        $keterangan = $_POST['keterangan'];
    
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
    
        $datecuti = $dateformat = substr($ijin, -4) . '-' . substr($ijin, 3, 2) . '-' . substr($ijin, 0, 2);
		
		$dateformatsampai = substr($sampai, -4) . '-' . substr($sampai, 3, 2) . '-' . substr($sampai, 0, 2);
		
		$date1=date_create($dateformat);
		$date2=date_create($dateformatsampai);


		$daycount=(int)date_diff($date1,$date2)->format("%a") + 1;
		//$diff = $dateformatsampai->diff($datecuti)->format("%a") + 1;
		
		$availability = 1;
		$sisacutiakhir = $sisa - ($daycount * 8 * 60);
		
		//cek double date
		$cek = mysqli_query($con,"SELECT tanggalizin FROM izin 
		WHERE tanggalizin >= '$gperiode_awal' AND tanggalizin <= '$gperiode_akhir' 
		AND nip='$nip' AND isapprove < 2");
		$stacktanggal = array();
		
		if(mysqli_num_rows($cek) > 0){
			while($value = mysqli_fetch_assoc($cek))
			{
				$stacktanggal[] = $value['tanggalizin'];
			}
		}
		
		$double = 0;
		if($sisacutiakhir >= 0)
		{
			$succeed = 0;
			if($daycount > 0)
			{
				for($a = 0; $a < $daycount; $a++)
				{
					if(in_array($datecuti, $stacktanggal))
					{
						$double++;
					}
					
					$datecuti = date('Y-m-d', strtotime($datecuti . ' +1 day'));
				}
			}
		}
		
		$datecuti = substr($ijin, -4) . '-' . substr($ijin, 3, 2) . '-' . substr($ijin, 0, 2);
        
		if($double == 0)
		{
			if($sisacutiakhir >= 0)
			{
				$succeed = 0;
				if($daycount > 0)
				{
					for($a = 0; $a < $daycount; $a++)
					{
						if($id == '')
						{
							$keterangan2 = mysqli_real_escape_string($con, $keterangan);
							$insert = "INSERT INTO izin (nip,tanggalpengajuan,tanggalizin,jamawal,jamakhir,keterangan,isapprove,approvedby,tglapprove,linksurattugas,cuti,jenis,waktuijin) values 
							('$NIP','$date','$datecuti','08:00:00','16:00:00','$keterangan2',0,'$app1',NULL,'',1,4,480)";
							//echo "11".$insert;
						}
						else
						{
							$keterangan2 = mysqli_real_escape_string($con, $keterangan);
							$insert = "UPDATE izin SET
								tanggalpengajuan = '$date',
								tanggalizin = '$datecuti',
								keterangan = '$keterangan2'
								WHERE id = $id";
								//echo  "21".$insert;
						}
					
						if($con->query($insert) === true){
							$succeed++;
							$datecuti = date('Y-m-d', strtotime($datecuti . ' +1 day'));
						}
					}
				}
				
				if($succeed > 0){
					
					$content .= "Cuti Anda telah diajukan dan email notifikasi dikirim ke $loadapproval ($emailapp1)<br><br>";
					
					
					
$from = "Cuti UMC <cuti@machung.ac.id>";
$to = $emailapp1; //"Windra <windra.swastika@machung.ac.id>";
$subject = 'Pengajuan Cuti ' . $namalengkap;
$body = "Yth. " . $namaapp1 .",<br>
	<br>
	".
	$namalengkap ." mengajukan cuti pada:<br>
	
	Tanggal: " . date('d F Y', strtotime($dateformat)) .
	(($daycount > 1) ? "
	Sampai dengan: " . date('d F Y', strtotime($dateformatsampai)) : '')."<br>
	Keterangan: ". $keterangan ."<br>
	<br>
	Silahkan memberikan approval Anda melalui <a href='https://cutiumc.site'>aplikasi cuti</a>.<br>
	<br>
	Terima kasih,<br>
	Admin Aplikasi Cuti UMC <br>";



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
   //$mail->addReplyTo('cuti@machung.ac.id', 'Cuti UMC');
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
/*					$content .= "Cuti Anda telah diajukan<br>";
					
					//send mail approval
					$subject = 'Pengajuan Cuti ' . $namalengkap;
					$body = "Dear " . $namaapp1 .",
	
	".
	$namalengkap ." mengajukan cuti pada:
	
	Tanggal: " . date('d F Y', strtotime($dateformat)) .
	(($daycount > 1) ? "
	Sampai: " . date('d F Y', strtotime($dateformatsampai)) : '')."
	Keterangan: ". $keterangan ."
	
	Silahkan memberikan approval Anda segera pada aplikasi cuti.
	
	Terima kasih.";
		
					mail($emailapp1, $subject, $body); */
				}
				else{
					$content .= "<span class='text-danger'><b>data tidak berhasil disimpan.</b></span><br />";
				}
			}
			else
			{
				$content .= "<span class='text-danger'><b>Sisa cuti Anda tidak cukup untuk tanggal yang Anda ajukan.</b></span><br />";
			}
		}
		else
		{
			$content .= "<span class='text-danger'><b>Tanggal yang Anda ajukan berbenturan dengan cuti/izin Anda yang lain.<br />Silahkan cek lagi history cuti/izin Anda.</b></span><br />";
		}
    }
	
	//list cuti
	$listcuti = '';
    
    $result = mysqli_query($con,"SELECT * FROM izin WHERE tanggalizin >= '$gperiode_awal' AND tanggalizin <= '$gperiode_akhir' 
	AND nip = '$NIP' AND jenis = 4 AND isapprove<3 ORDER BY tanggalizin ASC");
	$no = 1;
	$tglm = "";
	$notglm = "";
	if(mysqli_num_rows($result) > 0){
        while($value = mysqli_fetch_assoc($result))
        {
			$a = date('d/m/Y', strtotime($value['tanggalizin']));
			$b = date('D', strtotime($value['tanggalizin']));
			
			
			if (($b == "Sat") || ($b == "Sun")) {
				$col= "red";
				$notglm = $notglm . $no . ", ";
				
			} else {
				$col="black";
				
			}
			if ($b == "Sat") 
				$a = "Sabtu, " . $a;
			if ($b == "Sun") 
				$a = "Minggu, " . $a;
			if ($b == "Mon") 
				$a = "Senin, " . $a;
			if ($b == "Tue") 
				$a = "Selasa, " . $a;
			if ($b == "Wed") 
				$a = "Rabu, " . $a;
			if ($b == "Thu") 
				$a = "Kamis, " . $a;
			if ($b == "Fri") 
				$a = "Jumat, " . $a;
			
            $listcuti .= '<tr style="border-bottom:1px solid #ccc; color:'.$col.';">
                                <td>'.$no.'</td>
                                <td>'.$a.'</td>
                                <td>'.$value['keterangan'].'</td>
                                <td>'.($value['isapprove'] == 0 ? '<span>waiting</span>' : ($value['isapprove'] == 1 ? '<span class="text-success">approved</span>' : '<span class="text-danger">disapproved</span>')).'</td>
                                <td>'.($value['isapprove'] == 0 ? '<a href="?act=edit&id='.$value['id'].'"><span class="fa fa-pencil" title="Edit"></span></a> | <a href="?act=cancel&id='.$value['id'].'"><span class="fa fa-trash" title="Delete"></span></a>' : '').'</td>
                            </tr>';
			$no++;
        }
    }
	
	if ($notglm != "") {
		substr($notglm, 0, -2);
		$tglm = '<p style="color:red;">No. ' . $notglm . ' hari Sabtu/Minggu</p>';
	}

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
				<!-- list cuti -->
				<div class="col-md-6 col-sm-12 col-xs-12">
					<h2>Pengajuan Cuti Umum</h2>
					<table class="display">
						<thead>
							<tr>
								<th width="20px">No</th>
								<th width="70px">Pengajuan</th>
								<th width="200px">Keterangan</th>
								<th width="80px">Status</th>
								<th width="30px">Action</th>
							</tr>
						</thead>
						<tbody>
							$listcuti
						</tbody>
					</table>
					$tglm
				</div>
                <div class="">
                    <div class="row">
                        <!-- form izin -->
   						 <div class="col-md-6 col-sm-12 col-xs-12">
    					   <div class="x_panel">
        <div class="x_title">
            <h2>Form Cuti Umum<small></small></h2>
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
            
			<div class="">
				<div class="row">
					<!-- form izin -->
					<form method="POST" action="actionleave.php" id="formcuti">
						<h5>Periode: 
					   
						$periode
						
						</h5>
						$sisacuti
						$formcuti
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
			
						<input class="btn btn-primary" type="submit" name="submit" value="PROSES" $disabledizin>
						<!-- Izin untuk -->                               
					</form>
					</div>
				</div>                      
			</div>  
				<!-- form izin -->
			</div>
           	</div>  
            </div> 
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
        <!-- /editor -->
<script type="text/javascript">
        $(document).ready(function () {
            $('#single_cal1').daterangepicker({
				format: 'DD/MM/YYYY',
                singleDatePicker: true,
                calender_style: "picker_1"
            }, function (start, end, label) {
                console.log(start.toISOString(), end.toISOString(), label);
            });
			
			$('#single_cal2').daterangepicker({
				format: 'DD/MM/YYYY',
                singleDatePicker: true,
                calender_style: "picker_1"
            }, function (start, end, label) {
                console.log(start.toISOString(), end.toISOString(), label);
            });
			
			$('#formcuti').on('submit', function(e){
				var awal = $('#single_cal1').val();
				var akhir = $('#single_cal2').val();
				
				//alert(awal + ' ' + akhir);
				
				if(akhir)
				{
					var tanggalawal = new Date(awal.substring(6,10),awal.substring(3,5),awal.substring(0,2));
					var tanggalakhir = new Date(akhir.substring(6,10),akhir.substring(3,5),akhir.substring(0,2));
					
					//alert(tanggalawal + ' ' + tanggalakhir);
					
					if(tanggalawal.getTime() > tanggalakhir.getTime())
					{
						$('#noticetanggal').html('<b>Periksa kembali tanggal pengajuan Anda</b><br /><br />');
						e.preventDefault();
					}
					else
					{
						return;
					}
				}
			});
        });
    </script>
EOF;

	write($title, $body, $stylebody, $addcssjs);
	
?>