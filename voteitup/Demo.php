<?php
require_once dirname(__FILE__) . "//config/WebPro_VoteItUp_Configuration.php";
global $voteitup;
?>

<html>
<head>
	<title>My VoteItUp Pro Sample Project</title>

	<link rel="stylesheet" type="text/css" href="http://www.chowcat.com/voteitup/css/voteitup.css">
	<script type="text/javascript" src="http://www.chowcat.com/js/jquery.js"></script>
	<script type="text/javascript" src="http://www.chowcat.com/voteitup/js/voteitup.js"></script>
<style>
body {
  background: url("https://cms.splendidtable.org/sites/default/files/styles/w2000/public/SaladSandwich_DAY3.AV_..0053.jpg?itok=SXzKMGyz");
	background-size:100%;
	background-repeat: no-repeat;
	position: relative;
	background-attachment: fixed;
}

.title{
	background-color: white;
	font-size: 28px;
  padding: 5px;
	
}
  
  
label {
color: black;
font-weight: bold;
display: block;
max-width: 100%;
float: left;
}
label:after { content: " " }
  
  
  
div {
  max-width: 800px;
  margin: auto;
  border-radius: 15px;
  padding: 10px;
  background: white;
}
  
  

  
table {
  border-collapse: collapse;
  width: 100%;
  max-width: 100%;
  height: 50px;
}

th, td {
  text-align: left;
  padding: 8px;
  max-width: 100%;


}

tr:nth-child(even) {background-color: #f2f2f2;}




</style>
</head>
<body>
	<table>
		<tr>
			<td>
				My name is Peter Pan, Please vote for me!
				<br><br>
				<?php echo $voteitup->GenerateButtons("jol", "{UP} out of {TOTAL} people like <b>Peter Pan</b>.");?>
			</td>
					</tr>
	</table>
</body>
</html>