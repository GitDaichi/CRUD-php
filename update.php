<?php
    require_once 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    if(isset($_GET["id"])){
        $id = $_GET["id"];

        $sql = "SELECT * FROM `students` WHERE `id` = '$id'";
        $result = $conn->query($sql);

        if($result->num_rows > 0) {
           $row = $result->fetch_assoc();
        }else{
            echo "No Record found";
        }
    
    }
   

    
    if(isset($_POST["Update"])){

        $id = $_POST["id"];
        $name = $_POST["name"];
        $email = $_POST["email"];
        $section = $_POST["section"];
        $year = $_POST["year"];

        $sql = "UPDATE `students` SET `fullName`='$name',`email`='$email',`section`='$section',`year`='$year'
                WHERE `id` = '$id'";

        $query = $conn->query($sql);
      
        if($conn->query($sql) === TRUE){
            echo "Successfully Recorded";

            $updated = $conn->query("SELECT * FROM `students` WHERE `id` = '$id'");
            if($updated->num_rows > 0){
                $row = $updated->fetch_assoc();
                header ('Location: index.php');
            }
           
        }else{
            echo "Data is not recorded";
        }   
    }
    
    ?>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?php echo $row["id"];?>">
        <br>
        <input type="text" name="name" value="<?php echo $row["fullName"];?>">
        <br>
        <input type="email" name="email" value="<?php echo $row["email"];?>">
        <br>
        <input type="text" name="section" value="<?php echo $row["section"];?>">
        <br>
        <input type="text" name="year" value="<?php echo $row["year"];?>">
        <br>
        <input type="submit" value="Update" name="Update">
        <a href="<?php echo 'index.php';?>">Go back</a>
        
    </form>
</body>
</html>