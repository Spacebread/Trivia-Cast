<?php
  
session_start();

?>

<?php

$dbHost='michaeljbaker37708.ipagemysql.com';
$dbUser='michaeljbaker';
$dbPass='24a17j12';
$dbName='chowcat';
$con=mysqli_connect ($dbHost, $dbUser, $dbPass) or die ('mysqli connect failed. ' . mysqli_error());
mysqli_select_db($con, $dbName) or die('Cannot select database. ' . mysqli_error());


//$con = mysqli_connect("localhost","root","","technopoints");
 
// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }


?>







