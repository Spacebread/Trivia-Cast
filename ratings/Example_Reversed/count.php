<?php include_once '../ServerSide/functions.php';
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:33 AM
 */

 $GetExampleReversed = new functions();
 $result = $GetExampleReversed->CountExampleReversed();
 echo $result;

// Close Connection
$GetCloseConnection = new functions();
$close = $GetCloseConnection->CloseConnection();