<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="praks.php" method="POST">
      <h1>Input the name of your database</h1>
      <label>Name: </label>
      <input type="text" name="name">
      <button>Submit</button>
    </form>

<div>
    <?php echo 'You Succesfully Created ' .  $_POST["name"] . ' Database' ?> 
    </div>
</body>
</html>