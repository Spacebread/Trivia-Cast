
<?php 

session_start();
  
    if (!isset($_SESSION['username'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
  	unset($_SESSION['username']);
  	header("location: login.php");
  }
?>


<!DOCTYPE>
<html>
<?php require 'dbconfig.php';?>

<head>

  <title>CHOW CAT</title>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <Script>
    if (window.history && history.pushState) {
      addEventListener('load', function() {
        history.pushState(null, null, null); // creates new history entry with same URL
        addEventListener('popstate', function() {
          var stayOnPage = confirm("If you leave you may lose the info you just entered. Click OK to stay on this page.");
          if (!stayOnPage) {
            history.back()
          } else {
            history.pushState(null, null, null);
          }
        });
      });
    }
  </Script>



  <style>
    body {
      background: url("https://cms.splendidtable.org/sites/default/files/styles/w2000/public/SaladSandwich_DAY3.AV_..0053.jpg?itok=SXzKMGyz");
      background-size: 100%;
      background-repeat: no-repeat;
      position: relative;
      background-attachment: fixed;
    }

    /* button */

    .button {
      display: inline-block;
      border-radius: 18px;
      background-color: #32CD32;
      border: none;
      color: #FFFFFF;
      text-align: center;
      font-size: 28px;
      padding: 20px;
      MIN-width: 90%;
      transition: all 0.5s;
      cursor: pointer;
      margin: 5px;
    }

    img {
      max-width: 100%;
      height: auto;
      align-self: center;
    }

    .button span {
      cursor: pointer;
      display: inline-block;
      position: relative;
      transition: 0.5s;
    }

    .button span:after {
      content: '\00bb';
      position: absolute;
      opacity: 0;
      top: 0;
      right: -20px;
      transition: 0.5s;
    }

    .button:hover span {
      padding-right: 25px;
    }

    .button:hover span:after {
      opacity: 1;
      right: 0;
    }

    .title {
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

    label:after {
      content: " "
    }

    div {
      max-width: 800px;
      margin: auto;
      border-radius: 15px;
      padding: 10px;
      background: white;
    }

    .center-div {
      margin: 0 auto;
      width: 100px;
    }

    input[type=text],
    select {
      width: 100%;
      padding: 12px 20px;
      margin: 8px 0;
      display: inline-block;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      max-width: 100%;
      height: 50px;
    }

    th,
    td {
      text-align: left;
      padding: 8px;
      max-width: 100%;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    input[type=submit] {
      width: 100%;
      background-color: #4CAF50;
      color: white;
      padding: 14px 20px;
      margin: 8px 0;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .button3 {
      border: none;
      color: white;
      padding: 10px 32px;
      text-align: center;
      text-decoration: none;
      display: inline-block;
      font-size: 16px;
      margin: 4px 2px;
      -webkit-transition-duration: 0.4s;
      /* Safari */
      transition-duration: 0.4s;
      cursor: pointer;
    }

    .button3 {
      background-color: white;
      color: black;
      border: 2px solid #f4e542;
    }

    .button3:hover {
      background-color: #f4e542;
      color: Black;
    }

    #field1 {
      border: 1px solid;
      background-color: #6e750e;
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }
  </style>
  
  
  
        <script type="text/javascript" src="http://code.jquery.com/jquery-latest.min.js"></script>

      <script>
        // Example 1
        $('.pane-hScroll').scroll(function() {
          $('.pane-vScroll').width($('.pane-hScroll').width() + $('.pane-hScroll').scrollLeft());
        });
      </script>
  
  
</head>

<body>

  <div align="center" style="overflow-x:auto;">

    <h1>
      <img src="http://www.concatalyst.com/chowcat.jpg" width="500" />
      <br>

    </h1>

    <hr>
    <h2>
      ALL DONE </h2>
    <p>
      We save sent the following list to the email address you specified (check your spam) with <br>specific instructions to place and deliver the order to your address. <br>Enjoy your food!
    </p>
    <!-- logged in user information -->
    <?php  if (isset($_SESSION['username'])) : ?>
    <p>Welcome <strong><?php echo $_SESSION['username']; ?></strong></p>
    <p> <a href="index.php?logout='1'" style="color: red;">logout</a> </p>
    <?php endif ?>




<?php
  
 
    $conn = mysqli_connect("michaeljbaker37708.ipagemysql.com", "michaeljbaker", "24a17j12", "chowcat");
$result = mysqli_query($conn, "SELECT `id`, `Name`, `MainSelection`, `Condiments`, `Special Requests` as requests, `Sides`, `Beverage` FROM`Orders` where `MeetingCode` = '".$_SESSION['code']."'");



//grab all rows from the table where state is "new" and put into array
    
$string = '';
  
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        $string =  "<td>". $row["id"]. "</td><td>". $row["Name"]. "</td><td>" . $row["MainSelection"] . "</td><td>". $row["Condiments"] . "</td><td>". $row["requests"] . "</td><td>". $row["Sides"] ."</td><td>". $row["requests"] ."</td>";
         echo "<br>". $row["id"]. " - ". $row["Name"]. " - " . $row["MainSelection"] . " - ". $row["Condiments"] . " - ". $row["requests"] . " - ". $row["Sides"] ." - ". $row["requests"] ."<br><br><br>";
    }
} else {
    $string =  "0 results";
}

  
  
    
    
//$sql = "SELECT * FROM `Orders` WHERE SessionID = '".$_SESSION['code']."',";
//$query = mysql_query($sql);
    
//loop the fetch and concactenate into string
//while ($row = mysql_fetch_object($query)) { 
//$string .= "ID: ".$row->MeetingCode."<br>"."Name: ".$row->Name."<br>"."Selection: ".$row->MainSelection."<br><br>"; 
//}    
    

    

$to = "michaeljbaker@outlook.com";
$subject = "Your Food Order";

$message = "
<html>
<head>
<title>Food Order</title>
</head>
<body>
<p>This email contains HTML Tags!</p>


    <table id='tableId'>
            <thead>

              <tr>
                <th>ID</th>
                <th align='center'>Hungry Person</th>

                <th align='center'>Main Selection</th>
                <th align='center'>Condiments</th>
                <th align='center'>Special Requests</th>
                <th align='center'>Side</th>
                <th align='center'>Beverage</th>
                <th align='center'>Order Date</th>
           <tbody id='data'></tbody>
            </thead>
            <tbody>
$string

  </tr>
              
</tbody></table>

</body>
</html>


";

// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <noreply@concatalyst.com>' . "\r\n".
"Reply-To: info@chowcat.com" . "\r\n" .
"X-Mailer: PHP/" . phpversion();
//$headers .= 'Cc: myboss@example.com' . "\r\n";

mail($to,$subject,$message,$headers);
?>
    
     <form method="get" action="index.php">
      <button class="button" id="field1" name="start" float="left"><span>Go Home</span></button><br>
    </form>
 
   <?php include "footer.php"; ?>
  </div>
</body>

</html>
