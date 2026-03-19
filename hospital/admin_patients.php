<?php include 'config.php'; ?>
<?php include 'header.php'; ?>

<h2>List of Patients</h2>
<table>
    <tr>
        <th>Name</th>
        <th>Gender</th>
        <th>Age</th>
        <th>Address</th>
        <th>Contact Number</th>
        <th>Medical History</th>
        <th>Actions</th>
    </tr>
    <?php
    session_start();
    if ($_SESSION['role'] === 'admin') {
        $sql = "SELECT * FROM patients";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["name"]. "</td><td>" . $row["gender"]. "</td><td>" . $row["age"]. "</td><td>" . $row["address"]. "</td><td>" . $row["contact_number"]. "</td><td>" . $row["medical_history"]. "</td>";
                echo "<td><a href='edit_patient.php?id=" . $row["id"] . "'>Edit</a> | <a href='delete_patient.php?id=" . $row["id"] . "' onclick='return confirm(\"Are you sure you want to delete this patient?\");'>Delete</a></td></tr>";
            }
        } else {
            echo "<tr><td colspan='7'>0 results</td></tr>";
        }
    } else {
        echo "<tr><td colspan='7'>Access denied. You do not have permission to view this page.</td></tr>";
    }
    ?>
</table>

<?php include 'footer.php'; ?>