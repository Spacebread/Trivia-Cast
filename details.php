<!DOCTYPE>
<html>

<head>
  <?php require 'dbconfig.php';?>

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
      border-radius: 4px;
      background-color: #32CD32;
      border: none;
      color: #FFFFFF;
      text-align: center;
      font-size: 28px;
      padding: 20px;
      max-width: 500px;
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
      width: 90%;
      padding: 20px;
      font-size: 20px;
      text-align: center;
      margin: 8px 0;
      display: inline-block;
      border: 1px solid #ccc;
      border-radius: 18px;
      box-sizing: border-box;
    }

    input[type=email],
    select {
      width: 90%;
      padding: 20px;
      font-size: 20px;
      text-align: center;
      margin: 8px 0;
      display: inline-block;
      border: 1px solid #ccc;
      border-radius: 18px;
      box-sizing: border-box;
    }

    input[type=textarea],
    select {
      width: 90%;
      padding: 12px 20px;
      margin: 8px 0;
      display: inline-block;
      border: 1px solid #ccc;
      border-radius: 18px;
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
      background-color: #32CD32;
      color: white;
      padding: 20px;
      margin: 8px 0;
      font-size: 28px;
      border: none;
      border-radius: 18px;
      cursor: pointer;
    }

    textarea {
      width: 90%;
      height: 150px;
      padding: 12px 20px;
      box-sizing: border-box;
      border: 2px solid #ccc;
      border-radius: 18px;
      background-color: #f8f8f8;
      font-size: 16px;
      resize: none;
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

    #con1 {
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }

    #req1 {
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }

    #bev1 {
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }

    #side1 {
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }
  </style>



</head>

<body>
  <?php
session_start();
  
$_SESSION['Selection'] = $_POST['Selection'];

?>


    <div align="center" style="overflow-x:auto;">

      <h1>

        <a href="index.php">
  <img src="http://www.concatalyst.com/chowcat.jpg" alt="HTML tutorial" style="width:500px;">
</a>

      </h1>
      <br>
      <hr>
      <form method="post" action="complete.php">


        <?php
echo "<h3>What condiments/dressing would you like on your ".$_SESSION['Selection']."</h3>";  
echo '<p><i>(i.e. Ketchup, Mustard, Mayo etc.)</i></p>';  
echo '<textarea id="con1" name = "condiments"> </textarea>';
  
echo '<h3>List any other special requests or toppings here:</h3>';  
echo '<p><i>(i.e. Toasted, Hold the mayo, extra cheese etc.)</i></p>';  
echo '<textarea id="req1" name = "requests"> </textarea>';
echo ' <h2>Choose a side:</h2> ';

$sql = mysqli_query($con, "SELECT distinct `Side` FROM `Sides`");


echo '<select id="side1" name="side" required>';


if (isset($_SESSION['Side'])) {
echo '<option value="'.$_SESSION['Side'].'">'.$_SESSION['Side'].'</option>';
} else {echo "<option value=''>Please Choose</option>";}

    while ($row = mysqli_fetch_array($sql)) {
    echo "<option value='". $row['Side']. "'>" . $row['Side'] ."</option>";
    }
   
echo '</select>';
  
echo ' <h2>Choose a beverage</h2> ';

$sql = mysqli_query($con, "SELECT distinct `Beverage` FROM `Beverage`");


echo '<select id="bev1" name="beverage" required>';

if (isset($_SESSION['Beverage'])) {
echo '<option value="'.$_SESSION['Beverage'].'">'.$_SESSION['Beverage'].'</option>';
} else {echo "<option value=''>Please Choose</option>";}

    while ($row = mysqli_fetch_array($sql)) {
    echo "<option value='". $row['Beverage']. "'>" . $row['Beverage'] ."</option>";
    }
   
echo '</select><br><br>';
echo "  <input type='submit' id = 'sub1' Style = 'width: 100%; background-color: #6e750e; color: white; padding: 20px; margin: 8px 0; font-size: 28px; border: none; border-radius: 18px; cursor: pointer;  border: 1px solid; background-color: #6e750e; padding: 10px;  box-shadow: 5px 10px 18px #888888; ' value='Continue'>";
echo '</form>';


?>

          <br>

          <br>
          <br>
          <br>
          <br>
          <br>
          <p>
            <hr>ABOUT - TERMS - CONTACT - JOIN - HOME
            <hr>
          </p>
          <h5>
            Copyright 2020 - Michael Baker
          </h5>
    </div>
</body>

</html>