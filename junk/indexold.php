<!DOCTYPE>
<html>
<?php require 'dbconfig.php';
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
.center-div
{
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

th, td {
  text-align: left;
  padding: 8px;
  max-width: 100%;


}

tr:nth-child(even) {background-color: #f2f2f2;}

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
</style>
</head>
<body>

<div align="center" style="overflow-x:auto;">  
  
  <h1>
   <img src = "http://www.concatalyst.com/chowcat.jpg" width="500"/>
<br>
    
  </h1>
  
  <hr>
<h2>
  I would like to:
  
  
  </h2>  
  <form method="get" action="setup.php">
  <button class="button" name="start" float="left"><span>START A NEW ORDER     </span></button>
  </form>
  <button class="button" name="start" float="left"><span>MONITOR AN EXISTING ORDER</span></button>
  <br>
  <br>
    <br>
  <br>
  <br>
  <p>
    <hr>ABOUT - TERMS - CONTACT - JOIN - HOME<hr>
  </p>
  <h5>
    Copyright 2020 - Michael Baker
  </h5>
  
</div>
</body>
</html>