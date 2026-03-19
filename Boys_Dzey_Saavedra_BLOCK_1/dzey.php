<?php
include 'db.php';

$sqlUserInfo = "CREATE TABLE IF NOT EXISTS UserInfo (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(50) NOT NULL,
    libraryid VARCHAR(30) NOT NULL,
    contact VARCHAR(50),
    home VARCHAR(50),
    address VARCHAR(100),
    birth DATE,
    typeuser VARCHAR(50),
    membership VARCHAR(50),
    identification VARCHAR(50),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sqlUserInfo) === TRUE) {
    echo "UserInfo table created successfully<br>";
} else {
    echo "Error creating UserInfo table: " . $conn->error . "<br>";
}


$sqlBookInfo = "CREATE TABLE IF NOT EXISTS BookInfo (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    author VARCHAR(100),
    isbn VARCHAR(20),
    genre VARCHAR(50),
    publisher VARCHAR(100),
    year_of_publication INT,
    edition VARCHAR(20),
    language VARCHAR(50),
    format VARCHAR(20),
    pages INT,
    availability VARCHAR(50),
    location VARCHAR(100),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sqlBookInfo) === TRUE) {
    echo "BookInfo table created successfully<br>";
} else {
    echo "Error creating BookInfo table: " . $conn->error . "<br>";
}


if (isset($_POST["submit_user"])) {
    $fullname = $_POST["fullname"];
    $libraryid = $_POST["libraryid"];
    $contact = $_POST["contact"];
    $home = $_POST["home"];
    $address = $_POST["address"];
    $birth = $_POST["birth"];
    $usertype = $_POST["typeuser"];
    $membership = $_POST["membership"];
    $identification = $_POST["identification"];

    $sql = "INSERT INTO UserInfo (fullname, libraryid, contact, home, address, birth, typeuser, membership, identification)
            VALUES ('$fullname', '$libraryid', '$contact', '$home', '$address', '$birth', '$usertype', '$membership', '$identification')";

    if ($conn->query($sql) === TRUE) {
        echo "User data inserted successfully<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


if (isset($_POST["submit_book"])) {
    $title = $_POST["title"];
    $author = $_POST["author"];
    $isbn = $_POST["isbn"];
    $genre = $_POST["genre"];
    $publisher = $_POST["publisher"];
    $year_of_publication = $_POST["year_of_publication"];
    $edition = $_POST["edition"];
    $language = $_POST["language"];
    $format = $_POST["format"];
    $pages = $_POST["pages"];
    $availability = $_POST["availability"];
    $location = $_POST["location"];

    $sql = "INSERT INTO BookInfo (title, author, isbn, genre, publisher, year_of_publication, edition, language, format, pages, availability, location)
            VALUES ('$title', '$author', '$isbn', '$genre', '$publisher', '$year_of_publication', '$edition', '$language', '$format', '$pages', '$availability', '$location')";

    if ($conn->query($sql) === TRUE) {
        echo "Book data inserted successfully<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Data Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: inline;
        }

        h2 {
            text-align: center;
            color: #333;
        }


        form {
        
            background-color: #fff;
            max-width: 500px;
        
            margin: 20px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 50px;
           
        }

        label {
        
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"] {
        
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button
         {
            background-color: green;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        button:hover {
            background-color: darkgreens;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="number"]:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .styled-link {
            text-decoration: none;
            color: white;
            background-color: green;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .styled-link:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>
    <h2>User Information Form</h2>
    <form action="" method="post">
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="fullname" required><br>

        <label for="libraryid">Library ID:</label>
        <input type="text" id="libraryid" name="libraryid" required><br>

        <label for="contact">Contact Information:</label>
        <input type="text" id="contact" name="contact" required><br>

        <label for="home">Home:</label>
        <input type="text" id="home" name="home" required><br>

        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required><br>

        <label for="birth">Date of Birth:</label>
        <input type="date" id="birth" name="birth" required><br>

        <label for="typeuser">Type of User:</label>
        <input type="text" id="typeuser" name="typeuser" required><br>

        <label for="membership">Membership Type:</label>
        <input type="text" id="membership" name="membership" required><br>

        <label for="identification">Identification Number:</label>
        <input type="text" id="identification" name="identification" required><br>

        <button type="submit" name="submit_user">Submit User Info</button> 

      <br><br><a href="read.php" class="styled-link">View Users</a>
        
    </form>

    <h2>Book Information Form</h2>
    <form action="" method="post">
        <label for="title">Book Title:</label>
        <input type="text" id="title" name="title" required><br>

        <label for="author">Author(s):</label>
        <input type="text" id="author" name="author" required><br>

        <label for="isbn">ISBN Number:</label>
        <input type="text" id="isbn" name="isbn" required><br>

        <label for="genre">Genre:</label>
        <input type="text" id="genre" name="genre" required><br>

        <label for="publisher">Publisher:</label>
        <input type="text" id="publisher" name="publisher" required><br>

        <label for="year_of_publication">Year of Publication:</label>
        <input type="number" id="year_of_publication" name="year_of_publication" required><br>

        <label for="edition">Edition:</label>
        <input type="text" id="edition" name="edition" required><br>

        <label for="language">Language:</label>
        <input type="text" id="language" name="language" required><br>

        <label for="format">Format:</label>
        <input type="text" id="format" name="format" required><br>

        <label for="pages">Number of Pages:</label>
        <input type="number" id="pages" name="pages" required><br>

        <label for="availability">Availability Status:</label>
        <input type="text" id="availability" name="availability" required><br>

        <label for="location">Location in Library:</label>
        <input type="text" id="location" name="location" required><br>

        <button type="submit" name="submit_book">Submit Book Info</button>

        <br><br> <a href="read.php" class="styled-link">View Users</a>
        
    </form>
</body>
</html>
