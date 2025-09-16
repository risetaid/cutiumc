<?php

$datecuti = "2016-11-19";

 $time = strtotime($datecuti);
 $a = date("D", $time);
 
 if (($a!="Sun") && ($a!="Sat")) {
	 echo "Bukan Weekend";
 } else
	 echo "Weekend";
 
 ?>