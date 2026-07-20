<?php include_once '../ServerSide/functions.php';
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:33 AM
 */

 $GetExampleHorizontal = new functions();
 $result = $GetExampleHorizontal->CountExampleHorizontal();
 echo $result;

// Close Connection
$GetCloseConnection = new functions();
$close = $GetCloseConnection->CloseConnection();
