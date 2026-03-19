<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate Bill</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'header.php'; ?>
    <h2>Generate Bill</h2>
    <form action="generate_bill.php" method="POST">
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
        <label>Amount:</label>
        <input type="number" step="0.01" name="amount" required>
        <label>Date:</label>
        <input type="datetime-local" name="date" required>
        <button type="submit" name="bill">Generate Bill</button>
    </form>

    <?php
    if (isset($_POST['bill'])) {
        $patient_id = $_POST['patient_id'];
        $amount = $_POST['amount'];
        $date = $_POST['date'];

        $sql = "INSERT INTO bills (patient_id, amount, date) VALUES ('$patient_id', '$amount', '$date')";
        if ($conn->query($sql) === TRUE) {
            echo "Bill generated successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    ?>

    <?php include 'footer.php'; ?>
</body>
</html>