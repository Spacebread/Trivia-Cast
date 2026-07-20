<?php include_once '../ServerSide/functions.php';
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:33 AM
 */

 $GetExampleSquare = new functions();
 $result = $GetExampleSquare->CountExampleSquare();
 echo $result;

// Close Connection
$GetCloseConnection = new functions();
$close = $GetCloseConnection->CloseConnection();
