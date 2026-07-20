<!DOCTYPE>


<html>
<?php require 'dbconfig.php';?>
<noscript>
   This site needs JavaScript activated to work.
   <style>div { display:none; }</style>
 </noscript>
<head>
  <title>MY TRIVIA CAST</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script>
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
  </script>


          <script src="jquery-3.1.1.min.js" type="text/javascript"></script>

  <style>
    body {
      background: url("https://ak.picdn.net/shutterstock/videos/7010707/thumb/1.jpg");
      background-color: #000000;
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
      padding: 20px;
      background: white;
    }

    .center-div {
      margin: 0 auto;
      width: 100px;
    }

    input[type=text],
    select {
      width: 50%;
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

    #code2 {
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }

    #sub1 {
      border: 1px solid;
      background-color: #f59629;
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }

    #log1 {
      border: 1px solid;
      background-color: #29ff9b;
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }

    #reg1 {
      border: 1px solid;
      background-color: #df8181;
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }
  </style>

<script>
$(document).ready(function(){

   $("#code2").keyup(function(){

      var code2 = $(this).val().trim();

      if(code2 != ''){

         $.ajax({
            url: 'ajaxfile.php',
            type: 'post',
            data: {code2: code2},
            success: function(response){

                $('#uname_response').html(response);

             }
         });
      }else{
         $("#uname_response").html("");
      }

    });

 });
</script>





</head>

<body style ="font-family: arial;" >
  <?php session_start();


  ?>

  <?php
$dia = rand(1,2);
?>

    <div align="center" style="overflow-x:auto;">
      <h1><img src="../images/trivia.jpg" width="500" /><br></h1>
      <hr>
      <?php

$fetchqryc = "SELECT `dialogue` FROM `dialogue` WHERE id = ".$dia;

				$resultc=mysqli_query($con,$fetchqryc);
				$rowc = mysqli_fetch_array($resultc,MYSQLI_ASSOC);


   echo $rowc['dialogue'];

 ?>









        <form method="post" id="codeform" action="orderstage1.php">
          <hr>


          <h2>Have A Game Code? <br>Enter It Below:</h2>

<p><i>(This is the code you<br> see on the screen.)</i></p>

              <div>
          <input type='text' class="textbox"  id = 'code2' name = 'code2' pattern='.{5,5}' required />

          <div id='uname_response'></div>

             </div>











          <button class="button" id = 'sub1' name="start" float="left"><span>Let`s Play!</span></button><br>

         <br><br>
        </form>

        <h2>
          Be A Brain...
        </h2>
        <p>
          Want to play My Trivia Cast at home? Login or register below. It's free to try!
        </p>

        <form method="post" action="/admin/login.php">

              <button class="button" id='log1'name="start" float="left"><span>Log In</span></button><br>
        </form>
        <form method="post" action="/admin/register.php">
          <button class="button" id='reg1' name="start" float="left"><span>Register</span></button><br>

        </form>

  <?php include "footerpre.php"; ?>
    </div>

  <!-- scripts -->

</body>


