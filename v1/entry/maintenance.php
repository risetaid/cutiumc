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
	// Check connection
	if (!$conn) {
	    die("Connection failed: " . mysqli_connect_error());
	    
	} 
             
/*            $dbhost = 'localhost';
            $dbuser = 'root';
            $dbpass = 'MyNewPass';
            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
*/            
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error($conn));
            }
            $nip =  $_POST['mode'];
            
			// echo "1234".$nip;
                        
		 $sql = "SELECT * from maintenance";
        
             
            mysqli_select_db($conn,$database);
            $retval = mysqli_query($conn, $sql);
            
            if(! $retval ) {
               die('Data gagal dibaca: ' . mysqli_error($conn));
            }
            
			if (mysqli_num_rows($retval) > 0) {
				while($row = mysqli_fetch_assoc($retval)) {
					// echo "Maintenance Status: " . $row["status"]."<br>";
					if ($nip=="aktif")
					  $sql = "UPDATE maintenance SET status='1'";
				    else 
					  $sql = "UPDATE maintenance SET status='0'";
				  
				}
				if (mysqli_query($conn, $sql)) {
					if ($nip=="aktif")
				       echo "Status maintenance saat ini: AKTIF<br>";
				    else
						echo "Status maintenance saat ini: TIDAK AKTIF<br>";
				  echo '<a href="admin.php" class="btn btn-info" role="button">Admin page</a>'; 
				} else {
				  echo "Data gagal diperbarui. " . mysqli_error($conn);
				} 
			}
            mysqli_close($conn);
         }else 
		 if(isset($_POST['edit'])) {
		     

	$servername = "localhost";
	$database = "u988309727_cutiumc";
	$username = "u988309727_usercuti";
	$password = "CutiUMC0707!";
 


	$con = mysqli_connect($servername, $username, $password, $database);
	// Check connection
	if (!$con) {
	    die("Connection failed: " . mysqli_connect_error());
	    
	} 
            
            if(! get_magic_quotes_gpc() ) {
               $nip = addslashes ($_POST['nip']);

              
            } else {

				$nip =  $_POST['nip'];
                             
            }
			
			//echo $nip.$sisacutinew*60;
			$sql = "UPDATE employee SET password='2e3817293fc275dbee74bd71ce6eb056' WHERE nip=$nip";
			//echo $sql;

			if (mysqli_query($conn, $sql)) {
				echo "Password berhasil direset.<br>";
				echo "<a href = 'resetpass.php'><br>Reset password lain</a>"; 
			} else {
			echo "Data gagal diperbarui. " . mysqli_error($conn);
			}
			mysqli_close($conn);
		 } else
		 {
			 
			 
            ?>
            <div class="jumbotron">
			  <h1>Maintenance Mode</h1> 
			  </div>
			
			<a href="admin.php" class="btn btn-info" role="button">Admin page</a>
			
<form method = "post" action = "<?php $_PHP_SELF ?>"> 
  <div class="form-group">
    <label for="maintenance">Maintenance Mode: </label>
	<input type="radio" name="mode" value="aktif">AKTIF</input>
	<input type="radio" name="mode" value="inaktif">TIDAK AKTIF</input>
    </div>
    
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
