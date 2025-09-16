<?php

/*
		     
			$dbhost = 'localhost';
            $dbuser = 'root';
            $dbpass = 'MyNewPass';
            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);
             mysqli_select_db($conn,'mac_icut');
           
            if(! $conn ) {
               die('Could not connect: ' . mysqli_error($conn));
            }
            
            $dbhost = "localhost";
        	$dbname = "u988309727_cutiumc";
        	$dbuser = "u988309727_usercuti";
        	$dbpass = "CutiUMC0707!";
            $conn = mysqli_connect($dbhost, $dbuser, $dbpass);

*/

	$servername = "localhost";
	$database = "u988309727_cutiumc";
	$username = "u988309727_usercuti";
	$password = "CutiUMC0707!";
 


	$con = mysqli_connect($servername, $username, $password, $database);
	// Check connection
	if (!$con) {
	    die("Connection failed: " . mysqli_connect_error());
	    
	} 
	// echo "Connected successfully";
?>
