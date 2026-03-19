<?php include 'config.php'; ?>
<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    echo "<p>Access denied. You do not have permission to view this page.</p>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM patients WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<p>Patient deleted successfully.</p>";
    } else {
        echo "<p>Error deleting patient: " . $conn->error . "</p>";
    }
    $stmt->close();
} else {
    echo "<p>Invalid request.</p>";
}

$conn->close();
?>
<a href="admin_patients.php">Back to Patients List</a>