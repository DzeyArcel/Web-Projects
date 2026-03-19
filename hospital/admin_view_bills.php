<?php
session_start(); // Start the session

// Check if the user is logged in as an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php"); // Redirect to login page
    exit();
}

// Include your database connection
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>List of Bills</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>
    <h2>List of Bills</h2>
    <table>
        <tr>
            <th>Date</th>
            <th>Patient</th>
            <th>Amount</th>
        </tr>
        <?php
        $sql = "SELECT bills.id, bills.date, patients.name as patient_name, bills.amount FROM bills 
                JOIN patients ON bills.patient_id = patients.id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["date"]. "</td><td>" . $row["patient_name"]. "</td><td>" . $row["amount"]. "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='3'>0 results</td></tr>";
        }
        ?>
    </table>
    <?php include 'footer.php'; ?>
</body>
</html>