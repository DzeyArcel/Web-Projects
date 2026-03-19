<?php include 'config.php'; ?>
<?php include 'header.php'; ?>

<h2>Patient Registration</h2>
<form action="register_patient.php" method="POST">
    <label>Name:</label>
    <input type="text" name="name" required>
    <label>Gender:</label>
    <input type="text" name="gender" required>
    <label>Age:</label>
    <input type="number" name="age" required>
    <label>Address:</label>
    <input type="text" name="address">
    <label>Contact Number:</label>
    <input type="text" name="contact_number" required>
    <label>Medical History:</label>
    <input type="text" name="medical_history" required>
    <button type="submit" name="register">Register</button>
</form>

<?php
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $contact_number = $_POST['contact_number'];
    $medical_history = $_POST['medical_history'];

    $sql = "INSERT INTO patients (name, gender, age, address, contact_number, medical_history) VALUES ('$name', '$gender', '$age', '$address', '$contact_number', '$medical_history')";
    if ($conn->query($sql) === TRUE) {
        echo "New patient registered successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<?php include 'footer.php'; ?>