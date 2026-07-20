<?php 
  $db = mysqli_connect('michaeljbaker37708.ipagemysql.com', 'michaeljbaker', '24a17j12', 'chowcat');
  if (isset($_POST['code2_check'])) {
  	$code2 = $_POST['code2'];
  	$sql = "SELECT * FROM `Orders` WHERE `MeetingCode` = 'bb8449'";
  	$results = mysqli_query($db, $sql);
  	if (mysqli_num_rows($results) > 0) {
  	  echo "taken";	
  	}else{
  	  echo 'not_taken';
  	}
  	exit();
  }

  if (isset($_POST['save'])) {
  	$username = $_POST['code2'];

  	$sql = "SELECT * FROM `Orders` WHERE `MeetingCode` = 'bb8449'";
  	$results = mysqli_query($db, $sql);
  	if (mysqli_num_rows($results) > 0) {
  	  echo "exists";	
  	  exit();
      
      
  	}
  }

?>