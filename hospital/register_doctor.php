<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>
    <h2>Doctor Registration</h2>
    <form action="register_doctor.php" method="POST">
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Specialty:</label>
        <input type="text" name="specialty" required>
        <label>Contact Number:</label>
        <input type="text" name="contact_number" required>
        <button type="submit" name="add">Add Doctor</button>
    </form>

    <?php
    if (isset($_POST['add'])) {
        $name = $_POST['name'];
        $specialty = $_POST['specialty'];
        $contact_number = $_POST['contact_number'];

        $sql = "INSERT INTO doctors (name, specialty, contact_number) VALUES ('$name', '$specialty', '$contact_number')";
        if ($conn->query($sql) === TRUE) {
            echo "New doctor added successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    ?>

    <?php include 'footer.php'; ?>
</body>
</html>