<?php include 'config.php'; ?>
<?php
session_start(); // Start the session

// Check if the user is logged in as an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied. You do not have permission to view this page.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>List of Doctors</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>
    <h2>List of Doctors</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Specialty</th>
            <th>Contact Number</th>
        </tr>
        <?php
        $sql = "SELECT * FROM doctors";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["name"]. "</td><td>" . $row["specialty"]. "</td><td>" . $row["contact_number"]. "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='3'>0 results</td></tr>";
        }
        ?>
    </table>
    <?php include 'footer.php'; ?>
</body>
</html>