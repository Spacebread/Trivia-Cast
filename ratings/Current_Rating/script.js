/**
 * Created by GoSyntax on 1/24/2020.
 */

/* Current Rating */
CurrentRatingCount();
function CurrentRatingCount(){
    "use strict";
    $.ajax({
        url:'Current_Rating/count.php',
        method:'POST',
        success:function(result){
            $('#CurrentRatingCount').html(result);
        }
    });
}
$(document).ready(function(){
    "use strict";
    $("select#example-fontawesome-o").change(function(){
        var current_rating = $(this).children("option:selected").val();
        $.ajax({
            url:'Current_Rating/insert.php',
            method:'POST',
            data:{current_rating:current_rating},
            success:function(result){
                $('#msg').fadeIn().html(result);
                setTimeout(function(){
                    $('#msg').fadeOut();
                },2000);
                CurrentRatingCount();
            }
        });
    });
});

