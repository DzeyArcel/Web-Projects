<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Library";


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {die. ("Connected failed" . $conn->connect_error);}

$sql = "CREATE DATABASE Library";
if ($conn->query($sql) === TRUE) {echo"db created";} 



$sqli = "CREATE TABLE BooksInfo(

    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booktitle VARCHAR(30) NOT NULL,
    author VARCHAR(30) NOT NULL,
    isbn  INT(50),
    genre  VARCHAR(50),
    publisher VARCHAR(50),
    yearpub VARCHAR(50),
    edition VARCHAR(50),
    language VARCHAR(50),
    pages VARCHAR(50),
    status VARCHAR(50),
    location VARCHAR(50),
    shelf INT(50),

     reg_date TIMESTAMP)";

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
        

        <form action="Saavedra_Dzey_MidAct2.php" method="post">

            <label for="fullname">Book Title:</label>
            <input type="text" id="fullname" name="fullname" required><br>

            <label for="libraryid">ISBN Number:</label>
            <input type="libraryid" id="libraryid" name="libraryid" required><br>

            <label for="contact">Genre:</label>
            <input type="contact" id="contact" name="contact" required><br>

            <label for="home">Publisher:</label>
            <input type="home" id="home" name="home" required><br>

            <label for="adrress">Address:</label>
            <input type="address" id="address" name="address" required><br>

            <label for="birth">Birth:</label>
            <input type="birth" id="birth" name="birth" required><br>

            <label for="typeuser">Type of User:</label>
            <input type="typeuser" id="typeuser" name="typeuser" required><br>

            <label for="membership">Membership:</label>
            <input type="membership" id="membership" name="membership" required><br>

            <label for="identification">Identification:</label>
            <input type="identification" id="identification" name="identification" required><br>

          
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

        VALUES ('$fullname', '$libraryid','$contact', '$home', '$address', '$birth', '$usertype', '$membership', '$identification') ";

$conn->query($sqli);
}

?>
    </body>
</html>