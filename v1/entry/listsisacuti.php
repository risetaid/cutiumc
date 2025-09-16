<?php 
session_start();?>

<html>
<head>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>
<div class="container">
  <?php
    if (isset($_SESSION['user'])) {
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
            
            
		 $sql = "SELECT * from employee";
         //echo $sql;  
             //echo "Approval: ".$app;
             
            mysqli_select_db($conn,$dbname);
            $retval = mysqli_query($conn, $sql);
            
            if(! $retval ) {
               die('Data gagal dibaca: ' . mysqli_error($conn));
            }?>
            <table class="table">
			<div class="table-responsive">
			<thead>
      <tr>
	    <th>No.</th>
        <th>NIP</th>
        <th>Nama Lengkap</th>
        <th>Posisi/Departemen</th>
        <th>Sisa cuti</th>
		<th>Approval</th>
      </tr>
    </thead>
	<?php
	$c=1;
			if (mysqli_num_rows($retval) > 0) {
				while($row = mysqli_fetch_assoc($retval)) {
					$nip = $row["nip"];
					if ($nip != "2000000") {
						$sql2 = "SELECT approval.*, employee.namalengkap FROM `approval` LEFT JOIN employee ON approval.approvedby1 = employee.nip WHERE approval.nip=$nip";
						$retval2 = mysqli_query($conn, $sql2);	
						if ($retval2) {
							$app1 = "";
							//if (mysqli_num_rows($retval2) > 0) {
								$row2 = mysqli_fetch_assoc($retval2);
								$app1 = $row2["namalengkap"];
								if ($row2["approvedby1"]!="") {
									echo "<tr>";
								} else { 
									echo "";
									echo "<tr class=\"danger\">";						
								}
								
								//echo "<tr>";
						
								echo "<td>" . $c . "</td>";
								$c++;
								echo "<td>" . $nip. "</td><td>" . $row["namalengkap"]. "</td><td>" . $row["posisi"]. " - ".$row["departemen"]."</td>";
								$sisacuti=$row["sisacuti"]/60;
								echo "<td>".$sisacuti. " jam (".floor($sisacuti/8)." hari ".($sisacuti%8) ." jam)</td>";
								echo "<td>"; 
						
								if (trim($row2["approvedby2"] != "" )) {
									$sql2 = "SELECT approval.*, employee.namalengkap FROM `approval` LEFT JOIN employee ON approval.approvedby2 = employee.nip WHERE approval.nip=$nip";
									$retval2 = mysqli_query($conn, $sql2);	
									if ($retval2) {
										if (mysqli_num_rows($retval2) > 0) {
										$row2 = mysqli_fetch_assoc($retval2);
										echo " (1) $app1 <br> (2) " . $row2["namalengkap"];
										}
									}
							  
								} else echo $app1;
						
								echo "</td></tr>";
							
						}

				
					} else {
						//echo "NIP tidak ditemukan/belum di-entry";
					}
				}
				echo "</div></table>";
				
            }
            mysqli_close($conn);
               ?>
    </div> 
	<?php
			} else echo "Access denied!"; ?>
			</div>
	 </body>

</html>
