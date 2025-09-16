<?php
    define ("__DIR__","../");
	
	function write($title = '', $body = '', $stylebody = '', $addcssjs = '')
    {
        $content = file_get_contents( 'main.html');
        
        $content = str_replace('{TITLE}', $title, $content);
        $content = str_replace('{ADDCSSJS}', $addcssjs, $content);
        $content = str_replace('{STYLEBODY}', $stylebody, $content);
        $content = str_replace('{BODY}', $body, $content);
        
        echo $content;
    }
    
    function strmonth($month)
    {
        switch ($month)
            {
                case 1: $bulan = "Januari"; break;
                case 2: $bulan = "Februari"; break;
                case 3: $bulan = "Maret"; break;
                case 4: $bulan = "April"; break;
                case 5: $bulan = "Mei"; break;
                case 6: $bulan = "Juni"; break;
                case 7: $bulan = "Juli"; break;
                case 8: $bulan = "Agustus"; break;
                case 9: $bulan = "September"; break;
                case 10: $bulan = "Oktober"; break;
                case 11: $bulan = "November"; break;
                case 12: $bulan = "Desember"; break;
        }
            
        return $bulan;
    }
    
    function get_sidebar()
    {
        global $namalengkap, $foto, $priviledge;
        
        date_default_timezone_set('Asia/Bangkok');
	
        $info = getdate();
        $date = $info['mday'];
        $month = $info['mon'];
        $year = $info['year'];
        $bulan = strmonth($month);
    
        $tanggal= $date.' '.$bulan.' '.$year;
        
        $approval = $periodecuti = $history = '';
        switch ($priviledge)
        {
            case 0:
                {
                    $history = '<li><a href="quickhistory.php"><i class="fa fa-clock-o" ></i> Histori Cepat </a></li>';
                }
                break;
			case 1:
                {
                    $approval = '<li><a href="actionapproval.php"><i class="fa fa-check" ></i> Persetujuan </a></li>';
					$history = '<li><a href="quickhistory.php"><i class="fa fa-clock-o" ></i> Histori Cepat </a></li>';
                }
                break;
            case 2:
                {
                    //$approval = '<li><a href="actionapproval.php"><i class="fa fa-check" ></i> Persetujuan </a></li>';
                    $periodecuti = '<li><a href="leaveperiode.php">Periode Cuti </a></li>';
                    $history = '<li><a href="quickhistory.php"><i class="fa fa-clock-o" ></i> Histori Cepat </a></li>
					<li><a href="history.php"><i class="fa fa-file-text" ></i> Histori Lengkap </a></li>';
                }
                break;
        }
            
        $sidebar = file_get_contents(__DIR__ . '/../templates/sidebar.html');
	
        $sidebar = str_replace('{TANGGAL}', $tanggal, $sidebar);
        $sidebar = str_replace('{FOTO}', $foto, $sidebar);
        $sidebar = str_replace('{NAMALENGKAP}', $namalengkap, $sidebar);
        $sidebar = str_replace('{APPROVAL}', $approval, $sidebar);
        $sidebar = str_replace('{PERIODECUTI}', $periodecuti, $sidebar);
        $sidebar = str_replace('{HISTORY}', $history, $sidebar);
        
        return $sidebar;
        
    }
    
    function get_topmenu()
    {
        global $namalengkap, $foto;
        
        $topmenu = file_get_contents(__DIR__ . '/../templates/topmenu.html');
	
        $topmenu = str_replace('{FOTO}', $foto, $topmenu);
        $topmenu = str_replace('{NAMALENGKAP}', $namalengkap, $topmenu);
        
        return $topmenu;
        
    }
    
    function get_loadnews()
    {
        $loadnews = file_get_contents(__DIR__ . '/../templates/loadnews.html');
        
        $loadnews = str_replace('{RIGHTNEWS}', get_rightnews(), $loadnews);
        $loadnews = str_replace('{RIGHTPROFIL}', get_rightprofil(), $loadnews);
        
        return $loadnews;
    }
    
    function get_rightnews()
    {
        $rightnews = file_get_contents(__DIR__ . '/../templates/rightnews.html');
		
		$rightnews = str_replace('{HISTORYCUTIIJIN}', get_historycutiijin(), $rightnews);
	
        return $rightnews;
        
    }
    
    function get_rightprofil()
    {
        global $namalengkap, $NIP, $posisi, $departemen;
        
        $rightprofil = file_get_contents(__DIR__ . '/../templates/rightprofil.html');
	
        $rightprofil = str_replace('{NIP}', $NIP, $rightprofil);
        $rightprofil = str_replace('{NAMALENGKAP}', $namalengkap, $rightprofil);
        $rightprofil = str_replace('{POSISI}', $posisi, $rightprofil);
        $rightprofil = str_replace('{DEPARTEMEN}', $departemen, $rightprofil);
        
        return $rightprofil;
        
    }
	
	
	
	
	function get_historycutiijin()
	{
		global $con, $NIP, $gperiode_awal, $gperiode_akhir;
		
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
		
		//menghitung sisa cuti
		$b = mysqli_query($con,"SELECT sisacuti FROM employee WHERE nip='$NIP'");
		if(mysqli_num_rows($b) == 1)
		{
			$get = mysqli_fetch_array($b);
			$sisa = $get['sisacuti'];
		}
		
		$a = mysqli_query($con,"SELECT * FROM izin WHERE tanggalizin >= '$gperiode_awal' AND tanggalizin <= '$gperiode_akhir' AND nip='$NIP'");
	   
		$content = $sisacuti = '';
		$no = 1;
		while($info = mysqli_fetch_array($a))
		{
			if($no < 6) //set the number of list to display
			{
				$date=date_create($info['tanggalizin']);
				$jamawal = date_format(date_create($info['jamawal']),'H:i'); 
				$jamakhir = date_format(date_create($info['jamakhir']),'H:i');
				
				switch($info['jenis'])
				{
					case 1:
						$jenis = '[izin] tugas';
						break;
					case 2:
						$jenis = '[izin] sakit';
						break;
					case 3:
						$jenis = '[izin] absen';
						break;
					case 4:
						$jenis = '[cuti] umum';
						break;
					case 6:
						$jenis = '[izin] cuti habis/tidak memiliki cuti';
						break;
					default:
						$jenis = '[cuti] khusus';
				}
				
				$content .= '<tr>
					<td width="30px">'.$no.'</td>
					<td width ="200px">'.date_format($date,'d-m-Y').'<br />'.$jamawal.' - '.$jamakhir.'</td>
					<td width ="120px">'.$jenis.'</td>
					<td width ="100px">'.$info['keterangan'].'</td>
					<td width ="100px">'.($info['isapprove'] == 0 ? '<span>waiting</span>' : ($info['isapprove'] == 1 ? '<span class="text-success">approved</span>' : '<span class="text-danger">disapproved</span>')).'</td>
				</tr>';
			}
			$no++;
			
			if($info['isapprove'] == 1 && $info['cuti'] == 1)
			{
				$waktuijin = $info['waktuijin'];
				$sisa -= $waktuijin;
			}
		}
		if ($sisa<0) $sisa = 0;
		$menit = $sisa%(60*8); //sisa menit
		$jam = $menit/60;
		$jamkonv = (int)$jam; //sisa jam
		$hari = $sisa/(60*8);
		$harikonv = (int)$hari;
		$menitkonv = $menit % 60;
		$sisacuti .= "Sisa cuti Anda ".$harikonv." Hari ".$jamkonv." Jam ".$menitkonv." menit.<br><br />";
		
		
		$listcuti = '<div class="x_content" id="paging"><table class="table table-striped responsive-utilities jambo_table bulk_action">
                                        <thead>
                                            <tr class="headings">
                                                <th class="column-title" width="40px">No. </th>
                                                <th class="column-title" width="200px">Tanggal </th>
												<th class="column-title" width="120px">Jenis </th>
                                                <th class="column-title" width="350px">Keterangan </th>
                                                <th class="column-title" width="100px">Status </th>
											</tr>
										</thead>

                            			<tbody>
											'.$content.'
										</tbody>
                                    </table>
									<div class="my-navigation">
										<div class="simple-pagination-first"></div>
										<div class="simple-pagination-previous"></div>
										<div class="simple-pagination-page-numbers"></div>
										<div class="simple-pagination-next"></div>
										<div class="simple-pagination-last"></div>
									</div>
                                </div>';
		
		$history = '<h5>Periode: 
					   
						'.$periode.'
						
						</h5>
						'.$sisacuti.'
						
						<h6>Cuti/Ijin terakhir:</h6>
						
						'.$listcuti;
		
		return $history;
	}
    
	function get_name($app1) {
		global $con;
		$nama = '';
		$p = mysqli_query($con, "SELECT namalengkap FROM employee WHERE nip = '$app1' ");
            if(mysqli_num_rows($p) == 1){
                $data = mysqli_fetch_array($p);
                $nama = $data['namalengkap'];
            }
		return $nama;
	}
	
    function load_approval()
    {
        global $con;
        
        $nip = $_SESSION['NIP'];
        $q = mysqli_query($con, "SELECT a.*, b.approvedby1, b.approvedby2 FROM employee a, approval b WHERE a.nip = '$nip' AND a.nip = b.nip");
        
        /*$data = msqli_num_rows($q);
        for($i=0;$i<$data;$i++){
            $rec=$q->fetch_assoc();
            echo "<br>".$rec['namalengkap'];
        }*/
        
        if (mysqli_num_rows($q) == 1) { 
            $value = mysqli_fetch_array($q);
            $app1 = $value['approvedby1'];
            $app2 = $value['approvedby2'];
			$nama = $nama2 = '';
            
            $p = mysqli_query($con, "SELECT namalengkap, email FROM employee WHERE nip = '$app1' ");
            if(mysqli_num_rows($p) == 1){
                $data = mysqli_fetch_array($p);
                $nama = $data['namalengkap'] . " (" . $data['email'] . ")" ;
            }
           
            $q = mysqli_query($con,"SELECT namalengkap FROM employee WHERE nip = '$app2'");
            if(mysqli_num_rows($q) == 1){
                $data2 = mysqli_fetch_array($q);
                $nama2 = $data2['namalengkap'];
            }
          
            if($app2 == 'false'){
                return $nama;
            }
            else if($app2 != 'false'){
             return $nama.'<br>'.$nama2;
            }
        }
        
        return '';
    }
    
    function sent_mail($email, $subject, $body)
    {
        $mail = new PHPMailer;
    
        //$mail->SMTPDebug = 3;                               // Enable verbose debug output
        
        $mail->isSMTP();                                      // Set mailer to use SMTP
        $mail->Host = 'localhost';  // Specify main and backup SMTP servers
        $mail->Port = 25;                                    // TCP port to connect to
        
        $mail->addAddress($email);     // Add a recipient
        $mail->isHTML(true);                                  // Set email format to HTML
        
        $mail->Subject = $subject;
        $mail->Body    = $body;
        
        if(!$mail->send()) {
            echo 'Message could not be sent.';
            echo 'Mailer Error: ' . $mail->ErrorInfo;
        } else {
            //echo 'Message has been sent';
        }
        
        /*ini_set('SMTP', "localhost");
        ini_set('smtp_port', "25");
        
        $to = "me@vamili.com";
        $subject = "Test mail";
        $message = "Hello! This is a simple email message.";
        $from = "irma@kapanlagi.net";
        $headers = "From:" . $from;
        echo mail($to,$subject,$message,$headers);
        echo "Mail Sent.";*/
    }
	
	function check_time_overlap($from, $to, $from_compare, $to_compare)
	{
	
		$from = strtotime($from);
		$to = strtotime($to);
		$from_compare = strtotime($from_compare);
		$to_compare = strtotime($to_compare);
		
		/*$another_meeting = ($from >= $from_compare && $from <= $to_compare) ||
                   ($from_compare >= $from && $from_compare <= $to);
		
		return $another_meeting;
		*/
		$intersect = min($to, $to_compare) - max($from, $from_compare);
		if ( $intersect < 0 ) $intersect = 0;
		$overlap = $intersect / 3600;
		
		if ( $overlap <= 0 )
		{
			return false;
		}
		else
		{
			return true;
		}
	}
	
	function get_allow_cuti($con, $gperiode_awal, $gperiode_akhir, $NIP, $menit) //fungsi cek sisa cuti
	{
		//menghitung sisa cuti
		$b = mysqli_query($con,"SELECT sisacuti FROM employee WHERE nip='$NIP'");
		if(mysqli_num_rows($b) == 1)
		{
			$get = mysqli_fetch_array($b);
			$sisa = $get['sisacuti'];
		}
		
		$a = mysqli_query($con,"SELECT * FROM izin WHERE tanggalizin >= '$gperiode_awal' AND tanggalizin <= '$gperiode_akhir' AND nip='$NIP'");
		
		while($info = mysqli_fetch_array($a))
		{
			if($info['isapprove'] == 1 && $info['cuti'] == 1)
			{
				$waktuijin = $info['waktuijin'];
				$sisa -= $waktuijin;
			}
		}
		
		if(($sisa - $menit) >= 0)
			return true;
		else
			return false;
	}
?>