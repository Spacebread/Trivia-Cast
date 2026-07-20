<?php include_once '../ServerSide/functions.php';
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:33 AM
 */

if(isset($_POST["example_horizontal"])){
    $rating = $_POST["example_horizontal"];

    $GetExampleHorizontal = new functions();
    $result = $GetExampleHorizontal->InsertExampleHorizontal($rating);

    if(isset($result)){
        echo '<div class="alert alert-success"> <strong><i class="fas fa-check-double"></i> Thank You!</strong> For Giving Us '.$rating.' Star.</div>';
    }
}

// Close Connection
$GetCloseConnection = new functions();
$close = $GetCloseConnection->CloseConnection();