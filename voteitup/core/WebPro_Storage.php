<?php
// Storage Classes
// by WebPro Components 2011


require_once dirname(__FILE__) . '/WebPro_Base.php';

define('VOTES_DIR', dirname(__FILE__) . '/../votes/');


class WebPro_Storage extends WebProBase {		
	
	private function __construct() {}  	
	
	public static function GetInstance() {			
		return new WebPro_Storage();
	}
	
	public function Increment($id) {
		$this->Get($id)->Increment();
	}
	
	public function Decrement($id) {
		$this->Get($id)->Decrement();
	}		
		
	public function Get($id) {	
		global $storage;
		
		if ((trim($id)) == "") $id="nonexistentElement";
		
		$voteClass = "WebPro_Vote_" . $storage;		
		return new $voteClass($id);
	}
	
  
  
  	public function GenerateButtons2($id, $message) {
	
		global $urlVoteItUp;		
		
		$theme = 1;		
		$urlTheme = $urlVoteItUp.'themes/theme'.$theme;
		
		$element = $this->Get($id);
	
	
		if ($element->HasAlreadyVoted()) {
			$divContent = $this->FormatMessage($element, $message);
		}
		else {
			$message  = urlencode($message);
			$urlUp    = "$urlTheme/images/voteup.gif";
			$urlDown  = "$urlTheme/images/votedown.gif";
			
			$divContent =  "<form method=\"POST\" name=\"voteUpForm\" class=\"voteForm\" />
								<input type=\"hidden\" name=\"javascriptDisabled\"  value=\"true\" />
								<input type=\"hidden\" name=\"elementId\" value=\"$id\" />
								<input type=\"hidden\" name=\"message\"   value=\"$message\" />
								<input type=\"hidden\" name=\"buttonState\" value=\"normalState\" />
								<input type=\"text\" name=\"message\"  read only value=\"No reviews yet\" />

								
							</form>";
							
		}
		
		return '<div class="voteitupDiv">'.$divContent.'</div>'. $noScript;
	}
  
  
  
  
  
  
  
  
  
  
  
  
	public function GenerateButtons($id, $message) {
	
		global $urlVoteItUp;		
		
		$theme = 1;		
		$urlTheme = $urlVoteItUp.'themes/theme'.$theme;
		
		$element = $this->Get($id);
	
	
		if ($element->HasAlreadyVoted()) {
			$divContent = $this->FormatMessage($element, $message);
		}
		else {
			$message  = urlencode($message);
			$urlUp    = "$urlTheme/images/voteup.gif";
			$urlDown  = "$urlTheme/images/votedown.gif";
			
			$divContent =  "<form method=\"POST\" name=\"voteUpForm\" class=\"voteForm\" />
								<input type=\"hidden\" name=\"javascriptDisabled\"  value=\"true\" />
								<input type=\"hidden\" name=\"elementId\" value=\"$id\" />
								<input type=\"hidden\" name=\"message\"   value=\"$message\" />
								<input type=\"hidden\" name=\"buttonState\" value=\"normalState\" />
								
								<input type=\"submit\" name=\"mode\" value=\"0\" title=\"Vote up\" class=\"buttonUp\" />
								<input type=\"submit\" name=\"mode\" value=\"1\" title=\"Vote down\" class=\"buttonDown\" />
								
							</form>";
							
		}
		
		return '<div class="voteitupDiv">'.$divContent.'</div>'. $noScript;
	}
	
	public function FormatMessage($element, $message, $html=true) {
	
		$up = $element->TotalUp();
		$down = $element->TotalDown();
		$total = $up+$down;
		$percentUp = round($up/$total*100,0);
		$percentDown = 100-$percentUp;

		$message = str_replace("{%UP}", $percentUp . "%", $message);
		$message = str_replace("{%DOWN}", $percentDown . "%", $message);
		$message = str_replace("{UP}", $up, $message);
		$message = str_replace("{DOWN}", $down, $message);
		$message = str_replace("{TOTAL}", $total, $message);
		
		if ($html)
			$message = '<span style="font-size:10px;font-weight:bold;">' . $message . "</span>";
		
		return $message;
	}
}

abstract class WebPro_Vote_Base extends WebProBase {
	
	protected $up;
	protected $down;
	protected $id;
	
	public function __construct($id) {
		$this->id = $id;
		$this->load();
	}  	
	
	protected abstract function load();
	protected abstract function save();	
	public abstract function HasAlreadyVoted();
	
	public function Increment() {
		if ($this->HasAlreadyVoted()) return;
		$this->up++;
		$this->save();	
	}
	
	public function Decrement() {
		if ($this->HasAlreadyVoted()) return;
		$this->down++;
		$this->save();
	}
		
	public function TotalUp() {
		return $this->down;
	}
	
	public function TotalDown() {
		return $this->up;
	}
}


class WebPro_Vote_File extends WebPro_Vote_Base {
	
	protected function load() {
	
		$text = @file_get_contents(VOTES_DIR . $this->id . '.vot');
		
		if ($text) {
			$votes = explode(",", $text);
			$this->down = (int) $votes[0];
			$this->up   = (int) $votes[1];
		}
		else {
			$this->down = 0;
			$this->up   = 0;		
		}
	}	
		
	protected function save() {	
			
		$h = @fopen(VOTES_DIR . $this->id . '.vot', 'w');
		@fwrite($h, $this->down . "," . $this->up);
		@fclose($h);
		
		$this->storeIp();
	}	
	
	public function HasAlreadyVoted() {
		
		$ip = $_SERVER['REMOTE_ADDR'];		
		$alreadyVoted = @file_get_contents(VOTES_DIR . "ips_".$this->id.".log");	
		
		$pos = strpos($alreadyVoted, $ip);

		if($pos === false) {
		  return false;
		}
		else {
		 return true;
		}		
	}
	
	private function storeIp() {
		$ip = $_SERVER['REMOTE_ADDR'];

		$h = @fopen(VOTES_DIR . "ips_".$this->id.".log", 'a');
		@fwrite($h, $ip . "\r\n");
		@fclose($h);
	}
}


class WebPro_Vote_MySql extends WebPro_Vote_Base {
	
	private $connection;
		
	private function connect() {

		global $hostname, $username, $password, $dbname;
		
		$c  = @mysql_connect($hostname, $username, $password) OR DIE ("Vote It Up, Unable to connect to database.");
		@mysql_select_db($dbname, $c);
		
		$this->connection = $c;
	}
	
	private function query($sql) {		
		return @mysql_query($sql, $this->connection);	
	}
	
	private function getRow($result) {
		return @mysql_fetch_array($result);
	}
	
	protected function load() {		
		$this->connect();
		
		$sql = "CREATE TABLE `VIU_Votes` (
				  `id` varchar(255) NOT NULL,
				  `up` int(10) unsigned NOT NULL,
				  `down` int(10) unsigned NOT NULL,
				  PRIMARY KEY  (`id`)
				) ENGINE=MyISAM DEFAULT CHARSET=utf8;";
					   
	    $this->query($sql);

		$sql = "CREATE TABLE `VIU_Ips` (
				`id` VARCHAR( 255 ) NOT NULL ,
				`ip` VARCHAR( 15 ) NOT NULL ,
				`date` DATE NOT NULL ,
				PRIMARY KEY (  `id` ,  `ip` )
				) ENGINE = MYISAM";
					   
	    $this->query($sql);
		
		$sql = "SELECT up, down FROM VIU_Votes WHERE id='".$this->id."'";
		$result = $this->query($sql);		
		$row = $this->getRow($result);
		
		$this->down = (int) $row["down"];
		$this->up   = (int) $row["up"];		
	}	
		
	protected function save() {				
		$id   = $this->id;
		$up   = $this->up;
		$down = $this->down;
	
		$sql = "INSERT INTO VIU_Votes (id, up, down) VALUES ('$id', $up, $down)";
		$this->query($sql);
		
		$sql = "UPDATE VIU_Votes up=$up, down=$down WHERE id='$id'";
		$this->query($sql);
		
		$this->storeIp();
	}	
	
	private function storeIp() {
		$ip = $_SERVER['REMOTE_ADDR'];
		$id   = $this->id;

		$sql = "INSERT INTO VIU_Ips (id, ip, date) VALUES ('$id', '$ip', CURDATE())";
		$this->query($sql);
	}
	
	public function HasAlreadyVoted() {		
		$ip  = $_SERVER['REMOTE_ADDR'];		
		$id   = $this->id;
		
		$sql = "SELECT COUNT(*) AS c FROM VIU_Ips WHERE ip='$ip' AND id='$id' LIMIT 1";
		$row = $this->getRow($this->query($sql));
		
		return ((int) $row["c"]) > 0;		
	}
}




	
$voteitup = WebPro_Storage::GetInstance();

$javascriptDisabled  = $_POST["javascriptDisabled"] == "true";

if ($javascriptDisabled)
	$data = $_POST;
else
	$data = $_GET;

if ($data["elementId"] != "") {
	$id      = "" . $data["elementId"];
	$message = "" . urldecode($data["message"]);
	$mode    = (int) $data["mode"];
	$element = $voteitup->Get($id);
	
	if ($mode == 0)
		$element->Decrement($id);
	else
		$element->Increment($id);
		
	// return JSON structure if Javascript is enabled on the client side
	if (!$javascriptDisabled) {
		$message = $voteitup->FormatMessage($element, $message, false);
		echo '{"error":"no", "message": "'.$message.'"}';
		exit;
	}
}
	

?>