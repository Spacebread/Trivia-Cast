<?php
require_once dirname(__FILE__) . "//voteitup/config/WebPro_VoteItUp_Configuration.php";
global $voteitup;
?>

  <!DOCTYPE>
  <html>

  <head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="http://www.chowcat.com/voteitup/css/voteitup.css">
    <script type="text/javascript" src="http://www.chowcat.com/js/jquery.js"></script>
    <script type="text/javascript" src="http://www.chowcat.com/voteitup/js/voteitup.js"></script>


    <?php require 'dbconfig.php'; ?>
    <title>CON CAT</title>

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
    </style>
  </head>

  <body>

    <?php
session_start();
  

$_SESSION['name'] = $_POST['name'];
  

?>
      <form method="post" action="details.php">
        <div align="center" style="overflow-x:auto;">

          <br>


          <table width="100px">

            <?php 
$fetchqryc = "SELECT `Menu` FROM `Sessions` where `SessionID` = '".$_SESSION['code2']."'"; 
                            
				$resultc=mysqli_query($con,$fetchqryc);
				$rowc = mysqli_fetch_array($resultc,MYSQLI_ASSOC);  
?>


            <?php 
$fetchqry = "SELECT `Source`,`Selection`, `Description`, `Type`, `image` FROM `Menu` where `Source` = 'Amphora Fine Greek Dining'"; 
                            
				$result=mysqli_query($con,$fetchqry);
				$row = mysqli_fetch_array($result,MYSQLI_ASSOC);  
 ?>


            
            <h2>










              <?php echo $row['Source'];?>
            </h2>
            <p><i>
     Please choose your main selection. 
     </p></i> <br>
              <hr> <br>
              <?php
while($row = mysqli_fetch_array($result)) {
 ?>

                <tr>
                  <td>
                    <h3>
                      <?php echo "<input type='radio' name='Selection' value='{$row['Selection']}'>".$row['Selection']." ";?>

                      <td>

                        <?php echo $row['Description']." - ".$row['Type'];?>

                        <?php echo $voteitup->GenerateButtons2("'.{$row['Selection']}.'", "{UP} out of {TOTAL} people like <b>{$row['Selection']}</b>.");?>


                      </td>
                      <td>
                        </td>

                      <?php } ?>

                    </h3>
                  </td>
                </tr>
          </table>
          <hr><br>





          <?php  
echo "  <input type='submit' id = 'sub1' Style = 'width: 100%; background-color: #6e750e; color: white; padding: 20px; margin: 8px 0; font-size: 28px; border: none; border-radius: 18px; cursor: pointer;  border: 1px solid; background-color: #6e750e; padding: 10px;  box-shadow: 5px 10px 18px #888888; ' value='On to the details and sides...'>";
echo '</form>';
?>

 <?php include "footerpre.php"; ?>
        </div>




  </body>

  </html>