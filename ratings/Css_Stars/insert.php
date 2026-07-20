<?php include_once '../ServerSide/functions.php';
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:33 AM
 */

if(isset($_POST["css_example"])){
    $rating = $_POST["css_example"];

    $GetCssExample = new functions();
    $result = $GetCssExample->InsertCssExample($rating);

    if(isset($result)){
        echo '<div class="alert alert-success"> <strong><i class="fas fa-check-double"></i> Thank You!</strong> For Giving Us '.$rating.' Star.</div>';
    }
}
// Close Connection
$GetCloseConnection = new functions();
$close = $GetCloseConnection->CloseConnection();