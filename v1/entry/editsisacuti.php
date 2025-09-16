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
             
             	$servername = "localhost";
             	$database = "u988309727_cutiumc";
             	$username = "u988309727_usercuti";
             	$password = "CutiUMC0707!";
             	$conn = mysqli_connect($servername, $username, $password);
             	
            /*$dbhost = 'localhost';
            $dbuser = 'root';
            $dbpass = 'MyNewPass';
            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
            */
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error($conn));
            }
            
            /* if(!get_magic_quotes_gpc() ) {
               $nip = addslashes ($_POST['nip']);
            } else {
               $nip =  $_POST['nip'];
            }*/
            $nip =  $_POST['nip'];
            

		 $sql = "SELECT * from employee WHERE nip=$nip";
         // echo $sql;  
             //echo "Approval: ".$app;
             
            mysqli_select_db($conn,$database);
            $retval = mysqli_query($conn, $sql);
            
            if(! $retval ) {
               die('Data gagal dibaca: ' . mysqli_error($conn));
            }
            
			if (mysqli_num_rows($retval) > 0) {
				while($row = mysqli_fetch_assoc($retval)) {
					echo "NIP: " . $row["nip"]. "<br>Nama: " . $row["namalengkap"]. " (" . $row["posisi"]. " - ".$row["departemen"].")<br>";
					$sisacuti=$row["sisacuti"]/60;
					echo "Sisa cuti saat ini: ".$sisacuti. " jam (".floor($sisacuti/8)." hari ".($sisacuti%8) ." jam)";
					?>
					<form class="pure-form pure-form-stacked" method = "post" action = "<?php $_PHP_SELF ?>">
					<input type="hidden" name="nip" value="<?php echo $nip;?>" />
					<h1>Edit sisa cuti</h1> 
					<table width = "400" border = "0" cellspacing = "1" 
                     cellpadding = "2">
                  
                     <tr>
                        <td width = "100">Masukkan sisa cuti (dalam jam)</td>
                        <td><input name = "sisacutinew" type = "text" 
                           id = "sisacutinew"></td>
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
				}
			} else {
				echo "NIP tidak ditemukan/belum di-entry";
			}

            
            mysqli_close($conn);
         }else 
		 if(isset($_POST['edit'])) {
		     
             	$servername = "localhost";
             	$database = "u988309727_cutiumc";
             	$username = "u988309727_usercuti";
             	$password = "CutiUMC0707!";
             	$conn = mysqli_connect($servername, $username, $password);

            /*$dbhost = 'localhost';
            $dbuser = 'root';
            $dbpass = 'MyNewPass';
            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
            */
           
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error($conn));
            }
            
            
            /* if(! get_magic_quotes_gpc() ) {
               $nip = addslashes ($_POST['nip']);
			   $sisacutinew= addslashes ($_POST['sisacutinew']);

              
            } else { */

				$nip =  $_POST['nip'];
				$sisacutinew= addslashes ($_POST['sisacutinew']);
                             
            // }
			//echo "Edit connect".$nip.$sisacutinew;
			//echo $nip.$sisacutinew*60;
			mysqli_select_db($conn,$database);
			$sql = "UPDATE employee SET sisacuti='".($sisacutinew*60)."' WHERE nip=$nip";
			//echo $sql;

			if (mysqli_query($conn, $sql)) {
				echo "Data berhasil diperbarui.<br>";
				echo "<a href = 'editsisacuti.php'><br>Lanjutkan edit</a>"; 
			} else {
			echo "Data gagal diperbarui. " . mysqli_error($conn);
}

mysqli_close($conn);
		 } else
		 {
            ?>
            <div class="jumbotron">
			  <h1>Edit Sisa Cuti</h1> 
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
