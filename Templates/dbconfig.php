<?php

$dbHost='198.71.225.50:3306';
$dbUser='riskinsurance';
$dbPass='6Gtov6&6';
$dbName='riskinsurance';
$dbConn=mysqli_connect ($dbHost, $dbUser, $dbPass) or die ('mysqli connect failed. ' . mysqli_error());
mysqli_select_db($dbConn, $dbName) or die('Cannot select database. ' . mysqli_error());

 
// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }
?>