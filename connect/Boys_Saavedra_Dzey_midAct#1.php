<?php
$servername = "localhost";
$username = "root";
$password = "";


$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {die. ("Connected failed" . $conn->connect_error);}

$sql = "CREATE DATABASE SaavedraDB";
if ($conn->query($sql) === TRUE) {echo"db created";} 

$conn->select_db("SaavedraDB");


$sqli = "CREATE TABLE Student(
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lastname VARCHAR(30) NOT NULL,
    firstname VARCHAR(30) NOT NULL,
    middle VARCHAR(50),
    age INT(50),
    addresses VARCHAR(50),
    birthday VARCHAR(50),
    height VARCHAR(50),
    weight VARCHAR(50),
    bloodtype VARCHAR(50),
    favoritecolor VARCHAR(50),
    favoritefood VARCHAR(50))";

if ($conn->query($sqli) === TRUE) {
    echo "Table Created"; }
    else
    {echo "Table not created". $conn->error; } 

   

                


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="container">
    
        <form action="Boys_Saavedra_Dzey_midact2.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" name="submit">Sign Up</button>
      
       
        </form>
    </div>
    
</body>
</html>