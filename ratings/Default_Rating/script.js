/**
 * Created by GoSyntax on 1/24/2020.
 */

/* Default rating */
DefaultRatingCount();
function DefaultRatingCount(){
    "use strict";
    $.ajax({
        url:'Default_Rating/count.php',
        method:'POST',
        success:function(result){
            $('#DefaultRatingCount').html(result);
        }
    });
}
$(document).ready(function(){
    "use strict";
    $("select#example-fontawesome").change(function(){
        var default_rating = $(this).children("option:selected").val();
        $.ajax({
            url:'Default_Rating/insert.php',
            method:'POST',
            data:{default_rating:default_rating},
            success:function(result){
                $('#msg').fadeIn().html(result);
                setTimeout(function(){
                    $('#msg').fadeOut();
                },2000);
                DefaultRatingCount();
            }
        });
    });
});

