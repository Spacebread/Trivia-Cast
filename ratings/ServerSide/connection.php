<?php
/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:22 AM
 */
class ServerSide{
    private $conn;
    function connection(){
        include_once 'define.php';
        try {
            $this->conn = new PDO(DB_HOST,DB_USER,DB_PASSWORD);
            // set the PDO error mode to exception
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $e)
        {
            echo "Connection failed: " . $e->getMessage();
        }
        return $this->conn;
    }
}