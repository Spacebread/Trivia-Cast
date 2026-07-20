var VoteItUpURL = "http://www.chowcat.com/voteitup/";

jQuery().ready(function() {
	 setupEvents();
});

function setupEvents() {

	var forms = jQuery('form[name^="vote"]');
	
	forms.submit(function() {
		return false;
	});
	
	jQuery('div.voteitupDiv').find('input[name=mode]').hover(
		function() {
			jQuery(this).stop().animate({"opacity": "1"}, 350);
		},
		function() {
			jQuery(this).stop().animate({"opacity": "0.75"}, 350);
		}
	);
	
	jQuery('div.voteitupDiv').find('input[name=mode]').css({ opacity: 0.75 });
	
	jQuery('div.voteitupDiv').find('input[name=mode]').click(
		function(){
			
			myself      = jQuery(this);
			myParent    = myself.parents('div.voteitupDiv');
					
			buttonState = myParent.find('input[name=buttonState]').val();
			mode        = myself.val();
			id          = myParent.find('input[name=elementId]').val();
			theMessage  = myParent.find('input[name=message]').val();
						
			switch (buttonState) {
				case'normalState':
					url = VoteItUpURL+'vote.php'+ '?' + Math.round(new Date().getTime());

					jQuery.getJSON(url, 
						{
							elementId: id,
							message: theMessage,
							mode: mode
						},							
					function(data) {
						myParent.html(data.message);
					});
					
					break;
			}
				
		});
	
}
