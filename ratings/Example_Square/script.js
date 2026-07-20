/**
 * Created by GoSyntax on 1/24/2020.
 */

/* Example Square */
ExampleSquareCount();
function ExampleSquareCount(){
    "use strict";
    $.ajax({
        url:'Example_Square/count.php',
        method:'POST',
        success:function(result){
            $('#ExampleSquareCount').html(result);
        }
    });
}
$(document).ready(function(){
    "use strict";
    $("select#example-square").change(function(){
        var example_square = $(this).children("option:selected").val();
        $.ajax({
            url:'Example_Square/insert.php',
            method:'POST',
            data:{example_square:example_square},
            success:function(result){
                $('#msg').fadeIn().html(result);
                setTimeout(function(){
                    $('#msg').fadeOut();
                },2000);
                ExampleSquareCount();
            }
        });
    });
});

