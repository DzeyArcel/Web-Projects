<?php
// db.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create users table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    email VARCHAR(50),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

// Execute the query and check for success
if ($conn->query($sql) === TRUE) {
    // Optional: Uncomment this line to see when the table is created
    // echo "Table 'users' checked/created successfully.";
} else {
    echo "Error creating table: " . $conn->error;
}

?>
