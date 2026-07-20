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
<!DOCTYPE html>
<html>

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
.title{
	background-color: white;
	font-size: 28px;
  padding: 5px;
	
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

    .input-group {
      margin: 10px 0px 10px 0px;
    }

    .input-group label {
      display: block;
      text-align: left;
      margin: 3px;
    }

    .input-group input {
      height: 30px;
      width: 93%;
      padding: 5px 10px;
      font-size: 16px;
      border-radius: 5px;
      border: 1px solid gray;
    }

    .btn {
      padding: 10px;
      font-size: 15px;
      color: white;
      background: #32CD32;
      border: none;
      border-radius: 18px;
    }

    #field1 {
      border: 1px solid;
      background-color: #6e750e;
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }
    
        #reg1 {
      border: 1px solid;
      background-color: #411900;
      padding: 10px;
      box-shadow: 5px 10px 18px #888888;
    }
    
    
  </style>
</head>

<body>

  <div align="center" style="overflow-x:auto;">

    <h1>
      <img src="http://www.concatalyst.com/chowcat.jpg" width="500" />
      <br>

    </h1>

    <hr>
    <h2>MY DASHBOARD</h2>
    <!-- logged in user information -->
    <?php  if (isset($_SESSION['username'])) : ?>
    <p>Welcome <strong><?php echo $_SESSION['username']; ?></strong></p>
    <p> <a href="index.php?logout='1'" style="color: red;">logout</a> </p>
    <?php endif ?>
    <div class="input-group">


      <hr>
      <p>
        Your most recent order: <form method = Post action = "http://www.chowcat.com/admin/monitormr.php">
      
      <button type="submit"  id="reg1" class="btn" name="login_user">Monitor</button>
      </form>
      </p>
 <hr>
    </div>


    <form method="get" action="setup.php">
       <button class="button" id="field1"  name="start" float="left"><span>Start A New Order</span></button>
      <br><br>
    </form>
    <form method="get" action="adminpanel.php">
      
      <button class="button" id="field1"  name="start" float="left"><span>Admin Panel</span></button>
      <br><br>
    </form>
    <form method="get" action="account.php">
      <button class="button" id="field1"  name="start" float="left"><span>Account</span></button>
      
     <br><br>
    </form>
    <form method="get" action="history.php">
      
      <button class="button" id="field1"  name="start" float="left"><span>Order History</span></button>
      <br><br>
    </form>





   <?php include "footer.php"; ?>


  </div>
</body>

</html>