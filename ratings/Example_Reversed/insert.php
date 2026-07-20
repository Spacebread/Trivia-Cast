<?php include_once '../ServerSide/functions.php';
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:33 AM
 */

if(isset($_POST["example_reversed"])){
    $rating = $_POST["example_reversed"];

    $GetExampleReversed = new functions();
    $result = $GetExampleReversed->InsertExampleReversed($rating);

    if(isset($result)){
        echo '<div class="alert alert-success"> <strong><i class="fas fa-check-double"></i> Thank You!</strong> For Giving Us '.$rating.'.</div>';
    }
}

// Close Connection
$GetCloseConnection = new functions();
$close = $GetCloseConnection->CloseConnection();