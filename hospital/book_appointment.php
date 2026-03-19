<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Booking</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>
    <h2>Appointment Booking</h2>
    <form action="book_appointment.php" method="POST">
        <label>Date:</label>
        <input type="datetime-local" name="date" required>
        <label>Patient:</label>
        <select name="patient_id" required>
            <?php
            $sql = "SELECT * FROM patients";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row["id"]. "'>" . $row["name"]. "</option>";
                }
            }
            ?>
        </select>
        <label>Doctor:</label>
        <select name="doctor_id" required>
            <?php
            $sql = "SELECT * FROM doctors";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row["id"]. "'>" . $row["name"]. " - " . $row["specialty"]. "</option>";
                }
            }
            ?>
        </select>
        <button type="submit" name="book">Book Appointment</button>
    </form>

    <?php
    if (isset($_POST['book'])) {
        $date = $_POST['date'];
        $patient_id = $_POST['patient_id'];
        $doctor_id = $_POST['doctor_id'];

        $sql = "INSERT INTO appointments (date, patient_id, doctor_id) VALUES ('$date', '$patient_id', '$doctor_id')";
        if ($conn->query($sql) === TRUE) {
            echo "Appointment booked successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    ?>

    <?php include 'footer.php'; ?>
</body>
</html>