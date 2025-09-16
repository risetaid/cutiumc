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
  
  function load_approval($nip)
    {
            $dbhost = "localhost";
        	$dbname = "u988309727_cutiumc";
        	$dbuser = "u988309727_usercuti";
        	$dbpass = "CutiUMC0707!";

            $con = mysqli_connect($dbhost, $dbuser, $dbpass);
            
            if(! $con ) {
               die('Could not connect: ' . mysqli_error($con));
            }
			mysqli_select_db($con,$dbname);
        
        // echo "SELECT a.*, b.approvedby1, b.approvedby2 FROM employee a, approval b WHERE a.nip = '$nip' AND a.nip = b.nip";
        $q = "SELECT a.*, b.approvedby1, b.approvedby2 FROM employee a, approval b WHERE a.nip = '$nip' AND a.nip = b.nip";
        $retval = mysqli_query($con, $q);
            
            if(! $retval ) {
               die('Data gagal dibaca: ' . mysqli_error($con));
            }
			
			if (mysqli_num_rows($retval) > 0) {
				$value = mysqli_fetch_assoc($retval);
            //$value = mysqli_fetch_assoc($q);
            $app1 = $value['approvedby1'];
            $app2 = $value['approvedby2'];
			$nama = $nama2 = '';
			
            
            $p = "SELECT namalengkap, email FROM employee WHERE nip = '$app1' ";
			//echo "q: ".$p;
			
            $retval = mysqli_query($con, $p);
			if (mysqli_num_rows($retval) > 0) {
                $data = mysqli_fetch_assoc($retval);
                $nama = "<br> -".$data['namalengkap'] . " (" . $data['email'] . ")" ;
				//echo $nama;
            }
           
            $p = "SELECT namalengkap, email FROM employee WHERE nip = '$app2' ";
			//echo $p;
            $retval = mysqli_query($con, $p);
			if (mysqli_num_rows($retval) > 0) {
				
                $data2 = mysqli_fetch_assoc($retval);
				if (trim($data['namalengkap']) != '')
                  $nama = $nama . " <br> -" . $data2['namalengkap'] . " (" . $data2['email'] . ")" ;
            }
            return $nama;
        }
        
        return '';
    }
   if (isset($_SESSION['user'])) {
         if(isset($_POST['add'])) {
            $dbhost = "localhost";
        	$dbname = "u988309727_cutiumc";
        	$dbuser = "u988309727_usercuti";
        	$dbpass = "CutiUMC0707!";

            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
            
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error($conn));
            }
            
            $nip =  $_POST['nip'];

		 $sql = "SELECT * from employee WHERE nip=$nip";
         //echo $sql;  
             //echo "Approval: ".$app;
             
            mysqli_select_db($conn,$dbname);
            $retval = mysqli_query($conn, $sql);
            
            if(! $retval ) {
               die('Data gagal dibaca: ' . mysqli_error($conn));
            }
			
			if (mysqli_num_rows($retval) > 0) {
				$row = mysqli_fetch_assoc($retval);
				$load=load_approval($row["nip"]);
					echo "NIP: " . $row["nip"]. "<br>Nama: " . $row["namalengkap"]. " (" . $row["posisi"]. " - ".$row["departemen"].")<br>";
					$sisacuti=$row["sisacuti"]/60;
					echo "Sisa cuti saat ini: ".$sisacuti. " jam (".floor($sisacuti/8)." hari ".($sisacuti%8) ." jam)";
					
					echo "<br>Atasan saat ini:" . $load;
					?>
					<form class="pure-form pure-form-stacked" method = "post" action = "<?php $_PHP_SELF ?>">
					<input type="hidden" name="nip" value="<?php echo $nip;?>" />
					<h1>Edit Atasan</h1> 
					<table width = "400" border = "0" cellspacing = "1" 
                     cellpadding = "2">
                  
                     <tr>
                        <td width = "100">Pilih atasan</td>
                     </tr>
					 <tr>
						<td width = "100">Atasan 1</td>
                        <td>
                        <?php
                            $dbhost = 'localhost';
            				$dbuser = 'root';
            			    $dbpass = 'MyNewPass';
            			    
            			    $dbhost = "localhost";
            			    $dbname = "u988309727_cutiumc";
            			    $dbuser = "u988309727_usercuti";
            			    $dbpass = "CutiUMC0707!";
            			    $conn = mysqli_connect($dbhost, $dbuser, $dbpass);

            			    $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
                            mysqli_select_db($conn,$dbname);
            
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error());
            }
                        $sql = "SELECT nip, namalengkap FROM employee WHERE priviledge = '1' ORDER BY namalengkap";
						$result = mysqli_query($conn, $sql);
						 if(! $result ) {
               die('Data gagal di-load: ' . mysqli_error($conn));
            }
                          echo "<select name='atasan1'>";
                          while ($row = mysqli_fetch_array($result)) {
    							echo "<option value='" . $row['nip'] . "'>" . $row['namalengkap'] . "</option>";
    							}
    							echo "</select>";
    							mysqli_close($conn);
                        ?>
						</td>
                     </tr>                  
                     
                     <tr>
                        <td width = "100">Atasan 2</td>
                        <td>
                        <?php
                            $dbhost = 'localhost';
            				$dbuser = 'root';
            			    $dbpass = 'MyNewPass';
            			    
            			    $dbhost = "localhost";
            			    $dbname = "u988309727_cutiumc";
            			    $dbuser = "u988309727_usercuti";
            			    $dbpass = "CutiUMC0707!";
            			    $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
                            mysqli_select_db($conn,$dbname);
            
            				if(! $conn ) {
               				  die('Could not connect: ' . mysqli_error());
            				}
                        	$sql = "SELECT nip, namalengkap FROM employee WHERE priviledge = '1'";
							$result = mysqli_query($conn, $sql);
							if(! $result ) {
               				  die('Data gagal di-load: ' . mysqli_error($conn));
            				}
                            echo "<select name='atasan2'>";
                            echo "<option value='0'></option>";
                            while ($row = mysqli_fetch_array($result)) {
    							echo "<option value='" . $row['nip'] . "'>" . $row['namalengkap'] . "</option>";
    							}
    							echo "</select>";
    							mysqli_close($conn);
                        ?>
						</td>
                     </tr>   					 
                  
                        
                               
                     <tr>
                        <td width = "100"> </td>
                        <td> </td>
                     </tr>
                  
                     <tr>
                        <td width = "100"> </td>
                        <td>
                           <input name = "edit" type = "submit" id = "edit" 
                              value = "Simpan">
                        </td>
                     </tr>
                  
                  </table>
               </form>
					<?php
				
			} else {
				echo "NIP tidak ditemukan/belum di-entry";
			}

         }else 
		 if(isset($_POST['edit'])) {
			$dbhost = 'localhost';
            $dbuser = 'root';
            $dbpass = 'MyNewPass';
            $dbhost = "localhost";
        	$dbname = "u988309727_cutiumc";
        	$dbuser = "u988309727_usercuti";
        	$dbpass = "CutiUMC0707!";
            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
             mysqli_select_db($conn,$dbname);
           
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error($conn));
            }
            
				$nip =  $_POST['nip'];
				$atasan1= addslashes ($_POST['atasan1']);
				$atasan2= addslashes ($_POST['atasan2']);
			//echo "atasan: :" . $atasan1. " ".$atasan2;
			
			//echo $nip.$sisacutinew*60;
			$sql = "UPDATE approval SET approvedby1='".$atasan1."', approvedby2 = '".$atasan2."' WHERE nip=$nip";
			//echo $sql;

			if (mysqli_query($conn, $sql)) {
				echo "Data berhasil diperbarui.<br>";
				echo "<a href = 'editatasan.php'><br>Lanjutkan edit</a>"; 
			} else {
			echo "Data gagal diperbarui. " . mysqli_error($conn);
			}
			
			?>
			
			<a href="admin.php" class="btn btn-info" role="button">Admin page</a>
			
			<?php

			mysqli_close($conn);
		 } else
		 {
            ?>
            <div class="jumbotron">
			  <h1>Edit Atasan</h1> 
			  </div>
			
			<a href="admin.php" class="btn btn-info" role="button">Admin page</a>
			
			<form method = "post" action = "<?php $_PHP_SELF ?>"> 
  <div class="form-group">
    <label for="email">NIP: </label>
    <input class="form-control" name = "nip" type = "text" 
                           id = "nip">
  </div>
  
  <button type="submit" class="btn btn-default" name = "add" id = "add" value = "Cari">Submit</button>
</form>

 <?php
         }
   } else {
	  
	  ?>
	  <div class="alert alert-warning">
			  <strong>Warning!</strong>Access Denied.</div>
			  <a href="admin.php" class="btn btn-info" role="button">Sign In</a>
	  <?php
  }
      ?>
      </body>

</html>
