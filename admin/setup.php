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
	background-size:100%;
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
label:after { content: " " }
  
  
  
div {
  max-width: 800px;
  margin: auto;
  border-radius: 15px;
  padding: 20px;
  background: white;

}
.center-div
{
     margin: 0 auto;
     width: 100px; 
}
  

  
  
input[type=text],
select {
  width: 90%;
  padding: 20px;
  font-size: 20px;
  text-align:center;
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
  text-align:center;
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

th, td {
  text-align: left;
  padding: 8px;
  max-width: 100%;


}

tr:nth-child(even) {background-color: #f2f2f2;}

input[type=submit] {
  width: 100%;
  background-color:  #32CD32;
  color: white;
  padding: 20px;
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
    -webkit-transition-duration: 0.4s; /* Safari */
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
  display: none; /*hide original SELECT element:*/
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
.select-items div,.select-selected {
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

.select-items div:hover, .same-as-selected {
  background-color: rgba(0, 0, 0, 0.1);
}
  
 


     #men1 {
 
    padding: 10px;
    box-shadow: 5px 10px 18px #888888;
  }     
  
     #email1 {
  
    padding: 10px;
    box-shadow: 5px 10px 18px #888888;
  }   
  
  
    #sub1 {
    border: 1px solid;
    background-color: #6e750e;
    padding: 10px;
    box-shadow: 5px 10px 18px #888888;
  }
</style>
  
  
  
  <script type="text/javascript">
 
    function showMe (box) {
        
        var chboxs = document.getElementsByName("c1");
        var vis = "none";
        for(var i=0;i<chboxs.length;i++) { 
            if(chboxs[i].checked){
             vis = "block";
                break;
            }
        }
        document.getElementById(box).style.display = vis;
    
    
    }
</script>
<script>
  
  function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("code");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /*For mobile devices*/

  /* Copy the text inside the text field */
  document.execCommand("copy");

}
  
  
  
  
  </script>
  
  
  
</head>
<body>
  <?php 
  session_start();
  ?>
  
<div align="center" style="overflow-x:auto;">  
  
  <h1>
       <a href="index.php">
  <img src="http://www.concatalyst.com/chowcat.jpg" alt="HTML tutorial" style="width:500px;">
</a>
<br>
    
  </h1>
  
  <hr>

  
  
  <?php



  echo ' <p>Let`s set up the menu for your guests. All we need a just a little information.</p><hr><h2>Choose a menu:</h2> ';
$randcode = substr(uniqid(),-5);
$sql = mysqli_query($con, "SELECT distinct `Source` FROM `Menu`");
echo '<form method="post" id="frmMyform" name = "frmMyform" action="monitor.php">';

echo '<select class="custom-select" id="men1" name="Source" required>';



if (isset($_SESSION['Source'])) {
echo '<option value="'.$_SESSION['Source'].'">'.$_SESSION['Source'].'</option>';
} else {echo "<option value=''>Please Choose</option>";}

    while ($row = mysqli_fetch_array($sql)) {
    echo "<option value='". $row['Source']. "'>" . $row['Source'] ."</option>";
    }
   
echo '</select><br>';
  echo '<p><i>Filter this menu by:</i></p>';
    echo '<input type = "radio" id = "foodfilter" name = "foodfilter" /> Sandwiches Only<br>'; 
  echo '<input type = "radio" id = "foodfilter" name = "foodfilter" /> Breakfast Only<br><br>'; 
  
  
  
  
  
  
echo '<hr><h2>Below is the code for your order session:</h2>';  
  echo '<p><i>(Save this code, your guests will use it to order food.)</i></p>';  
  echo '<input type = "hidden" id = "code" name = "code" value = "'.$randcode.'"/>';

  
  ?>

  <br><br><br>
  
  <div class="container">


  <div class="centered"><?php  echo '<h1 id="men1">'.strtoupper($randcode).'</h1>';?></div>
</div>
  
  

  
  
  
  <br><br><br>
  <?php
  echo '<h2> Where would you like the order sent?</h2> ';
  echo '<p><i>(Typically an admin email or the person actually placing the full order. You will also get a copy.)</i></p>';  
  echo '<input type = "email" id = "email1" text-align: center name = "send" placeholder = "example@myemail.com"/><br>';    
?>
    
<br><br><input type="checkbox" name="c1" onclick="showMe('div1')"><i>Send this order automatically when complete.</i>
  

<div id="div1" style="display:none">


  How many people will be ordering food?
  <input type="text" id="t1" style="width: 25%" name="numberofpeople" >
</div>

    
  <?php
echo '<br><input type = "hidden" name = "save" value = "1" /><br>';  
echo '
<button class="button" id="sub1" name="start" onclick="myFunction()  float="left"><span>Lets Go!</span></button><br>


';
echo '</form>';
echo '</form>';
  ?>


 
 <?php include "footer.php"; ?>
  </div>
</body>
</html>