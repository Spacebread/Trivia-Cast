<?php require "dbconfig.php" ?>

<!DOCTYPE html >
  <html>
  <head>
    
  <title > GID / WINDSOR TABLE TITLE</title> 
    
  <!-- adapts page to mobile style -->
  <meta name = "viewport" content = "width=device-width, initial-scale=1.0" >
    <link rel="stylesheet" type="text/css" href="dstyles.css">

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
    
  <div> 
    
  <?php include 'header.php'; ?>
    
  <br>
  <h3 align = "Center" > TITLE GOES HERE </h3>
 
  
<hr>
    


<p>Use this area to enter details about the table content.</p>


<div style="overflow-x:auto;">
  <table>
    <tr>
      <th>First Name</th>
      <th>Last Name</th>
      <th>Points</th>
      <th>Points</th>
      <th>Points</th>
      <th>Points</th>
      <th>Points</th>
      <th>Points</th>
      <th>Points</th>
      <th>Points</th>
      <th>Points</th>
      <th>Points</th>
    </tr>
    <tr>
      <td>Jill</td>
      <td>Smith</td>
      <td>50</td>
      <td>50</td>
      <td>50</td>
      <td>50</td>
      <td>50</td>
      <td>50</td>
      <td>50</td>
      <td>50</td>
      <td>50</td>
      <td>50</td>
    </tr>
    <tr>
      <td>Eve</td>
      <td>Jackson</td>
      <td>94</td>
      <td>94</td>
      <td>94</td>
      <td>94</td>
      <td>94</td>
      <td>94</td>
      <td>94</td>
      <td>94</td>
      <td>94</td>
      <td>94</td>
    </tr>
    <tr>
      <td>Adam</td>
      <td>Johnson</td>
      <td>67</td>
      <td>67</td>
      <td>67</td>
      <td>67</td>
      <td>67</td>
      <td>67</td>
      <td>67</td>
      <td>67</td>
      <td>67</td>
      <td>67</td>
    </tr>
  </table>
</div>
          
    
    
    
    
    
    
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