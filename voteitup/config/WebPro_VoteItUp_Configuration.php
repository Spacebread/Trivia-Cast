<?php

// WebPro VoteItUp Configuration File
// WebPro 2011
global $hostname, $username, $password, $dbname, $storage, $urlVoteItUp;

// Configure VoteItUp URL
$urlVoteItUp = "http://www.chowcat.com/voteitup/";

// Storage (allowed values "File" or "MySql")
$storage  = "File";

// Configure DataBase (Only if $storage = "MySql")
$hostname="localhost";
$username="YourUsername";
$password="YourPassword";
$dbname="YourDatabaseName";
			
			
// Internal Code - DO NOT EDIT!
require_once dirname(__FILE__) . '/../core/WebPro_Storage.php';
global $voteitup;
$voteitup = WebPro_Storage::GetInstance();

?>