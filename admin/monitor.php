<!DOCTYPE>
<html>


<?php require 'dbconfig.php';?>


<!-- <meta http-equiv="refresh" content="10"> -->

<head>

  <title>CHOW CAT</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<noscript>
   This page needs JavaScript activated to work. 
   <style>div { display:none; }</style>
 </noscript>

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
      width: 60%;
      padding: 12px 20px;
      margin: 8px 0;
      display: inline-block;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    input[type=submit] {
      width: 60%;
      background-color: #32CD32;
      font-size: 28px;
      color: white;
      padding: 14px 20px;
      margin: 8px 0;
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

    }

    table {
      border-collapse: collapse;
      background: white;
      table-layout: fixed;
      width: 100%;
    }

    th,
    td {
      padding: 8px 16px;
      border: 1px solid #ddd;
      width: 90%;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .pane {
      background: #eee;
    }

    .pane-hScroll {
      overflow: auto;
      width: 95%;
      background: white;
    }

    #sub1 {
      border: 1px solid;
      background-color: #6e750e;
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }

    #num1 {
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }

    #data1 {
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }
  </style>
  <?php
  
  session_start();
  
 $_SESSION['Source'] = $_POST['Source'];
 $_SESSION['code'] = $_POST['code'];
 $_SESSION['send'] = $_POST['send'];
 $_SESSION['save'] = $_POST['save'];
 $code =  $_SESSION['code'];  
    //include 'sessioncode.php';

      
  ?>


    <?php

if($_SESSION['save'] == "1") {

$sql = mysqli_query($con, 'INSERT INTO `Sessions`
 (`SessionID`,
 `Menu`,
 `email`) 

values (
 "'.$_SESSION['code'].'",
 "'.$_SESSION['Source'].'",
 "'.$_SESSION['send'].'");
');

$_SESSION['save'] = "2";
  
}  
  
?>

      <script>
        setInterval(function() {
          $('#ffscores').DataTable().ajax.reload(); // user paging is not reset on reload
        }, 3000);
      </script>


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
      <a href="index.php">
  <img src="http://www.concatalyst.com/chowcat.jpg" alt="HTML tutorial" style="width:500px;">
</a>
      <br>
    </h1>
    <hr>
    <h2>
      ALMOST DONE...

    </h2>
    <p><i>
Now, tell your guests to: </i><br>
      <br>

      <table id="num1">

        <tr>
          <td>
            </b>
            <h2> 1. VISIT www.chowcat.com<br> 2. ENTER THE CODE:
              <font color=red>
                <?php echo strtoupper($code); ?><br></font>
              3. PLACE THEIR ORDER. </td>
        </tr>
        </h2>
      </table>
      <br>
      <hr>
      <br>

      <h2>
        SUBMITTED ORDERS
        </b><br>
      </h2>


      <p>

        You will see the orders automatically appear below as they are submitted. Once the ordering is done, click the COMPLETE button and your order list will be delivered to the email address you selected. <br>
        <h2>

          It's that easy!</h2>
      </p>



      <hr>
      <div class="pane pane--table1" id="ffscores">
        <div class="pane-hScroll">
          <table id='refr'>
            <tr>
              <th>ID
                <th>Name
                  <th>Main Selection
                    <th>Condiments
                      <th>Special Requests
                        <th>Side
                          <th>Beverage

            </tr>
            <div class="pane-vScroll">
              <tbody id="data"></tbody>
          </table>
          <script>
            setInterval(function() {
              var ajax = new XMLHttpRequest();
              ajax.open("GET", "monitortable.php", true);
              ajax.send();

              ajax.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                  var data = JSON.parse(this.responseText);
                  console.log(data);

                  var html = "";
                  for (var a = 0; a < data.length; a++) {
                    var id = data[a].id;
                    var name = data[a].Name;
                    var mainselection = data[a].MainSelection;
                    var condiments = data[a].Condiments;
                    var specialrequest = data[a].requests;
                    var side = data[a].Sides;
                    var beverage = data[a].Beverage;

                    html += "<tr>";
                    html += "<td>" + id + "</td>";
                    html += "<td>" + name + "</td>";
                    html += "<td>" + mainselection + "</td>";
                    html += "<td>" + condiments + "</td>";
                    html += "<td>" + specialrequest + "</td>";
                    html += "<td>" + side + "</td>";
                    html += "<td>" + beverage + "</td>";
                    html += "</tr>";
                  }

                  $("#data").empty();
                  document.getElementById("data").innerHTML += html;


                }
              };

            }, 3000);
          </script>
          <br>
          <br>

          </div>


        </div>

        <?php
echo "<form method='post' action='mailsend.php'>";
echo '<input class = "button" id="sub1" type="submit" value="Order is complete!">';
echo "</form>";

  ?>

          <br>

 
          <?php include "footer.php"; ?>
        
      </div>





</body>

</html>