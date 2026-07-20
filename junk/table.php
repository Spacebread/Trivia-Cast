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

<?php

$sql2 = mysqli_query($con, "SELECT `Name`, `MainSelection`, `Condiments`, `Sides`,`Beverage`,`Special Requests` FROM `Orders` Where `MeetingCode` = ? ");
  
$result = $con->query($sql2);

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $_GET['q']);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($row["Name"], $row["MainSelection"], $row["Special Requests"], $row["Sides"], $row["Beverage"]);
$stmt->fetch();
$stmt->close();

echo "<table><tr><th>Name</th><th>Order</th></tr>";
// output data of each row
while ($row = mysqli_fetch_array($sql2)) {
echo "<tr><td>" . $row["Name"]. "</td><td>" . $row["MainSelection"]." - ".$row["Special Requests"]." - ".$row["Sides"]." - ".$row["Beverage"]. "</td></tr>";
    }
echo "</table>";
echo '<hr>'; 
echo '<form>';
echo '<input type="submit" value="Complete">';
echo '</form>';
?>





