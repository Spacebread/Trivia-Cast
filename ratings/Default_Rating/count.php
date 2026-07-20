<?php include_once '../ServerSide/functions.php';
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:33 AM
 */

 $GetDefaultRating = new functions();
 $result = $GetDefaultRating->CountDefaultRating();
 echo $result;

// Close Connection
$GetCloseConnection = new functions();
$close = $GetCloseConnection->CloseConnection();
