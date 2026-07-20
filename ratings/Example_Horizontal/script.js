/**
 * Created by GoSyntax on 1/24/2020.
 */

/* Example Horizontal */
ExampleHorizontalCount();
function ExampleHorizontalCount(){
    "use strict";
    $.ajax({
        url:'Example_Horizontal/count.php',
        method:'POST',
        success:function(result){
            $('#ExampleHorizontalCount').html(result);
        }
    });
}
$(document).ready(function(){
    "use strict";
    $("select#example-horizontal").change(function(){
        var example_horizontal = $(this).children("option:selected").val();
        $.ajax({
            url:'Example_Horizontal/insert.php',
            method:'POST',
            data:{example_horizontal:example_horizontal},
            success:function(result){
                $('#msg').fadeIn().html(result);
                setTimeout(function(){
                    $('#msg').fadeOut();
                },2000);
                ExampleHorizontalCount();
            }
        });
    });
});

