

<!DOCTYPE html >
  <html>
  <head>

 

    
    <!-- Include Twitter Bootstrap and jQuery: -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha256-U5ZEeKfGNOja007MMD3YBI0A3OSZOQbeG6z2f2Y0hu8=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.css" integrity="sha256-fmMNkMcjSw3xcp9iuPnku/ryk9kaWgrEbfJfKmdZ45o=" crossorigin="anonymous" />    
<script src="//ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.js" integrity="sha256-Cr6N6zNN4bp0OwTQOZ6Z66M2r+2dpy/EwKMCyZ+SOMg=" crossorigin="anonymous"></script>

<!-- Include the plugin's CSS and JS: -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.12/js/bootstrap-multiselect.min.js" integrity="sha256-sbjPu/BSS0cxDCV8mTvXq9Dph3U/ozVAUeYJbsbfqVY=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.12/css/bootstrap-multiselect.css" integrity="sha256-O1jJhOIWWDc3wq75g7aXDl7aEQT2XPkieX/Mz/u4hQ0="crossorigin="anonymous" />

    
    
    
  <title > GID / WINDSOR Property Management Systems User Access Form</title> 
    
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
    
   <script>
    $(function() {

$('#chkveg').multiselect({

includeSelectAllOption: true

});

$('#btnget').click(function() {

alert($('#chkveg').val());

})

});
    
    </script>
    
    
      

      
    
    
    <Style>
    #textfield {

  padding: 10px;
 box-shadow: 5px 5px 8px #888888;
}

    #dropdown {
  
  padding: 10px;
 box-shadow: 5px 5px 8px #888888;
}    
 
      .multiselect-container>li>a>label {
  padding: 4px 20px 3px 20px;
}
 
    </Style>
  </head
  <body >
    
   <!-- Kills all open sessions to start fresh --> 
    
  <?php session_start(); session_unset(); session_destroy(); session_write_close(); setcookie(session_name(), '',0, '/');       session_regenerate_id(true); 
  ?> 
    
    
  <div> 
    
  <?php include 'header.php'; ?>
    
  <br>
  <h3 align = "Center" > PROPERTY MANAGEMENT SYSTEMS <BR>USER ACCESS FORM</h3> <hr>
  <h5 align = "center" > <font color = "00000" > <i>  We require this form be submitted by the Property Manager or a higher authority.
  Self-submissions will not be accepted.
</i></font> </h5>
  
  <!--form starts here -->
    
    

  <form method = "post" action = "nextpage.php" >
    
    
    
    
  <select id = "dropdown2" name = "requestorname" required = "required"> 
    <option disabled selected value >Requestor Name</option>
    <option value = "option1" >Option 1</option>
    <option value = "option2" >Option 2</option>
    <option value = "option3" >Option 3</option>
    <option value = "option4" >Option 4</option>
  </select><br>
    

  

  <input type = "email" id = "textfield" name = "requestoremail" required = "required" Placeholder = "Requestor Email" value = "" ><br>
  <input type = "text" id = "textfield" name = "requestortitle" required = "required" Placeholder = "Requestor Title" value = "" ><br>
  <input type = "text" id = "textfield" name = "requestorphone" required = "required" Placeholder = "Requestor Phone" value = "" ><br>
    
  <select id = "dropdown1" name = "entrytype" required = "required"> 
    <option disabled selected value >Entry Type</option>
    <option value = "option1" >Option 1</option>
    <option value = "option2" >Option 2</option>
    <option value = "option3" >Option 3</option>
    <option value = "option4" >Option 4</option>
  </select><br>
      
  <input type = "text" id = "textfield" name = "textfield" required = "required" Placeholder = "User Name" value = "" ><br>
  <input type = "text" id = "textfield" name = "textfield" required = "required" Placeholder = "Position Title" value = "" ><br>     
  
   
    
    
    
    
    
<script type="text/javascript">
    $(document).ready(function() {
        $('#dropdown').multiselect();
    });
</script>

    
  <select id = "dropdown" name = "entrytype" multiple="multiple"> 
    <option value = "option1" >Option 1</option>
    <option value = "option2" >Option 2</option>
    <option value = "option3" >Option 3</option>
    <option value = "option4" >Option 4</option>
  </select><br>
      
    
    
    
    
    
    
  <hr>  
<h3>Effective Date</h3> 
  <input type = "date" id = "textfield" name = "textfield" required = "required" Placeholder = "" value = "" ><br><br>
      
      <hr> 
      <h3>Systems Required</h3> 
    
  <input type = "checkbox" id = "checkbox" name = "sysreq1" value = "Yardi Voyager" > Yardi Voyager <br>
  <input type = "checkbox" id = "checkbox" name = "sysreq2" value = "Yardi Mobile Maintenance" > Yardi Mobile Maintenance <br>
  <input type = "checkbox" id = "checkbox" name = "sysreq3" value = "Yardi Work Orders Assignee" > Yardi Work Orders Assignee (No Yardi) <br>
  <input type = "checkbox" id = "checkbox" name = "sysreq4" value = "Yardi Procurement" > Yardi Procurement <br>
  <input type = "checkbox" id = "checkbox" name = "sysreq5" value = "Yardi Concierge Plus" > Yardi Concierge Plus <br>
  <input type = "checkbox" id = "checkbox" name = "sysreq6" value = "Rent Cafe CRM" > Rent Cafe CRM <br>
  <input type = "checkbox" id = "checkbox" name = "sysreq7" value = "Rent Cafe Site Manager" > Rent Cafe Site Manager <br>
  <input type = "checkbox" id = "checkbox" name = "sysreq8" value = "LRO" > LRO <br>
    
    
    

  <hr>
  <h3>Notes</h3> 
  <textarea name = "notes" id = "textarea" > </textarea><br><br>
    
    
  <hr>
    <br><br>
    


    
    
  
  <!--Hidden fields-->
  <input type = "hidden" id = "hidden" name = "hidden" value = "" ><br>
  <br>
  
  <input type = "submit" id = "next" value = "SUBMIT" > 
    

    
  <?php include 'footer.php'; ?>
  </div> 
  </body>

  </html>