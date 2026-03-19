<?php 
$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);


if ($conn->connect_error) {
    ("Connection failed: " . $conn->connect_error);

}


if (isset($_POST["submit"])) {

    $subject = $_POST["subject"];
    $dbname = $_POST["DBname"];
    $tbname = $_POST["tbname"];

  $sql = "CREATE DATABASE IF NOT EXISTS `$dbname`";

    if ($conn->query($sql)) {
        echo "$dbname Database created successfully<br>";
    } else {
        echo "Error creating database: " . $conn->error . "<br>";
    }  

 
    $sqltb = "CREATE TABLE IF NOT EXISTS `$tbname`  (
    id INT(6)AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(30) NOT NULL)"; 

    $conn->select_db($dbname);
    
    if ($conn->query($sqltb) === TRUE) {
        echo "Table: $tbname created successfully<br>";
    } else {
        echo "Error creating table " . "<br>";
    }  
    
    echo "Subject: $subject";

$conn->close();

}

?>