$('document').ready(function(){
 var code2_state = false;

 $('#code2').on('blur', function(){
  var code2 = $('#code2').val();
  if (code2 == '') {
  	code2_state = false;
  	return;
  }
  $.ajax({
    url: 'index.php',
    type: 'post',
    data: {
    	'code2_check' : 1,
    	'code2' : code2,
    },
    success: function(response){
      if (response == 'taken' ) {
      	code2_state = false;
      	$('#code2').parent().removeClass();
      	$('#code2').parent().addClass("form_error");
      	$('#code2').siblings("span").text('Sorry... Code already taken');
      }else if (response == 'not_taken') {
      	code2_state = true;
      	$('#code2').parent().removeClass();
      	$('#code2').parent().addClass("form_success");
      	$('#code2').siblings("span").text('Code available');
      }
    }
  });
 });		


 $('#sub1').on('click', function(){
 	var code2 = $('#code2').val();

 	if (code2_state == false ) {
	  $('#error_msg').text('Fix the errors in the form first');
	}else{
      // proceed with form submission
      $.ajax({
      	url: 'index.php',
      	type: 'post',
      	data: {
      		'save' : 1,

      		'code2' : code2,

      	},
      	success: function(response){
      		alert('user saved');
      		$('#code2').val('');


      	}
      });
 	}
 });
});
