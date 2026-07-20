<?php
include "dbconfig.php";

if(isset($_POST['code2'])){
   $code2 = $_POST['code2'];

   $query = "SELECT count(*) as codes FROM `Sessions` WHERE `SessionID` = '".$code2."'";

   $result = mysqli_query($con,$query);
   $response = "<span style='color: red;'>That code doesn`t seem to exist, keep trying.</span>";   
   if(mysqli_num_rows($result)){
      $row = mysqli_fetch_array($result);

      $count = $row['codes'];
    
      if($count > 0){
          $response =  "<span style='color: green;'>That looks good.</span>";
      }
   
   }

   echo $response;
   die;
}