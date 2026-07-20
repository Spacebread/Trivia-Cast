/**
 * Created by GoSyntax on 1/24/2020.
 */

/* Example Reversed */
ExampleReversedCount();
function ExampleReversedCount(){
    "use strict";
    $.ajax({
        url:'Example_Reversed/count.php',
        method:'POST',
        success:function(result){
            $('#ExampleReversedCount').html(result);
        }
    });
}
$(document).ready(function(){
    "use strict";
    $("select#example-reversed").change(function(){
        var example_reversed = $(this).children("option:selected").val();
        $.ajax({
            url:'Example_Reversed/insert.php',
            method:'POST',
            data:{example_reversed:example_reversed},
            success:function(result){
                $('#msg').fadeIn().html(result);
                setTimeout(function(){
                    $('#msg').fadeOut();
                },2000);
                ExampleReversedCount();
            }
        });
    });
});

