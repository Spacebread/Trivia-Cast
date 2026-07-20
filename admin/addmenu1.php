<?php include('dbconfig.php') ?>
<!DOCTYPE html>
<html>
<head>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <title>CHOW CAT</title>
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
  width: 90%;
  padding: 12px 20px;
     font-size: 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 18px;
  box-sizing: border-box;
}
  
input[type=password],
select {
  width: 90%;
  padding: 12px 20px;
     font-size: 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 18px;
  box-sizing: border-box;
}
  
input[type=email],
select {
  width: 90%;
  padding: 12px 20px;
     font-size: 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 18px;
  box-sizing: border-box;
} 
input[type=submit] {
  width: 60%;
  background-color: #4CAF50;
   font-size: 28px;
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
  
  
  
}

table {
  border-collapse: collapse;
  background: white;
  table-layout: fixed;
  width: 100%;
}
th, td {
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
   #reg1 {
    border: 1px solid;
    background-color: #411900;
    padding: 10px;
    box-shadow: 5px 10px 18px #888888;
  }  

    #uname1 {
  
    padding: 10px;
    box-shadow: 5px 10px 18px #888888;
  }  
    #email1 {
  
    padding: 10px;
    box-shadow: 5px 10px 18px #888888;
  }  
   #pw1 {
 
    padding: 10px;
    box-shadow: 5px 10px 18px #888888;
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
    
</style>
</head>
<body>
   <div align="center" style="overflow-x:auto;">  
<h1>
<img src = "http://www.concatalyst.com/chowcat.jpg" width="500"/>
<br> 
</h1>
<hr>
  <div>
     
   
  	<h2>Add a menu item</h2>
<p>
  Let's add some delicious food...
    </p>
	
  <form method="post" action="addmenu1.php">
  	
  	<div class="input-group">
  	 
  	  <input type="text" name="vendorname" id = "uname1" placeholder = "Food Title" >
  	</div>
    
    
      	<div class="input-group">
  	  
  	  <textarea id = "uname1" placeholder = "Description" name="vendordescription"></textarea>
  	</div>
    
    
  	<div class="input-group">
  
  	  <select name="vendoraddress" id="uname1" required placeholder = "Type">
        <option>Choose A Type</option>
        <option>Sandwhich</option>
        <option>Meal</option>
        <option>Dessert</option>
        <option>Salad</option>
        <option>Soup</option>
        <option>Cereal</option>
        <option>Side</option>
        <option>Beverage</option>
      </select>
  	</div>
  	<div class="input-group">
  	  
  	  <input type="checkbox" id = "uname1" placeholder = "Breakfast" name="vendorcity"> This is a breakfast option
  	</div>
  	<div class="input-group">
  	 
  	  <input type="text" id = "uname1" placeholder = "Link to Image" name="vendorstate">
  	</div>
    
    
    
    
  	<div class="input-group">
  	  <button type="submit" id="reg1" class="button" name="reg_user">Add Another</button>
      <button type="submit" id="reg1" class="button" name="reg_user">All Done</button>
  	</div>
  
  
  </form>
     <?php include "footer.php"; ?>
</body>
</html>