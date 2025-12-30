<?php
    require 'connection.php';

    if(!$conn){
        die ("Something is Wrong");
    }

    if(isset($_GET["id"])){
        $id = $_GET["id"];
        echo $id;

        $sql = "DELETE  FROM `students` WHERE `id` = '$id'";

        $result = $conn->query($sql);
        if($result === TRUE){
            header ('Location: index.php');
        }
    }


?>