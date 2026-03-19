<?php
require_once("connection.php");
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === false) {
    header('Location: biodata.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Check if the user exists in the database
    $stmt = $conn->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Verify the password
        if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            header('Location: biodata.php');
            exit;
        } else {
            $error = 'Invalid password';
        }
    } else {
        $error = 'Invalid username';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="signstyle.css">
</head>
<body>

<div class= contain>
    <h1 class = "loffy">Log in</h1>
    <h4 class = "loff">Dzey@Arcel <br>est.1504 </h4>

    </div>

    <div class="container">
        
        <?php if ($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form action="biodata.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit" name="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
    </div>
</body>
<?php 
    
    if (isset($_POST["submit"])) {

        $username = $_POST["username"];
        $password = $_POST["password"];

        $sql = "INSERT INTO user (username, password)
        
                VALUES ('$username', '$password') ";
    
    $conn->query($sql);
}
    
    ?>
</html>
