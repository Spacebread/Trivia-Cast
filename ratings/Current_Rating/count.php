<?php include_once '../ServerSide/functions.php';
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:33 AM
 */

 $GetCurrentRating = new functions();
 $result = $GetCurrentRating->CountCurrentRating();
 echo $result;

// Close Connection
$GetCloseConnection = new functions();
$close = $GetCloseConnection->CloseConnection();