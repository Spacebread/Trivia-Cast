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
      padding: 20px;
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

    h1 {
      border: 1px solid #ccc;
      padding: 20px;
      border-radius: 18px;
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

    /* Container holding the image and the text */

    .container {
      position: relative;
      text-align: center;
      color: RED;
    }

    /* Centered text */

    .centered {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }

    /*the container must be positioned relative:*/

    .custom-select {
      position: relative;
      font-family: Arial;
    }

    .custom-select select {
      display: none;
      /*hide original SELECT element:*/
    }

    .select-selected {
      background-color: DodgerBlue;
    }

    /*style the arrow inside the select element:*/

    .select-selected:after {
      position: absolute;
      content: "";
      top: 14px;
      right: 10px;
      width: 0;
      height: 0;
      border: 6px solid transparent;
      border-color: #fff transparent transparent transparent;
    }

    /*point the arrow upwards when the select box is open (active):*/

    .select-selected.select-arrow-active:after {
      border-color: transparent transparent #fff transparent;
      top: 7px;
    }

    /*style the items (options), including the selected item:*/

    .select-items div,
    .select-selected {
      color: #ffffff;
      padding: 8px 16px;
      border: 1px solid transparent;
      border-color: transparent transparent rgba(0, 0, 0, 0.1) transparent;
      cursor: pointer;
      user-select: none;
    }

    /*style items (options):*/

    .select-items {
      position: middle;
      top: 100%;
      left: 0;
      right: 0;
      z-index: 99;
    }

    /*hide the items when the select box is closed:*/

    .select-hide {
      display: none;
    }

    .select-items div:hover,
    .same-as-selected {
      background-color: rgba(0, 0, 0, 0.1);
    }

    #uname1 {
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }
  </style>


</head>

<body>
  <?php session_start(); 
  
  $_SESSION['code2'] = $_POST['code2'];
  
  ?>
  <?php
$dia = rand(1,4);
?>
    <?php

$fetchqryc = "SELECT `dialogue` FROM `dialoguesubmit` WHERE id = ".$dia; 
                            
				$resultc=mysqli_query($con,$fetchqryc);
				$rowc = mysqli_fetch_array($resultc,MYSQLI_ASSOC);  



      
 ?>

      <div align="center" style="overflow-x:auto;">
        <h1><img src="http://www.concatalyst.com/chowcat.jpg" width="500" /><br></h1>
        <hr>
        <form method="post" action="menu.php">

          <?php
 


echo "<h2>We have your code, (".$_SESSION['code2'].") but what is your name:</h2>";  
echo "<p><i>(It's for the order.)</i></p>";  
echo "<input type = 'text' id='uname1' name = 'name' required/><br><br>";  
echo "  <input type='submit' id = 'sub1' Style = 'width: 100%; background-color: #6e750e; color: white; padding: 20px; margin: 8px 0; font-size: 28px; border: none; border-radius: 18px; cursor: pointer;  border: 1px solid; background-color: #6e750e; padding: 10px;  box-shadow: 5px 10px 18px #888888; ' value='".$rowc['dialogue']."'>";
//close the connection and recordset objects freeing up resources 
?>
        </form>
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