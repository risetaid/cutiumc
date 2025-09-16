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
/*            $dbhost = 'localhost';
            $dbuser = 'root';
            $dbpass = 'MyNewPass';
            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
*/            
	$servername = "localhost";
	$database = "u988309727_cutiumc";
	$username = "u988309727_usercuti";
	$password = "CutiUMC0707!";
 


	$conn = mysqli_connect($servername, $username, $password);
	// Check connection
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error($conn));
            }

               $nip =  $_POST['nip'];
               $nama =  $_POST['nama'];
               $posisi =  $_POST['posisi'];
               $departemen =  $_POST['departemen'];
               $tglmasuk =  $_POST['tglmasuk'];
               $email =  $_POST['email'];
               $sisacuti =  $_POST['sisacuti']*60;
                             
            
            $app = 0;
            $nipapp = 0;
            $nipapp2 = 0;
            if (isset($_POST['app']))
              if ($_POST['app'] == '1') {
                $app = 1;
                
                }
                
                
            $nipapp = $_POST['atasan'];
            $nipapp2 =$_POST['atasan2'];
            
            if ($nipapp2 == '0')
              $nipapp2 = '';
            
            $date = date('Y-m-d',strtotime($tglmasuk));
                        
            $sql = "INSERT INTO employee ". "(username, password, nip, 
               namalengkap, posisi, departemen, 
               priviledge, linkfoto, tanggalmasuk,
               email, sisacuti) ". "VALUES('$nip','2e3817293fc275dbee74bd71ce6eb056','$nip', 
               '$nama', '$posisi', '$departemen', 
               '$app', 'images/avatar.png', '$date',
               '$email', '$sisacuti')";
             //echo $sql;  
             //echo "Approval: ".$app;
             
            mysqli_select_db($conn,$database);
            $retval = mysqli_query($conn, $sql);
            
            if(! $retval ) {
               die('Data gagal dientry: ' . mysqli_error($conn));
            }
            
            $sql = "INSERT INTO approval (nip, approvedby1, approvedby2) 
            VALUES ('$nip', '$nipapp','$nipapp2')";
            $retval = mysqli_query($conn, $sql);
            
             // $last_id = mysqli_insert_id($conn);
              
            if (!$retval)
               die('Data approval gagal dientry: ' . mysqli_error($conn));
            
            
            echo "Data  NIP: '$nip' berhasil disimpan\n";
            echo "<a href = 'entry.php'><br>Lanjutkan Entry</a>";
            
            mysqli_close($conn);
         }else {
            ?>
            <h1> Entry Data Pegawai </h1>
			<form class="pure-form pure-form-stacked" method = "post" action = "<?php $_PHP_SELF ?>">

                  <table width = "400" border = "0" cellspacing = "1" 
                     cellpadding = "2">
                  
                     <tr>
                        <td width = "100">NIP</td>
                        <td><input name = "nip" type = "text" 
                           id = "nip"></td>
                     </tr>
                  
                     <tr>
                        <td width = "100">Nama Lengkap</td>
                        <td><input name = "nama" type = "text" 
                           id = "nama"></td>
                     </tr>
                  
                     <tr>
                        <td width = "100">Posisi</td>
                        <td><input name = "posisi" type = "text" 
                           id = "posisi"></td>
                     </tr>
                     <tr>
                        <td width = "100">Departemen</td>
                        <td><input name = "departemen" type = "text" 
                           id = "departemen"></td>
                     </tr>
                     

                     <tr>
                        <td width = "200">Tgl masuk (yyyymmdd)</td>
                        <td><input name = "tglmasuk" type = "text" 
                           id = "tglmasuk"></td>
                     </tr>
                                     
                     <tr>
                        <td width = "200">Email</td>
                        <td><input name = "email" type = "text" 
                           id = "email"></td>
                     </tr>                

                     <tr>
                        <td width = "100">Sisa cuti (dlm jam):</td>
                        <td><input name = "sisacuti" type = "text" 
                           id = "sisacuti"></td>
                     </tr>                
                     <tr>
                        <td width = "100">Approval</td>
                        <td><input type = "checkbox" name = "app" value="1"
                           id = "app"></td>
                     </tr>                  
                     
                     <tr>
                        <td width = "100">Atasan 1</td>
                        <td>
                        <?php
                        $servername = "localhost";
                        $database = "u988309727_cutiumc";
                        $username = "u988309727_usercuti";
                        $password = "CutiUMC0707!";
                        $conn = mysqli_connect($servername, $username, $password);
                        mysqli_select_db($conn,$database);
            
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error());
            }
                        $sql = "SELECT nip, namalengkap FROM employee WHERE priviledge = '1'";
						$result = mysqli_query($conn, $sql);
						 if(! $result ) {
               die('Data gagal di-load: ' . mysqli_error($conn));
            }
                          echo "<select name='atasan'>";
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
                        $servername = "localhost";
                        $database = "u988309727_cutiumc";
                        $username = "u988309727_usercuti";
                        $password = "CutiUMC0707!";
                        $conn = mysqli_connect($servername, $username, $password);
                        mysqli_select_db($conn,$database);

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
                           <input name = "add" type = "submit" id = "add" 
                              value = "Simpan data">
                        </td>
                     </tr>
                  
                  </table>
               </form>
 <?php
         }
   }  else {
	  
	  ?>
	  <div class="alert alert-warning">
			  <strong>Warning!</strong> Access Denied.</div>
			  <a href="admin.php" class="btn btn-info" role="button">Sign In</a>
	  <?php
  }
      ?>
      </body>

</html>
