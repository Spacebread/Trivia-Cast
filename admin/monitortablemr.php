<?php

session_start();
   
$conn = mysqli_connect("michaeljbaker37708.ipagemysql.com", "michaeljbaker", "24a17j12", "chowcat");
$result = mysqli_query($conn, "SELECT `id`, `Name`, `MainSelection`, `Condiments`, `Special Requests` as requests, `Sides`, `Beverage` FROM`Orders`  where `MeetingCode` = (Select `MeetingCode` from `Orders` Order by id desc Limit 1)" );



$data = array();
while ($row = mysqli_fetch_object($result))
{
    array_push($data, $row);
  
}

echo json_encode($data);
  
exit();

 
?>
