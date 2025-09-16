<?php

// require_once "Mail.php";
    // require 'vendor/autoload.php'; // Removed - vendor directory deleted
    // use PHPMailer\PHPMailer\PHPMailer; // Removed - using custom PHPMailer class
    include('class/phpmailer.php'); // Use custom PHPMailer class

	include('includes/system.php');
    
    $title = 'Izin & Cuti Daring - Universitas Ma Chung';
    $stylebody = 'class="nav-md"';
    
    $addcssjs = '<!-- editor -->
    <link href="http://netdna.bootstrapcdn.com/font-awesome/3.0.2/css/font-awesome.css" rel="stylesheet">
    <link href="css/editor/external/google-code-prettify/prettify.css" rel="stylesheet">
    <link href="css/editor/index.css" rel="stylesheet">
    <!-- select2 -->
    <link href="css/select/select2.min.css" rel="stylesheet">
    <!-- switchery -->
    <link rel="stylesheet" href="css/switchery/switchery.min.css" />
    <!-- daterangepicker -->
    <link rel="stylesheet" type="text/css" href="css/daterangepicker/daterangepicker.css" />';
    
    $sidebar = get_sidebar();
    $topmenu = get_topmenu();
    $rightprofil = get_rightprofil();
	$loadapproval = load_approval();
	$content = '';
	
	// Get current period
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
	
	if ($nip==0 || $nip=='') {
		header('Location: index.php');
		die('Login required');
	}   
    $act = isset($_GET['act']) ? $_GET['act'] : '';
    $id = isset($_GET['id']) ? $_GET['id'] : '';
	$submit = isset($_POST['submit']) ? $_POST['submit'] : '';
	
	$disabledsampai = '';
	
	$tanggalizin = date('d/m/Y');
	$sampai = '';
	$keterangan = '';
	$kategori_cuti = '';
	
	if($act == 'edit') { // Edit leave period by id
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
        $kategori_cuti = isset($value['kategori_cuti']) ? $value['kategori_cuti'] : '';
    }
	elseif($act == 'cancel') {
		$insert = "DELETE FROM izin WHERE id = $id";
		
		if($con->query($insert) === true){
			$content = 'Ijin Anda sudah dibatalkan';
		}
	}
	
	
		
	// Special leave categories
	$kategori_cuti_options = [
	    '1' => 'Meninggalnya suami atau istri atau anak kandung/tiri/angkat.',
	    '2' => 'Meninggalnya orang tua atau mertua atau kakek/nenek.',
	    '3' => 'Meninggalnya saudara kandung atau ipar.',
	    '4' => 'Merawat anak kandung atau anak angkat, suami/istri yang sakit menurut keterangan dokter.',
	    '5' => 'Melaksanakan pertunangan.',
	    '6' => 'Melaksanakan pemikahan.',
	    '7' => 'Menikahkan anak kandung/anak angkat.',
	    '8' => 'Menghadiri pemikahan saudara kandung.'
	];
	
	// Build the radio buttons for special leave categories
	$kategori_cuti_html = '<div class="form-group">
	    <label class="col-md-12 col-sm-12 col-xs-12 control-label">Kategori Cuti Khusus:</label>
	    <div class="col-md-12 col-sm-12 col-xs-12">';
	    
	foreach($kategori_cuti_options as $key => $value) {
	    $checked = ($kategori_cuti == $key) ? 'checked' : '';
	    $kategori_cuti_html .= '
	        <div class="radio">
	            <label>
	                <input type="radio" name="kategori_cuti" value="'.$key.'" '.$checked.' required> '.$value.'
	            </label>
	        </div>';
	}
	
	$kategori_cuti_html .= '</div></div>';
	
	$formcuti = '<input type="hidden" name="id" value="'.$id.'" />
	<fieldset>
	<label class="col-md-3 col-sm-3 col-xs-12 control-label">Tanggal :</label>
		<div class="control-group">
			<div class="controls">
				<div class="col-md-6 xdisplay_inputx form-group">
					<input name="tglcuti" id="single_cal1" type="text" class="form-control" value="'.$tanggalizin.'">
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
	
	'.$kategori_cuti_html.'
	
	<div id="noticetanggal"></div>
	
	<!-- keterangan -->
	<label class="col-md-3 col-sm-3 col-xs-12 control-label">Keterangan:</label>
	<textarea id="message" required="required" class="form-control" name="keterangan" data-parsley-trigger="keyup" data-parsley-minlength="20" data-parsley-maxlength="100" data-parsley-minlength-message="Come on! You need to enter at least a 20 caracters long comment.." data-parsley-validation-threshold="10" data-parsley-id="6093">'.$keterangan.'</textarea>
	<div class="col-md-12 col-sm-3 col-xs-12">
	<div class="ln_solid"></div>
	</div>';
	
	if($submit)
    {
        $id = $_POST['id'];
        $ijin = $_POST['tglcuti'] ? $_POST['tglcuti'] : date('d/m/Y');
        $sampai = $_POST['sampai'] ? $_POST['sampai'] : $ijin;
        $keterangan = $_POST['keterangan'];
        $kategori_cuti = isset($_POST['kategori_cuti']) ? $_POST['kategori_cuti'] : '';
    
        // Get approval info
        $date = date("Y-m-d");
        
        $sql = mysqli_query($con, "SELECT * FROM approval WHERE nip='$NIP'");
        if(mysqli_num_rows($sql) >= 1){
            $val = mysqli_fetch_array($sql);
            $app1 = $val['approvedby1'];
            $app2 = $val['approvedby2'];
        }
        
        $sql = mysqli_query($con, "SELECT namalengkap, email FROM employee WHERE nip='$app1'");
        if(mysqli_num_rows($sql) == 1){
            $val = mysqli_fetch_array($sql);
            $namaapp1 = $val['namalengkap'];
            $emailapp1 = $val['email'];
        }
    
        $datecuti = $dateformat = substr($ijin, -4) . '-' . substr($ijin, 3, 2) . '-' . substr($ijin, 0, 2);
        $dateformatsampai = substr($sampai, -4) . '-' . substr($sampai, 3, 2) . '-' . substr($sampai, 0, 2);
        
        // Validasi format tanggal
        if (empty($dateformat) || empty($dateformatsampai) || 
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateformat) || 
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateformatsampai)) {
            
            $content .= "<span class='text-danger'><b>Format tanggal tidak valid. Silahkan periksa kembali.</b></span><br />";
        } 
        else {
            // Pastikan date_create() menghasilkan objek DateTime yang valid
            $date1 = date_create($dateformat);
            $date2 = date_create($dateformatsampai);
            
            if ($date1 === false || $date2 === false) {
                $content .= "<span class='text-danger'><b>Tanggal yang dimasukkan tidak valid. Silahkan periksa kembali.</b></span><br />";
                $daycount = 0;
            } else {
                // Sekarang aman untuk menggunakan date_diff()
                $daycount = (int)date_diff($date1, $date2)->format("%a") + 1;
                
                // Check for date conflicts
                $cek = mysqli_query($con, "SELECT tanggalizin FROM izin WHERE tanggalizin >= '$gperiode_awal' AND tanggalizin <= '$gperiode_akhir' AND nip='$nip' AND isapprove = 2");
                $stacktanggal = array();
                
                if(mysqli_num_rows($cek) > 0){
                    while($value = mysqli_fetch_assoc($cek))
                    {
                        $stacktanggal[] = $value['tanggalizin'];
                    }
                }
                
                $double = 0;
                $currentDatecuti = $dateformat; // Simpan nilai awal $dateformat
                
                if($daycount > 0)
                {
                    for($a = 0; $a < $daycount; $a++)
                    {
                        if(in_array($currentDatecuti, $stacktanggal))
                        {
                            $double++;
                        }
                        
                        $currentDatecuti = date('Y-m-d', strtotime($currentDatecuti . ' +1 day'));
                    }
                }
                
                $datecuti = $dateformat; // Reset $datecuti ke nilai awal
                
                if($double == 0)
                {
                    $succeed = 0;
                    if($daycount > 0)
                    {
                        for($a = 0; $a < $daycount; $a++)
                        {
                            // Check if kategori_cuti column exists
                            $column_check = mysqli_query($con, "SHOW COLUMNS FROM izin LIKE 'kategori_cuti'");
                            $column_exists = mysqli_num_rows($column_check) > 0;
                            
                            // Add kategori_cuti column if it doesn't exist
                            if (!$column_exists) {
                                mysqli_query($con, "ALTER TABLE izin ADD COLUMN kategori_cuti VARCHAR(10) NULL");
                            }
                            
                            if($id == '')
                            {
                                $keterangan2 = mysqli_real_escape_string($con, $keterangan);
                                $insert = "INSERT INTO izin (nip, tanggalpengajuan, tanggalizin, jamawal, jamakhir, keterangan,
                                isapprove, approvedby, tglapprove, linksurattugas, cuti, jenis, waktuijin, kategori_cuti) VALUES 
                                ('$NIP', '$date', '$datecuti', '08:00:00', '16:00:00', '$keterangan2',
                                0, '$app1', NULL, '', 0, 5, 480, '$kategori_cuti')";
                            }
                            else
                            {
                                $keterangan2 = mysqli_real_escape_string($con, $keterangan);
                                $insert = "UPDATE izin SET
                                    tanggalpengajuan = '$date',
                                    tanggalizin = '$datecuti',
                                    keterangan = '$keterangan2'";
                                
                                // Only add kategori_cuti if column exists
                                if ($column_exists) {
                                    $insert .= ", kategori_cuti = '$kategori_cuti'";
                                }
                                
                                $insert .= " WHERE id = $id";
                            }
                        
                            if($con->query($insert) === true){
                                $succeed++;
                                $datecuti = date('Y-m-d', strtotime($datecuti . ' +1 day'));
                            }
                        }
                    }
                    
                    if($succeed > 0){
                        $content .= "Cuti Anda telah diajukan<br>";
                        
                        // Get category text for email
                        $kategori_text = isset($kategori_cuti_options[$kategori_cuti]) ? $kategori_cuti_options[$kategori_cuti] : '';
                        
                        $from = "Aplikasi Cuti <cuti@machung.ac.id>";
                        $to = $emailapp1;
                        $subject = 'Pengajuan Cuti ' . $namalengkap;
                        $body = "Yth. " . $namaapp1 .",<br>
                            
                            ".
                            $namalengkap ." mengajukan cuti KHUSUS pada:<br>
                            
                            Tanggal: " . date('d F Y', strtotime($dateformat)) .
                            (($daycount > 1) ? "
                            Sampai dengan: " . date('d F Y', strtotime($dateformatsampai)) : '')."<br>
                            Kategori: " . $kategori_text . "<br>
                            Keterangan: ". $keterangan ."<br>
                            
                            Silahkan memberikan approval Anda melalui <a href='https://cutiumc.site'>aplikasi cuti</a>.<br>
                            <br>
                            Terima kasih,<br>
                            Admin Aplikasi Cuti UMC";
        
                        // Send email using PHPMailer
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
                        $mail->addAddress($to, $namaapp1);
                        $mail->Subject = $subject;
                        $mail->IsHTML(true);
                        $mail->Body = $body;
                            
                        if (!$mail->send()) {
                            echo 'Mailer Error: ' . $mail->ErrorInfo;
                        }
                    }
                    else{
                        $content .= "<span class='text-danger'><b>Data tidak berhasil disimpan.</b></span><br />";
                    }
                }
                else
                {
                    $content .= "<span class='text-danger'><b>Tanggal yang Anda ajukan berbenturan dengan cuti/izin Anda yang lain.<br />Silahkan cek lagi history cuti/izin Anda.</b></span><br />";
                }
            }
        }
    }
	

    // List of special leaves
	$listcuti = '';
    
    // Check if kategori_cuti column exists
    $column_check = mysqli_query($con, "SHOW COLUMNS FROM izin LIKE 'kategori_cuti'");
    $column_exists = mysqli_num_rows($column_check) > 0;
    
    if ($column_exists) {
        $result = mysqli_query($con, "SELECT i.*, k.value as kategori_text 
                                  FROM izin i 
                                  LEFT JOIN (
                                      SELECT '1' as id, 'Meninggalnya suami/istri/anak' as value
                                      UNION SELECT '2', 'Meninggalnya orang tua/mertua/kakek/nenek'
                                      UNION SELECT '3', 'Meninggalnya saudara kandung/ipar'
                                      UNION SELECT '4', 'Merawat keluarga sakit'
                                      UNION SELECT '5', 'Pertunangan'
                                      UNION SELECT '6', 'Pernikahan'
                                      UNION SELECT '7', 'Menikahkan anak'
                                      UNION SELECT '8', 'Menghadiri pernikahan saudara'
                                  ) k ON i.kategori_cuti = k.id
                                  WHERE tanggalizin >= '$gperiode_awal' 
                                  AND tanggalizin <= '$gperiode_akhir' 
                                  AND nip = '$NIP' 
                                  AND jenis = 5 
                                  ORDER BY id ASC");
    } else {
        // Fallback if kategori_cuti doesn't exist
        $result = mysqli_query($con, "SELECT * FROM izin
                                  WHERE tanggalizin >= '$gperiode_awal' 
                                  AND tanggalizin <= '$gperiode_akhir' 
                                  AND nip = '$NIP' 
                                  AND jenis = 5 
                                  ORDER BY id ASC");
    }
	$no = 1;
	if(mysqli_num_rows($result) > 0){
        while($value = mysqli_fetch_assoc($result))
        {
            $kategori_display = isset($value['kategori_text']) ? $value['kategori_text'] : 'Cuti Khusus';
            
            $listcuti .= '<tr style="border-bottom:1px solid #ccc;">
                                <td>'.$no.'</td>
                                <td>'.date('d/m/Y', strtotime($value['tanggalizin'])).'</td>
                                <td>'.$kategori_display.'</td>
                                <td>'.$value['keterangan'].'</td>
                                <td>'.($value['isapprove'] == 0 ? '<span>waiting</span>' : ($value['isapprove'] == 1 ? '<span class="text-success">approved</span>' : '<span class="text-danger">disapproved</span>')).'</td>
                                <td>'.($value['isapprove'] == 0 ? '<a href="?act=edit&id='.$value['id'].'"><span class="fa fa-pencil" title="Edit"></span></a> | <a href="?act=cancel&id='.$value['id'].'"><span class="fa fa-trash" title="Delete"></span></a>' : '').'</td>
                            </tr>';
			$no++;
        }
    }
	
	$body = <<<EOF
    <div class="container body">
        <div class="main_container">
            <div class="col-md-3 left_col">
                <div class="left_col scroll-view">
					$sidebar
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
					<h2>Pengajuan Cuti Khusus</h2>
					<table class="display">
						<thead>
							<tr>
								<th width="20px">No</th>
								<th width="70px">Pengajuan</th>
								<th width="150px">Kategori</th>
								<th width="200px">Keterangan</th>
								<th width="80px">Status</th>
								<th width="30px">Action</th>
							</tr>
						</thead>
						<tbody>
							$listcuti
						</tbody>
					</table>
				</div>
                <div class="">
                    <div class="row">
                        <!-- form izin -->
   						 <div class="col-md-6 col-sm-12 col-xs-12">
    					   <div class="x_panel">
        <div class="x_title">
            <h2>Form Cuti Khusus<small></small></h2>
            <ul class="nav navbar-right panel_toolbox">
                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                </li>
            </ul>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            
			<div class="">
				<div class="row">
					<!-- form izin -->
					<form method="POST" action="actionleavesp.php" id="formcuti">
						<h5>Periode: 
					   
						$periode
						
						</h5>
						$formcuti
						<div class="col-md-12 col-sm-3 col-xs-12">
						<div class="ln_solid"></div>
						</div>          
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
			
						<input class="btn btn-primary" type="submit" name="submit" value="PROSES">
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

        <script src="js/bootstrap.min.js"></script>
        <script src="js/nicescroll/jquery.nicescroll.min.js"></script>
        <script src="js/icheck/icheck.min.js"></script>
        <!-- Moment.js is required for daterangepicker -->
        <script type="text/javascript" src="js/moment.min2.js"></script>
        <script type="text/javascript" src="js/datepicker/daterangepicker.js"></script>
        <script src="js/editor/bootstrap-wysiwyg.js"></script>
        <script src="js/parsley/parsley.min.js"></script>
        <script src="js/custom.js"></script>
        
<script type="text/javascript">
        $(document).ready(function () {
            $('#single_cal1').daterangepicker({
				locale: {
                    format: 'DD/MM/YYYY'
                },
                singleDatePicker: true,
                showDropdowns: true,
                autoApply: true
            }, function (start, end, label) {
                console.log(start.toISOString(), end.toISOString(), label);
            });
			$('#single_cal2').daterangepicker({
				locale: {
                    format: 'DD/MM/YYYY'
                },
                singleDatePicker: true,
                showDropdowns: true,
                autoApply: true
            }, function (start, end, label) {
                console.log(start.toISOString(), end.toISOString(), label);
            });
			
			$('#formcuti').on('submit', function(e){
				var awal = $('#single_cal1').val();
				var akhir = $('#single_cal2').val();
				
				if(akhir)
				{
					var tanggalawal = new Date(awal.substring(6,10),awal.substring(3,5),awal.substring(0,2));
					var tanggalakhir = new Date(akhir.substring(6,10),akhir.substring(3,5),akhir.substring(0,2));
					
					if(tanggalawal.getTime() > tanggalakhir.getTime())
					{
						$('#noticetanggal').html('<b class="text-danger">Periksa kembali tanggal pengajuan Anda</b><br /><br />');
						e.preventDefault();
					}
				}
				
				// Validate category selection
				if (!$('input[name="kategori_cuti"]:checked').val()) {
					$('#noticetanggal').html('<b class="text-danger">Silahkan pilih kategori cuti khusus</b><br /><br />');
					e.preventDefault();
				}
			});
			
			// Update date range based on selected category
			$('input[name="kategori_cuti"]').change(function() {
				var kategori = $(this).val();
				var startDate = $('#single_cal1').val();
				var date = new Date(startDate.substring(6,10), startDate.substring(3,5)-1, startDate.substring(0,2));
				var endDate;
				
				switch(kategori) {
					case '1': // 6 days
						endDate = new Date(date);
						endDate.setDate(date.getDate() + 5);
						break;
					case '2': // 3 days
					case '3': // 3 days
					case '7': // 3 days
						endDate = new Date(date);
						endDate.setDate(date.getDate() + 2);
						break;
					case '4': // 5 days
						endDate = new Date(date);
						endDate.setDate(date.getDate() + 4);
						break;
					case '5': // 2 days
					case '8': // 2 days
						endDate = new Date(date);
						endDate.setDate(date.getDate() + 1);
						break;
					case '6': // 5 days
						endDate = new Date(date);
						endDate.setDate(date.getDate() + 4);
						break;
					default:
						endDate = date;
				}
				
				var dd = String(endDate.getDate()).padStart(2, '0');
				var mm = String(endDate.getMonth() + 1).padStart(2, '0');
				var yyyy = endDate.getFullYear();
				
				$('#single_cal2').val(dd + '/' + mm + '/' + yyyy);
			});
        });
    </script>
EOF;

	write($title, $body, $stylebody, $addcssjs);
	
?>