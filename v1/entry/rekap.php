<?php 
session_start();?>

<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body>
  <?php
  if (isset($_SESSION['user'])) {
  
         if(isset($_POST['add'])) {
            $dbhost = 'localhost';
            $dbuser = 'root';
            $dbpass = 'MyNewPass';
            
            $dbhost = "localhost";
        	$dbname = "u988309727_cutiumc";
        	$dbuser = "u988309727_usercuti";
        	$dbpass = "CutiUMC0707!";
            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);

            if(! $conn ) {
               die('Could not connect: ' . mysqli_error($conn));
            }
            
       
         $bulan  = $_POST['bulan'];
         $tahun  = $_POST['tahun'];
		 if ($bulan == NULL)
			 $bulan = 1;
		 $tahun = $tahun + 2015;
		 
		 //echo "Bulan: " . $bulan . " - Tahun' ". $tahun;
		 
		 $sql = "SELECT izin.*, employee.namalengkap, employee.departemen FROM izin LEFT JOIN employee ON izin.nip=employee.nip
		 WHERE (month(tanggalizin) = $bulan) AND (year(tanggalizin) = $tahun)
		 AND (tglapprove IS NOT NULL)";
		 
		 
         echo $sql;  
             //echo "Approval: ".$app;
             
            mysqli_select_db($conn,$dbname);
            $retval = mysqli_query($conn, $sql);
            
            if(! $retval ) {
               die('Data gagal dibaca: ' . mysqli_error($conn));
            }
$html =  "
            <table class=\"table table-bordered\">
			
			<thead>
      <tr>
	    <th style=\"padding-right:20px\">Pengajuan</th>
        <th>NIP</th>
        <th>Nama Lengkap</th>
		<th>Jenis Pengajuan</th>
        <th>Unit kerja</th>
        <th>Tanggal izin</th>
		<th>Jam awal</th>
		<th>Jam akhir</th>
		<th>Keterangan</th>
		<th>Status</th>
		<th>Approve</th>
      </tr>
    </thead>
	<tbody>";

	
	echo $html;
	$c=1; $oldnip = "1";
			if (mysqli_num_rows($retval) > 0) {
				while($row = mysqli_fetch_assoc($retval)) {
	
					$time = strtotime($row["tanggalpengajuan"]);
					$myFormatForView = date("d M", $time);
				echo "<tr><td>". $myFormatForView . "</td>";
				
				$c=$c+1;
				
				
				echo "<td style=\"padding-right:20px\">". $row["nip"] . "</td>";
				$oldnip = $row["nip"];
				echo "<td style=\"width:170px; padding-right:20px\"> ". $row["namalengkap"] . "</td>";
				//if ($oldnip != $row["nip"])
				//	$sisacuti = 
				switch ($row["jenis"]) {
				case 1: $jenis = "Tugas "; break;
				case 2: $jenis = "Sakit "; break;
				case 3: $jenis = "Absen "; break;
				case 4: $jenis = "Umum "; break;
				case 5: $jenis = "Khusus "; break;
				case 6: $jenis = "Izin (cuti habis) "; break;
				};
				echo "<td style=\"width:130px\">". $jenis . "</td>";
				echo "<td style=\"width:170px\">". $row["departemen"] . "</td>";
				
				$time = strtotime($row["tanggalizin"]);
				$myFormatForView = date("d M", $time);
				echo "<td style=\"width:170px\">". $myFormatForView. "</td>";
				
				$time = strtotime($row["jamawal"]);
				$myFormatForView = date("H:i", $time);
				echo "<td style=\"padding-right:20px\">". $myFormatForView . "</td>";
				
				$time = strtotime($row["jamakhir"]);
				$myFormatForView = date("H:i", $time);
				echo "<td style=\"padding-right:20px\">". $myFormatForView . "</td>";
				echo "<td style=\"width:230px; \">". $row["keterangan"]. "</td>";
				$app = $row["isapprove"];
				if ($app == 1)
					echo "<td style=\"width:130px; \"> OK </td>";
				elseif ($app == 0)
				  echo "<td style=\"width:130px; \"> DISAPPROVE </td>";
				  else 
					  echo "<td style=\"width:130px; \"> WAIT </td>";
				$time = strtotime($row["tglapprove"]);
					$myFormatForView = date("d M", $time);
				echo "<td style=\"width:230px; \">". $myFormatForView  . "</td>";
				
				
				echo "</tr>";
				}
			}
			echo "</tbody></table>";
            
            mysqli_close($conn);
         } else {
            ?>
            <h1> Rekap cuti bulanan </h1>
			<form class="pure-form pure-form-stacked" method = "post" action = "<?php $_PHP_SELF ?>">

                  <table width = "400" border = "0" cellspacing = "1" 
                     cellpadding = "2">
                  <tr>
				  <td>
                     <select name="bulan">  
 <option value="">Pilih bulan</option>  
 <option value="1">Januari</option>  
 <option value="2">Februari</option>  
 <option value="3">Maret</option>  
 <option value="4">April</option>  
 <option value="5">Mei</option>  
 <option value="6">Juni</option>  
 <option value="7">Juli</option>  
 <option value="8">Agustus</option>     
 <option value="9">September</option>  
 <option value="10">Oktober</option>  
 <option value="11">November</option>   
 <option value="12">Desember</option>   
 </select>   
 </td>
 <td>
 <select name="tahun">  
 <option value="">Pilih tahun</option>  
 <option value="1">2016</option>  
 <option value="2">2017</option>  
 <option value="3">2018</option>  
 <option value="4">2019</option>
<option value="5">2020</option>
<option value="6">2021</option>
<option value="7">2022</option>
<option value="8">2023</option>
 </td>
 </tr>                  
                     <tr>
                        <td width = "100"> </td>
                        <td>
                           <input name = "add" type = "submit" id = "add" 
                              value = "Cari">
                        </td>
                     </tr>
                  
                  </table>
               </form>
 <?php
         }
  } else {
	  ?>
	  <div class="alert alert-warning">
			  <strong>Warning!</strong> Access Denied.</div>
			  <a href="admin.php" class="btn btn-info" role="button">Sign In</a>
	  <?php
  }
      ?>
 
      </body>

</html>
