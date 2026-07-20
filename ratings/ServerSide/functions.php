<?php

/**
 * Created by PhpStorm.
 * User: GoSyntax
 * Date: 1/24/2020
 * Time: 12:24 AM
 */
class functions
{
    private $conn;

    function __construct()
    {
        include_once 'connection.php';
        $test = new ServerSide();
        $this->conn = $test->connection();
    }

    ////////////// Default Rating ///////////////
    function InsertDefaultRating($rating){
        $stmt = $this->conn->prepare("INSERT INTO default_rating (rating) VALUE (?) ");
        $stmt->execute(array($rating));
        $result = $stmt;
        return $result;
    }

    function CountDefaultRating(){
        $stmt = $this->conn->prepare("SELECT * FROM default_rating");
        $stmt->execute();
        $result = $stmt->rowCount();
        return $result;
    }

    ////////////// CssExample ///////////////
    function InsertCssExample($rating){
        $stmt = $this->conn->prepare("INSERT INTO css_example (rating) VALUE (?) ");
        $stmt->execute(array($rating));
        $result = $stmt;
        return $result;
    }

    function CountCssExample(){
        $stmt = $this->conn->prepare("SELECT * FROM css_example");
        $stmt->execute();
        $result = $stmt->rowCount();
        return $result;
    }

    ////////////// Current Rating ///////////////
    function InsertCurrentRating($rating){
        $stmt = $this->conn->prepare("INSERT INTO current_rating (rating) VALUE (?) ");
        $stmt->execute(array($rating));
        $result = $stmt;
        return $result;
    }

    function CountCurrentRating(){
        $stmt = $this->conn->prepare("SELECT * FROM current_rating");
        $stmt->execute();
        $result = $stmt->rowCount();
        return $result;
    }

    ////////////// Example Square ///////////////
    function InsertExampleSquare($rating){
        $stmt = $this->conn->prepare("INSERT INTO example_square (rating) VALUE (?) ");
        $stmt->execute(array($rating));
        $result = $stmt;
        return $result;
    }

    function CountExampleSquare(){
        $stmt = $this->conn->prepare("SELECT * FROM example_square");
        $stmt->execute();
        $result = $stmt->rowCount();
        return $result;
    }

    ////////////// Example Reversed ///////////////
    function InsertExampleReversed($rating){
        $stmt = $this->conn->prepare("INSERT INTO example_reversed (rating) VALUE (?) ");
        $stmt->execute(array($rating));
        $result = $stmt;
        return $result;
    }

    function CountExampleReversed(){
        $stmt = $this->conn->prepare("SELECT * FROM example_reversed");
        $stmt->execute();
        $result = $stmt->rowCount();
        return $result;
    }

    ////////////// Example Horizontal ///////////////
    function InsertExampleHorizontal($rating){
        $stmt = $this->conn->prepare("INSERT INTO example_horizontal (rating) VALUE (?) ");
        $stmt->execute(array($rating));
        $result = $stmt;
        return $result;
    }

    function CountExampleHorizontal(){
        $stmt = $this->conn->prepare("SELECT * FROM example_horizontal");
        $stmt->execute();
        $result = $stmt->rowCount();
        return $result;
    }

    function CloseConnection(){
        $this->conn = null;
        return $this->conn;
    }



}