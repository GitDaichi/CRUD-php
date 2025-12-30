<?php
    require_once "connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud Practice</title>
</head>
<body>
    <div class="container">
        <?php
        if(isset($_POST["submit"]))
        {
            $id = $_POST["id"];
            $name = $_POST["name"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $section = $_POST["section"];
            $year = $_POST["year"];

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            if(empty($name) OR empty($email) OR empty($password) OR empty($section) OR empty($year)){
                    echo "Something is missing";
                }   
            else{
                $sql = "INSERT INTO `students`(`fullName`,`password`, `email`, `section`, `year`, `id`) 
                        VALUES ('$name','$passwordHash','$email','$section','$year', '$id')";
                
                if($conn->query($sql)){
                    echo "Success";
                }else{
                    $conn->error;
                }
            } 
                
        }
        if(isset($_POST["update"])){
           header("Location: update.php");
        }
        ?>
        <form action="index.php" method="post" autocomplete="off">
            <input type="hidden" name="id"> 
            <label for="name">Full Name:</label>
            <input type="text" name="name">
            <br>
            <label for="email">Email:</label>
            <input type="email" name="email">
            <br>
            <label for="password">Password:</label>
            <input type="password" name="password">
            <br>
            <label for="section">Section:</label>
            <input type="text" name="section">
            <br>
            <label for="year">Year:</label>
            <input type="text" name="year">
            <br>
            <input type="submit" value="Add" name="submit">
            
            

        </form>
        <div class="display-content">


            <table>
                <tr>
                    <th>Name:</th>
                    <th>Email:</th>
                    <th>Section:</th>
                    <th>Year:</th>
                    <th>Date Created:</th>
                    <th> Action </th>
                </tr>
                    <?php
                    $sql = "SELECT * FROM `students`";
                    $result = $conn->query($sql);


                    while($row = $result->fetch_assoc()){
                        echo "<tr>";
                        echo "<td>" . $row['fullName'] . "</td>";
                        echo "<td>" . $row['email'] . " </td>";
                        echo "<td>" . $row['section'] . " </td>";
                        echo "<td>" . $row['year'] . " </td>";
                        echo "<td>" . $row['create_at'] . " </td>";
                        echo "<td><a href='update.php?id=" . $row['id'] . "'>Update</a></td>";
                        echo "<td><a href='delete.php?id=" . $row['id'] . "'>Delete</a></td>";
                        echo "</tr>";
                        
                    }
                    
                    ?>
                    
               

            </table>
        </div>
    </div>
</body>
</html>