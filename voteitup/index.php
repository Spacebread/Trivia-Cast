<html>
<head>

<?php
	// Assuming that this script is uploaded to the base directory of your website you can
	// import the VoteItUp script by adding the following line of code:
	require_once dirname(__FILE__) . "/voteitup/config/WebPro_VoteItUp_Configuration.php";
	
	// The line below is needed in order to use the script as all interaction with the script
	// is done via the instance stored in the $voteitup variable.


	global $voteitup;
?>




	<title>My VoteItUp Pro Sample Project</title>
	
	<link rel="stylesheet" type="text/css" href="http://www.chowcat.com/voteitup/css/voteitup.css">
	<script type="text/javascript" src="http://www.chowcat.com/js/jquery.js"></script>
	<script type="text/javascript" src="http://www.chowcat.com/voteitup/js/voteitup.js"></script>


</head>
<body>
	<table>
		<tr>
			<td>
				My name is Peter Pan, Please vote for me!
				<br><br>
				<?php echo $voteitup->GenerateButtons("Peter", "{UP} out of {TOTAL} people like <b>Peter Pan</b>.");?>
			</td>
			<td>
				My name is Robin Hood, Please vote for me!
				<br><br>
				<?php echo $voteitup->GenerateButtons("Robin", "{DOWN} out of {TOTAL} people don't like <u>Robin Hood</u>.");?>
			</td>
			<td>
				My name is Duckula, Please vote for me!
				<br><br>
				<?php echo $voteitup->GenerateButtons("Duckula", "{%UP} Duckula {%DOWN}.");?>
			</td>
		</tr>
	</table>
</body>
</html>