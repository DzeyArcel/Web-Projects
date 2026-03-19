<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "SaavedraDB";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {die. ("Connected failed" . $conn->connect_error);}

        $sql = "CREATE DATABASE SaavedraDB";
        if ($conn->query($sql) === TRUE) {echo "succesfully created database";}
        

       
       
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
             echo "student table created"; }
             else
             {echo "Not created table". $conn->error; } 

             

  $sqli = "INSERT INTO student(lastname, firstname, middle, age, addresses, birthday, height, weight, bloodtype, favoritecolor, favoritefood)
             VALUES ('Saavedra', 'Dzey Arcel', 'Pino', '20','Tubog, Ubay, Bohol','June 15 2004', '6 feet', '65', 'V', 'Black', 'Egg')";
                    
                   
                if ($conn->query($sqli) === TRUE) {
                 echo "New record created successfully";
               } else {
                 echo "Error: " . $sqli . "<br>" . $conn->error;
               }
               
               $conn->close();   

             

?>