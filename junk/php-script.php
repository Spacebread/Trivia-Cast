<?php

$host    = "michaeljbaker37708.ipagemysql.com";
$user    = "michaeljbaker";
$pass    = "24a17j12";
$db_name = "foodsystem";

//create connection
$connection = mysqli_connect($host, $user, $pass, $db_name);

//test if connection failed
if(mysqli_connect_errno()){
    die("connection failed: "
        . mysqli_connect_error()
        . " (" . mysqli_connect_errno()
        . ")");
}

//get results from database
$result = mysqli_query($connection,"SELECT `id`, `Name`, `MainSelection` FROM`Orders`");
$all_property = array();  //declare an array for saving property

?>