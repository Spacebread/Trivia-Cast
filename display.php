<!DOCTYPE>
<html>
<?php require 'dbconfig.php';?>
<noscript>
This site needs JavaScript activated to work.
<style> div { display:none; } </style>
</noscript>
<head>
<title>MY TRIVIA CAST</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="jquery-3.1.1.min.js" type="text/javascript"></script>

<style>
    body {

      background-color: lightyellow;
      background-size: 100%;
      background-repeat: no-repeat;
      position: relative;
      background-attachment: fixed;
    }


    div {
      max-width: 100%;
      margin: auto;
      border-radius: 15px;
      padding: 20px;
      background: lightyellow;
    }

    .center-div {
      margin: 0 auto;
      width: 100px;
    }



    /* Container holding the image and the text */

    .container {
      position: relative;
      text-align: center;
      color: RED;
    }

    /* Centered text */

    .centered {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }


  .center {
  display: flex;
  justify-content: center;
  align-items: center;
}

.fade-in-text {
  display: inline-block;
  font-family: Arial, Helvetica, sans-serif;
  font-size: 150px;
  color: black;
  animation: fadeIn linear 10s;
  -webkit-animation: fadeIn linear 10s;
  -moz-animation: fadeIn linear 10s;
  -o-animation: fadeIn linear 10s;
  -ms-animation: fadeIn linear 10s;
}

@keyframes fadeIn {
  0% {opacity:0;}
  100% {opacity:1;}
}

@-moz-keyframes fadeIn {
  0% {opacity:0;}
  100% {opacity:1;}
}

@-webkit-keyframes fadeIn {
  0% {opacity:0;}
  100% {opacity:1;}
}

@-o-keyframes fadeIn {
  0% {opacity:0;}
  100% {opacity:1;}
}

@-ms-keyframes fadeIn {
  0% {opacity:0;}
  100% {opacity:1;}
}

</style>

<script>
$(document).ready(function(){
   $("#code2").keyup(function(){
      var code2 = $(this).val().trim();
      if(code2 != ''){
         $.ajax({
            url: 'ajaxfile.php',
            type: 'post',
            data: {code2: code2},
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

<body style ="font-family: arial;" >


<?php session_start(); ?>

<!-- SQL Loop Start -->

<?php
$questarray = '';
$ansarray = '';


$tsqlA = mysqli_query($con, "SELECT * FROM `trivia` ORDER BY RAND()");
while ($row = mysqli_fetch_array($tsqlA))
{
$question = $row['question'];
$answer = $row['answer'];

$questarray = $questarray.'"'.$question.'",';
$ansarray = $ansarray.'"'.$answer.'",';

}
$questarray = $questarray.'"END"';
$ansarray = $ansarray.'"END"';

?>

<!-- SQL Loop End -->


<!-- Script loop start-->



<!-- question -->
<div class="center" style="overflow-x:auto; padding-top: 10%;">
<span style="font-size: 60px; text-align: center;" id="question" class="fade-in-text">
<b><?php echo $question; ?></b>
</span>
</div>

<!-- answer -->
<div class="center" style="overflow-x:auto;">
<span  style="font-size: 50px; text-align: center; display: none; color: purple;" id="answer" class="fade-in-text" >
<b><i>Answer: <?php echo $answer; ?></i></b>
</span>
</div>
<!-- scripts -->
<!--Tap the circle to start and stop the timer-->
<div class="center">
<p style="font-size: 20px;"> You Have <span id="countdowntimer">30 </span> Seconds To Answer</p>



<script type="text/javascript">

const numbers = new Array(<?php echo $questarray; ?>);
const numbersa = new Array(<?php echo $ansarray; ?>);


var quest = document.getElementById("question");
var ans = document.getElementById("answer");



myLoop();                   //  start the loop

var i = 1;                  //  set your counter to 1

function myLoop() {         //  create a loop function
  setTimeout(function() {   //  call a 3s setTimeout when the loop is called
    quest.textContent = numbers[i];
    ans.textContent = numbersa[i];
   document.getElementById("answer").style.display = "none";
    i++;                    //  increment the counter
    if (i < 4) {           //  if the counter < 10, call the loop function
      myLoop();             //  ..  again which will trigger another
    }                       //  ..  setTimeout()
  }, 40000)

if(i > 1){

  myLoop2();

} else {
   count();//  triggers answer count
}
}

var x = 1;                  //  set your counter to 1

function myLoop2() {         //  create a loop function
  setTimeout(function() {   //  call a 3s setTimeout when the loop is called
    quest.textContent = 'TIME IS UP';

   document.getElementById("answer").style.display = "none";
    x++;                    //  increment the counter
    if (x < 1) {           //  if the counter < 10, call the loop function
      myLoop2();             //  ..  again which will trigger another
    }                       //  ..  setTimeout()
  }, 5000)

   count();//  triggers answer count
}




function count() {
    var timeleft = 30;
    var downloadTimer = setInterval(function(){
    timeleft--;
    document.getElementById("countdowntimer").textContent = timeleft;

    if(timeleft == 5){

       document.getElementById("answer").style.display = "block";
    }

    if(timeleft <= 0)
        clearInterval(downloadTimer);

    },1000);
}

</script>


</div>
</body>


