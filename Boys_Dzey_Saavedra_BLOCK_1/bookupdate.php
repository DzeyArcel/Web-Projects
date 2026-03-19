<?php 

include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM BookInfo WHERE id = $id";
    $result = $conn->query($sql);
    $book = $result->fetch_assoc();
}

if (isset($_POST['submit'])) {
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];

    $sql = "UPDATE BookInfo SET author='$author', isbn='$isbn' WHERE id=$id";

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
        <h2 class="text-center">Update Book Info</h2>
        <form method="POST" action="" class="mt-4">
            <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" name="author" value="<?php echo $book['author']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="isbn" class="form-control" id="isbn" name="isbn" value="<?php echo $book['isbn']; ?>" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Update</button>
        </form>
        <a href="read.php" class="btn btn-link mt-4">View Users</a>
    </div>
</body>
</html>
