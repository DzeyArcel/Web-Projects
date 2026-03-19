<?php
$servername = "localhost";
$username = "root";
$password = "";


$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {die. ("Connected failed" . $conn->connect_error);}

$sql = "CREATE DATABASE Library";
if ($conn->query($sql) === TRUE) {echo"db created";} 

$conn->select_db("Library");


$sqli = "CREATE TABLE UserInfo(

    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(30) NOT NULL,
    libraryid VARCHAR(30) NOT NULL,
    contact VARCHAR(50),
    home  INT(50),
    address VARCHAR(50),
    birth VARCHAR(50),
    typeuser VARCHAR(50),
    membership VARCHAR(50),
    identification VARCHAR(50),
     reg_date TIMESTAMP";

if ($conn->query($sqli) === TRUE) {
    echo "Table Created"; }
    else
    {echo "Table not created". $conn->error; } 

   
 

    $conn->close();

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

            <label for="fullname">fullname:</label>
            <input type="text" id="fullname" name="fullname" required>

            <label for="libraryid">Library ID:</label>
            <input type="libraryid" id="libraryid" name="libraryid" required>

            <label for="contact">Contact:</label>
            <input type="contact" id="contact" name="contact" required>

            <label for="home">Home:</label>
            <input type="home" id="home" name="home" required>

            <label for="adrress">Address:</label>
            <input type="address" id="address" name="address" required>

            <label for="birth">Birth:</label>
            <input type="birth" id="birth" name="birth" required>

            <label for="typeuser">Type of User:</label>
            <input type="typeuser" id="typeuser" name="typeuser" required>

            <label for="membership">Membership:</label>
            <input type="membership" id="membership" name="membership" required>

            <label for="identification">Identification:</label>
            <input type="identification" id="identification" name="identification" required>

          
            <button type="submit" name="submit">Submit</button>
      
       
        </form>
    </div>
<?php
    if (isset($_POST["submit"])) {

$fullname = $_POST["fullname"];
$libraryid = $_POST["libraryid"];
$contact = $_POST["contact"];
$home = $_POST["home"];
$address = $_POST["address"];
$birth = $_POST["birth"];
$usertype = $_POST["typeuser"];
$membership = $_POST["membership"];
$identification = $_POST["identification"];

$sqli = "INSERT INTO UserInfo (fullname, libraryid, contact, home, address, birth, typeuser, membership, identification)

        VALUES ('$fullname', '$libraryid','$contact', '$home', '$adrress', '$birth', '$usertype', '$membership', '$identification') ";

$conn->query($sqli);
}

?>
    </body>
</html>