<?php
$conn = new mysqli('michaeljbaker37708.ipagemysql.com', 'michaeljbaker', '24a17j12', 'chowcat');
$name=$_POST["name"];
$ctgr=$_POST["ctgr"];
$sql="SELECT `id`, `Name`, `MainSelection` FROM`Orders`";

?>