<?php include 'config.php'; ?>
<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    echo "<p>Access denied. You do not have permission to view this page.</p>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $contact_number = $_POST['contact_number'];
    $medical_history = $_POST['medical_history'];

    $sql = "UPDATE patients SET name=?, gender=?, age=?, address=?, contact_number=?, medical_history=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssi", $name, $gender, $age, $address, $contact_number, $medical_history, $id);

    if ($stmt->execute()) {
        echo "<p>Patient updated successfully.</p>";
    } else {
        echo "<p>Error updating patient: " . $conn->error . "</p>";
    }
    $stmt->close();
}

$conn->close();
?>
<a href="admin_patients.php">Back to Patients List</a>