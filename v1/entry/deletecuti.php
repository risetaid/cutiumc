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
            $nip =  $_POST['nip'];
		$sql = "SELECT * from employee WHERE nip=$nip";
		mysqli_select_db($conn,$database);
        $retval = mysqli_query($conn, $sql);
            
            if(! $retval ) {
               die('Data gagal dibaca: ' . mysqli_error($conn));
            }
            
			if (mysqli_num_rows($retval) > 0) {
				while($row = mysqli_fetch_assoc($retval)) {
					echo "NIP: " . $row["nip"]. "<br>Nama: " . $row["namalengkap"]. " (" . $row["posisi"]. " - ".$row["departemen"].")<br>";
				}
			}				
		 if (trim($_POST["tglizin"])!="") {
			 
			$tglizin=$_POST["tglizin"];	
			$sql = "SELECT * from izin WHERE nip=$nip AND isapprove=1  AND tanggalizin='".$tglizin."'";
		 } else {
			 $sql = "SELECT * from izin WHERE nip=$nip AND isapprove=1";
		 }
		 //echo $sql;
         //echo $sql;  
             //echo "Approval: ".$app;
             
            mysqli_select_db($conn,$database);
            $retval = mysqli_query($conn, $sql);
            
            if(! $retval ) {
               die('Data gagal dibaca: ' . mysqli_error($conn));
            }
            
			if (mysqli_num_rows($retval) > 0) {
				?>
				
				
				<form method = "post" action = "<?php $_PHP_SELF ?>">
					<input type="hidden" name="nip" value="<?php echo $nip;?>" />
				<?php
				while($row = mysqli_fetch_assoc($retval)) {
					?>
					
					<div class="checkbox">
					<label><input type="checkbox" name="id[]" value="<?php echo $row["id"] ?>"><?php echo $row["tanggalizin"]. " " . 
					$row["keterangan"]. " (" . $row["jamawal"] . "-" . $row["jamakhir"] . ")"; ?></label>
					</div>

					<?php
				}
				?>
				
				    <div class="form-group">        
					
        <button type="submit" name="delete" class="btn btn-default">Hapus</button>
     
    </div>
	<?php
			} else {
				echo "Data tanggal cuti $tglizin tidak ditemukan"; ?>
				
			<br>	
			<a href="deletecuti.php" class="btn btn-info" role="button">Hapus data lain</a>
			<a href="admin.php" class="btn btn-info" role="button">Admin page</a>
			
			<?php
			}

            
            mysqli_close($conn);
         } else 
		 if(isset($_POST['delete'])) {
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
				         
			$c=1;
			$date = date('F j, Y, g:i a');
			$keterangan="Dihapus tanggal ". $date ." oleh ". $_SESSION['user'];			
			foreach($_POST['id'] as $selected){
				
				// get keterangan
				$sql = "SELECT keterangan from izin WHERE id=$selected";
				$retval = mysqli_query($conn, $sql);
				if (mysqli_num_rows($retval) > 0) {
				  $row = mysqli_fetch_assoc($retval);
				  $ket=$row["keterangan"] . " ($keterangan)";
				}  else
				  $ket=$keterangan;
				
				
				echo $selected."</br>";
				$sql = "UPDATE izin SET isapprove=3, keterangan='$ket' WHERE id=$selected";
				//echo $sql . "<br>";
				if (mysqli_query($conn, $sql)) {
				  echo "Data $c berhasil dihapus.<br>";
				} else {
					echo "Data $c gagal dihapus. " . mysqli_error($conn) . "<br>";
				}
				$c++;
			}
			//echo $nip.$sisacutinew*60;

			//$sql = "UPDATE izin SET isapprove=1, tglapprove=NULL, keterangan=$keterangan WHERE id=$selected";
			//echo $sql;
			?>
			<a href="deletecuti.php" class="btn btn-info" role="button">Hapus data lain</a>
			<a href="admin.php" class="btn btn-info" role="button">Admin page</a>
		<?php
			mysqli_close($conn);
		 } else
		 {
            ?>
            <div class="jumbotron">
			  <h1>Delete Cuti</h1> 
			  </div>
			
			<a href="admin.php" class="btn btn-info" role="button">Admin page</a>

			
  <form method = "post" class="form-horizontal" action = "<?php $_PHP_SELF ?>"> 
    <div class="form-group">
      <label class="control-label col-sm-2" for="email">NIP:</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" id="email" name= "nip" placeholder="20010001">
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-sm-2" for="pwd">Tgl Izin:</label>
      <div class="col-sm-10">          
        <input type="text" class="form-control" id="pwd" name="tglizin" placeholder="yyyy-mm-dd">
      </div>
    </div>
    
    <div class="form-group">        
      <div class="col-sm-offset-2 col-sm-10">
        <button type="submit" name="add" class="btn btn-default">Submit</button>
      </div>
    </div>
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
