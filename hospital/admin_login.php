<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/style.css">

    <style>

        
    </style>
</head>
<body>
    <h2>Admin Login</h2>
    <form action="admin_login.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php
    session_start();
    

    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Check credentials (you should hash passwords in a real application)
        if ($username === 'admin' && $password === 'admin123') { // Replace with your actual admin credentials
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'admin';
            header("Location: admin_view_bills.php"); // Redirect to admin page
            exit();
        } else {
            echo "Invalid username or password.";
        }
    }
    ?>
</body>
</html>