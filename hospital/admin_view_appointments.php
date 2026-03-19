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
    <title>List of Appointments</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>
    <h2>List of Appointments</h2>
    <table>
        <tr>
            <th>Date</th>
            <th>Patient</th>
            <th>Doctor</th>
        </tr>
        <?php
        $sql = "SELECT appointments.id, appointments.date, patients.name as patient_name, doctors.name as doctor_name FROM appointments 
                JOIN patients ON appointments.patient_id = patients.id 
                JOIN doctors ON appointments.doctor_id = doctors.id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["date"]. "</td><td>" . $row["patient_name"]. "</td><td>" . $row["doctor_name"]. "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='3'>0 results</td></tr>";
        }
        ?>
    </table>
    <?php include 'footer.php'; ?>
</body>
</html>