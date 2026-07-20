<?php require "dbconfig.php" ?>

<!DOCTYPE html >
  <html>
  <head>
    
  <title > GID / WINDSOR FORM TITLE</title> 
    
  <!-- adapts page to mobile style -->
  <meta name = "viewport" content = "width=device-width, initial-scale=1.0" >
    <link rel="stylesheet" type="text/css" href="styles.css">

  <!-- Script to warn about going back -->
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
    
  </head
  <body >
    
   <!-- Kills all open sessions to start fresh --> 
    
  <?php session_start(); session_unset(); session_destroy(); session_write_close(); setcookie(session_name(), '',0, '/');       session_regenerate_id(true); 
  ?> 
    
    
  <div> 
    
  <?php include 'header.php'; ?>
    
  <br>
  <h3 align = "Center" > TITLE GOES HERE </h3> <hr>
  <h5 align = "center" > <font color = "00000" > <i>Write discriptive dialogue here.</i></font> </h5>
  
  <!--form starts here -->
  
  <form method = "post" action = "nextpage.php" >
  <h3>Question one text field</h3> 
  <input type = "text" id = "textfield" name = "textfield" required = "required" Placeholder = "placeholder text" value = "" ><br><br>
    
  <hr>
  <h3>Question two text area</h3> 
  <textarea name = "textarea" id = "textarea" required = "required" value = "Yes" > </textarea><br><br>
    
    
  <hr>
  <h3>Question three radio button</h3> 
  <input type = "radio" id = "button" name = "button1" required = "required" value = "Yes" > Yes <br>
  <input type = "radio" id = "button" name = "button1" value = "No" > No <br><br>
    
    
  <hr>
  <h3>Question four check box</h3> 
    
  <input type = "checkbox" id = "checkbox" name = "box1" required = "required" value = "Yes" > Yes <br>
  <input type = "checkbox" id = "checkbox" name = "box2" value = "No" > No <br><br>
    
    
  <hr>
    
  <h3>Question five manual dropdown</h3> 
  <select id = "dropdown" name = "dropdown" required = "required"> 
    <option disabled selected value >Please Choose</option>
    <option value = "option1" >Option 1</option>
    <option value = "option2" >Option 2</option>
    <option value = "option3" >Option 3</option>
    <option value = "option4" >Option 4</option>
  </select><br><br>
    
    
  <hr>
  <h3>Question six database driven dropdown</h3> 
 
  <?php

//  Connection code goes here
$sql = mysqli_query($dbConn, "SELECT distinct Yardi FROM MainTable order by Yardi");

echo '<select name="autodrop" required>';
echo "<option disabled selected value >Please Choose</option>";

while ($row = mysqli_fetch_array($sql)) {
echo "<option value='". $row['Yardi']. "'>" . $row['Yardi'] ."</option>";
}
    
echo "<option value='Other'>Other</option>";
echo '</select>';
    
?>  
    
    
    
    
    
    <br><br>

  
  <!--Hidden fields-->
  <input type = "hidden" id = "hidden" name = "hidden" value = "" ><br>
  <br>
  
  <input type = "submit" id = "next" value = "Next" > 
    
  </form> 
    
  <?php include 'footer.php'; ?>
  </div> 
  </body>

  </html>