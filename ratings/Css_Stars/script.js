/**
 * Created by GoSyntax on 1/24/2020.
 */
/* Css Example */
ExampleCssCount();
function ExampleCssCount(){
    "use strict";
    $.ajax({
        url:'Css_Stars/count.php',
        method:'POST',
        success:function(result){
            $('#CssExampleCount').html(result);
        }
    });
}
$(document).ready(function(){
    "use strict";
    $("select#example-css").change(function(){
        var css_example = $(this).children("option:selected").val();
        $.ajax({
            url:'Css_Stars/insert.php',
            method:'POST',
            data:{css_example:css_example},
            success:function(result){
                $('#msg').fadeIn().html(result);
                setTimeout(function(){
                    $('#msg').fadeOut();
                },2000);
                ExampleCssCount();
            }
        });
    });
});


