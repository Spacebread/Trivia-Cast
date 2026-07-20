<?php
session_start();
require_once dirname(__FILE__) . '/../config/WebPro_VoteItUp_Configuration.php';

class WebProBase {

	public function RequireLogin() {
		if(!$this->IsLogged()) {
			echo "NotLogged";
			exit;
		}
	}
	
	public function IsLogged() {
		return $_SESSION[logged] == true;
	}
	
	public function Login($u, $p) {
		global $usernameVoteItUp;
		global $passwordVoteItUp;
		if ($usernameVoteItUp==$u && $passwordVoteItUp==$p) {
			$_SESSION[logged] = true;
		}
	}
}

?>