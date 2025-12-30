<?php
    $server = "localhost";
    $name = "root";
    $password = "";
    $dbname ="crud";

    $conn = new mysqli($server, $name, $password, $dbname);

    if(!$conn){
        die("Something is wrong");
    }
?>