<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM UserInfo WHERE id = $id";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
}

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $contact = $_POST['contact'];

    $sql = "UPDATE UserInfo SET fullname='$fullname', contact='$contact' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success' role='alert'>Record updated successfully</div>";
    } else {
        echo "<div class='alert alert-danger' role='alert'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }


}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Update User</h2>
        <form method="POST" action="" class="mt-4">
            <div class="mb-3">
                <label for="fullname" class="form-label">Fullname</label>
                <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo $user['fullname']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="contact" class="form-label">Contact</label>
                <input type="contact" class="form-control" id="contact" name="contact" value="<?php echo $user['contact']; ?>" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Update</button>
        </form>
        <a href="read.php" class="btn btn-link mt-4">View Users</a>
    </div>

    
</body>
</html>
