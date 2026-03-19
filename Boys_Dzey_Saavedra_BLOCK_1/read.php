<?php
include 'db.php';

$sql = "SELECT * FROM UserInfo";
$result = $conn->query($sql);

$sql = "SELECT * FROM BookInfo";
$results = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>
    
</head>
<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
}

body {
    background-color: #f4f4f4;
    color: #333;
    align-items: center;
    min-height: 100vh;
}

.container {
    width: 90%;
    max-width: 800px;
    margin: 20px auto;
    background-color: #fff;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

.header {
    text-align: center;
    font-size: 24px;
    margin-bottom: 20px;
    color: #555;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.table th,
.table td {
    padding: 15px;
    text-align: center;
    border: 1px solid #ddd;
}

.table th {
    background-color: #f8f8f8;
    color: #333;
}

.table td {
    background-color: #fafafa;
}

.no-data {
    text-align: center;
    font-style: italic;
    color: #999;
}

.btn,
.link {
    display: inline-block;
    margin: 10px 5px 0;
    padding: 8px 12px;
    text-decoration: none;
    color: #fff;
    border-radius: 5px;
    transition: background-color 0.3s ease, transform 0.2s ease;
    font-size: 14px;
}

.btn.add {
    background-color: #5cb85c;
}

.btn.edit {
    background-color: #f0ad4e;
}

.btn.delete {
    background-color: #d9534f;
}

.btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

.btn.add:hover {
    background-color: #4cae4c;
}

.btn.edit:hover {
    background-color: #ec971f;
}

.btn.delete:hover {
    background-color: #c9302c;
}

/* Link Styles */
.up {
    border-radius: 5px;
    padding: 8px;
    background-color: green;
    color: white; /* Bootstrap primary color */
    font-weight: bold;
    text-decoration: none;
    transition: color 1s ease, text-decoration 0.3s ease;
}

.up:hover {
    color: white;
    background-color: darkgreen; /* Darker shade for hover */
    text-decoration: none;
}

.up:active {
    color: darkolivegreen; /* Even darker shade for active */
}



.del {
    border-radius: 5px;
    padding: 8px;
    background-color: red;
    color: whitesmoke; /* Bootstrap primary color */
    font-weight: bold;
    text-decoration: none;
    transition: color 1s ease, text-decoration 0.3s ease;
}

.del:hover {
    background-color: darkred;
    color: whitesmoke; /* Darker shade for hover */
    text-decoration: none;
}

.del:active {
    color: darkred; /* Even darker shade for active */
}



.link {
    border-radius: 5px;
    padding: 8px;
    background-color: skyblue;
    color: white; /* Bootstrap primary color */
    font-weight: bold;
    text-decoration: none;
    transition: color 1s ease, text-decoration 0.3s ease;
}

.link:hover {
    background-color: blue;
    color: white; /* Darker shade for hover */
    text-decoration: none;
}





</style>
<body>
    <div class="container">
        <h2 class="text-center">Users Information List</h2>
        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['fullname'] . "</td>";
                        echo "<td>" . $row['contact'] . "</td>";
                        echo "<td><a href='update.php?id=" . $row['id'] . "' class='up'>Edit</a> ";
                        echo "<a href='delete.php?id=" . $row['id'] . "' class='del'>Delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="dzey.php" class="link">Add New User</a>

            </div>

        <div class="container">
        <h2 class="text-center">Book Information List</h2>
        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($results->num_rows > 0) {
                    while($row = $results->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['author'] . "</td>";
                        echo "<td>" . $row['isbn'] . "</td>";
                        echo "<td><a href='bookupdate.php?id=" . $row['id'] . "' class='up'>Edit</a> ";
                        echo "<a href='bookdelete.php?id=" . $row['id'] . "' class='del'>Delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="dzey.php" class="link">Add New User</a>
    </div>
   
</body>
</html>

<?php $conn->close(); ?>
