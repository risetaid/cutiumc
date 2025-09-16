<?php 
session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Cuti Online</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<style>
/* The switch - the box around the slider */
.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

/* Hide default HTML checkbox */
.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

/* The slider */
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}

.vertical-menu {
  width: 200px; /* Set a width if you like */
}

.vertical-menu a {
  background-color: #eee; /* Grey background color */
  color: black; /* Black text color */
  display: block; /* Make the links appear below each other */
  padding: 12px; /* Add some padding */
  text-decoration: none; /* Remove underline from links */
}

.vertical-menu a:hover {
  background-color: #ccc; /* Dark grey background on mouse-over */
}

.vertical-menu a.active {
  background-color: #4CAF50; /* Add a green color to the "active/current" link */
  color: white;
}
</style>

<body>

<?php

if (!isset($_SESSION["user"]) && (!isset($_POST["login"]))) {
?>
<div class="container">
      <form class="form-signin" method = "POST" action = "admin.php">
        <h2 class="form-signin-heading">Please sign in</h2>
        <label for="inputEmail" class="sr-only">NIP</label>
        <input type="text" class="form-control" placeholder="Enter NIP" name="user" required autofocus>
        <label for="inputPassword" class="sr-only">Password</label>
        <input type="password" id="inputPassword" class="form-control" name= "password" placeholder="Password" required>
        <div class="checkbox">
          <label>
            <input type="checkbox" value="remember-me"> Remember me
          </label>
        </div>
        <button class="btn btn-lg btn-primary btn-block" type="submit" name = "login">Sign in</button>
      </form>
</div>

<?php
      
    }  else {
		if (isset($_POST['login'])) {

		  $user = $_POST['user'];
		  $password = md5($_POST['password']);
/*		  
	$mysql_db_hostname = "localhost";
	$mysql_db_user= "root";
	$mysql_db_password="MyNewPass";
	$mysql_db_database="mac_icut";
	
	$con = mysqli_connect($mysql_db_hostname,$mysql_db_user,$mysql_db_password,$mysql_db_database) or die ("Could not connect database");
*/
	$servername = "localhost";
	$database = "u988309727_cutiumc";
	$username = "u988309727_usercuti";
	$passworddb = "CutiUMC0707!";
	$con = mysqli_connect($servername, $username, $passworddb, $database);
	
	// Check connection
	if (!$con) {
	    die("Connection failed: " . mysqli_connect_error());
	    
	} 
	
		  $username = mysqli_real_escape_string($con, $user);
		  $password = mysqli_real_escape_string($con, $password);
		  //echo $username." ".$password;
            
            if(! $con ) {
               die('Could not connect: ' . mysqli_error($con));
            }
			
		  $q = mysqli_query($con, "SELECT * FROM employee WHERE nip='$user' AND password='$password' AND posisi LIKE '%_admin_%'");
		  if (mysqli_num_rows($q) == 1) {
			  $row = mysqli_fetch_assoc($q);
			  $login = true;
			  $_SESSION["user"] = $user;			  
			  if (substr($row["posisi"],-1) == "1" )
			    $_SESSION["admin"] = 1;  // full access
			  else  
				  $_SESSION["admin"] = 2;  
			  $_SESSION["nama"] = $row["namalengkap"];
			  $_SESSION["namalengkap"] = $row["namalengkap"];
		  } else {
			  ?>
			  
			  <div class="alert alert-warning">
			  <strong>Warning!</strong> User dan password tidak dikenali.</div>
			  <a href="admin.php" class="btn btn-info" role="button">Sign In</a>
			  <?php
			  
		  }

	    }
	}
		if (isset($_SESSION['user'])) {
			?>

			<div class="jumbotron">
			  <h1>Admin Aplikasi Cuti Online</h1> 
			  </div>
			  <h2>User: <?php echo $_SESSION["nama"];?></h2>
			  <!--
			  <label class="switch">
			  <input type="checkbox">
			  <span class="slider round">Maintenance</span>
			  </label><br>
			  -->
			 
			  <button type="button" class="btn btn-link"><a href="maintenance.php">Maintenance</a></button><br>
			  <button type="button" class="btn btn-link"><a href="entry.php">Entry pegawai baru</a></button><br>
			  <button type="button" class="btn btn-link"><a href="resetpass.php">Reset Password</a></button><br>
			  <?php if ($_SESSION["admin"] == 1) { ?>
				  <button type="button" class="btn btn-link"><a href="editsisacuti.php">Edit Sisa Cuti</a></button><br>
				  <button type="button" class="btn btn-link"><a href="deletecuti.php">Delete Cuti</a></button><br>
			  <?php }
			  ?>
			  <button type="button" class="btn btn-link"><a href="editatasan.php">Edit Atasan</a></button><br>
			  <button type="button" class="btn btn-link"><a href="mutasi.php">Mutasi Pegawai</a></button><br>
			  <button type="button" class="btn btn-link"><a href="editpriv.php">Edit Privilege</a></button><br>
			  <button type="button" class="btn btn-link"><a href="rekap.php">Rekap Cuti</a></button><br>
			  <button type="button" class="btn btn-link"><a href="listsisacuti.php">List Sisa Cuti</a></button><br>
			  
			  <button type="button" class="btn btn-link"><a href="signout.php">Sign Out</button><br>
			  
			  <?php
			  	}
?>


</body>
</html>

