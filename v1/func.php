<?php
function get_sisacutiint() {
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
						
			if($info['isapprove'] == 1 && $info['cuti'] == 1)
			{
				$waktuijin = $info['waktuijin'];
				$sisa -= $waktuijin;
			}
		}
		if ($sisa<0) $sisa=0;
		return $sisa;
}


function get_sisacutiint_nip($NIP) {
	global $con, $gperiode_awal, $gperiode_akhir;
		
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
						
			if($info['isapprove'] == 1 && $info['cuti'] == 1)
			{
				$waktuijin = $info['waktuijin'];
				$sisa -= $waktuijin;
			}
		}
		if ($sisa<0) $sisa=0;
		return $sisa;
}

function get_sisacuti() {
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
			
			if($info['isapprove'] == 1 && $info['cuti'] == 1)
			{
				$waktuijin = $info['waktuijin'];
				$sisa -= $waktuijin;
			}
		}
		if ($sisa<0) $sisa=0;
		$menit = $sisa%(60*8); //sisa menit
		$jam = $menit/60;
		$jamkonv = (int)$jam; //sisa jam
		$hari = $sisa/(60*8);
		$harikonv = (int)$hari;
		$menitkonv=$menit % 60;
		$sisacuti .= "Sisa Cuti Anda <b>".$harikonv." Hari ".$jamkonv." Jam ".$menitkonv." menit.</b><br><br />";
		return $sisacuti;

	}
?>