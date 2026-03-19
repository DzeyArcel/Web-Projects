<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class = prof>
<div class="profile-picture-container">
            <img src="d.jpg" alt="Profile Picture" class="profile-picture">
        </div>
        <h1 class = "loffy">Biodata</h1>
        <h4 class = "loff">Dzey@Arcel <br>est.1504 </h4>
</div>

<div class="biodata-card">
       
        <div class="biodata-content">
            <h2>Dzey Arcel Saavedra </h2>
            <p><strong>Address:</strong>    Tubog, Ubay, Bohol</p>
            <p><strong>Gender:</strong>     Male</p>
            <p><strong>Birthdate:</strong> January 15, 1990</p>
            <p><strong>Occupation:</strong> Italian Actor</p>
        </div>
        <div class="actions">
            <a href="index.php" class="logout-button">Log out</a>
        </div>
    </div>
</body>
</html>
