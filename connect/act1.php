<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "SaavedraDB";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {die. ("Connected failed" . $conn->connect_error);}

$sql = "CREATE DATABASE SaavedraDB";

if ($conn->query($sql) === TRUE) {echo"db created";}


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

$sqli = "INSERT INTO Student(lastname, firstname, middle, age, addresses, birthday, height, weight, bloodtype, favoritecolor, favoritefood)
             VALUES ('Saavedra', 'Dzey Arcel', 'Pino', '20','Tubog, Ubay, Bohol','June 15 2004', '6 feet', '65', 'V', 'Black', 'Egg'),
                    ('Atup', 'Cyrel Louise', 'Muring', '20','Poblacion, Pilar, Bohol','April 13 2004', '5 feet', '40', 'N/A', 'Green', 'Shrimp'),
                    ('Biter', 'Angelica Joy', 'Rogel', '20','Lumangog, Ubay, Bohol','December 14 2004', '5 feet', '43', 'N/A', 'white', 'Meat'),
                     ('Boyonas', 'Grace', 'Odiongan', '20','Pitogo, CPG, Bohol','June 1 2004', '5 feet', '46', 'N/A', 'Fusha Pink', 'Lechon'),
                     ('Butil', 'Geraldine', 'N/A', '21','Poblacion, Alica, Bohol','July 11 2003', '4 feet', '35', 'N/A', 'Pink', 'Ramen Noodles')";
 
if ($conn->query($sqli) === TRUE) {
    echo "student info"; }
    else
    {echo "info not created". $conn->error; } 

    $conn->close();

?>