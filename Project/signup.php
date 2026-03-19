<?php
require_once("connection.php");



 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="signstyle.css">
</head>
<body>
    <div class= contain>
    <h1 class = "loffy">Sign Up</h1>
    <h4 class = "loff">Dzey@Arcel <br>est.1504 </h4>

    </div>
    <div class="container">
        

        <form action="index.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" name="submit">Sign Up</button>
      
        <p>Already have an account? <a href="index.php">Login here</a></p>
        </form>
    </div>
    <?php 
    
    if (isset($_POST["submit"])) {

        $username = $_POST["username"];
        $password = $_POST["password"];

        $sql = "INSERT INTO user (username, password)
        
                VALUES ('$username', '$password') ";
    
    $conn->query($sql);
}
    
    ?>
</body>
</html>
