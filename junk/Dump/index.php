<!doctype html>
<html>
    <head>
        <title>Check username availability with jQuery and AJAX</title>
        <script src="jquery-3.1.1.min.js" type="text/javascript"></script>

        <script>
            $(document).ready(function(){

                $("#txt_username").keyup(function(){

                    var username = $(this).val().trim();
            
                    if(username != ''){
            
                       
            
                        $.ajax({
                            url: 'ajaxfile.php',
                            type: 'post',
                            data: {username: username},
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
    <body>

        <div>
            <input type="text" class="textbox" id="txt_username" name="txt_username" placeholder="Enter Username" />
            <!-- Response -->
            <div id="uname_response" ></div>
        </div>

    </body>
</html>