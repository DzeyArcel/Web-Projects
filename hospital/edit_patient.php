<?php include 'config.php'; ?>
<?php include 'header.php'; ?>

<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    echo "<p>Access denied. You do not have permission to view this page.</p>";
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM patients WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
    } else {
        echo "<p>Patient not found.</p>";
        exit;
    }
} else {
    echo "<p>Invalid request.</p>";
    exit;
}
?>

<h2>Edit Patient</h2>
<form method="post" action="update_patient.php">
    <input type="hidden" name="id" value="<?php echo $patient['id']; ?>">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $patient['name']; ?>" required><br>
    <label>Gender:</label>
    <input type="text" name="gender" value="<?php echo $patient['gender']; ?>" required><br>
    <label>Age:</label>
    <input type="number" name="age" value="<?php echo $patient['age']; ?>" required><br>
    <label>Address:</label>
    <input type="text" name="address" value="<?php echo $patient['address']; ?>" required><br>
    <label>Contact Number:</label>
    <input type="text" name="contact_number" value="<?php echo $patient['contact_number']; ?>" required><br>
    <label>Medical History:</label>
    <textarea name="medical_history" required><?php echo $patient['medical_history']; ?></textarea><br>
    <input type="submit" value="Update Patient">
</form>

<?php include 'footer.php'; ?>