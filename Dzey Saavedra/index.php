<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>

    body{
        margin: 25px;
        font-family: arial;
        background-color: lightgray;
    }

    h1{
        text-shadow: black, 20px;
        text-align: center;
        padding-bottom: 20px;
        
    }

    h3{ 
        
        text-align: "left";
        padding: none;
     
       
    }

    h4{

    padding-bottom: 18px;   
    }
   
</style>

</head>

<body>
    
<?php
$title = "BIODATA";
$a = "Name: ";
$b = "Age: ";
$c = "Birth: ";
$d = "Gender: ";
$e = "Address:";
$f = "Occupation:";
$educ = "Education";
$name = "Dzey Arcel Saavedra";
$age = "20";
$birth = "June 31,1999";
$gender = "Male";
$add = "Tubog, Ubay, Bohol";
$occ = "Student";
$elem = "Elementary:";
$jun = "Junior Highschool:";
$sen = "Senior Highschool:";
$coll = "College:";
$elem1 = "Tubog Intergrated School";
$jun1 = "Tubog National Highschool";
$sen1 = "Pedro O.Bernales National Highscool";
$coll1 = "Trinidad Municipal College";


echo "<h1>$title</h1>";

echo "<h3>$a</h3>";
echo "<h4>$name</h4>";

echo "<h3>$b</h3>";
echo "<h4>$age</h4>";

echo "<h3>$c</h3>";
echo "<h4>$birth</h4>";

echo "<h3>$d</h3>";
echo "<h4>$gender</h4>";

echo "<h3>$e</h3>";
echo "<h4>$add</h4>";

echo "<h3>$f</h3>";
echo "<h4>$occ</h4>";

echo "<h1>$educ</h1>";

echo "<h3>$elem</h3>";
echo "<h4>$elem1</h4>";

echo "<h3>$jun</h3>";
echo "<h4>$jun1</h4>";

echo "<h3>$sen</h3>";
echo "<h4>$sen1</h4>";

echo "<h3>$coll</h3>";
echo "<h4>$coll1</h4>";



?>
    <form action="praktis.php" method="post">
        
     Name: <input type="text" name="name"><br>

     E-mail: <input type="text" name="email"><br>

     <input type="submit">
     </form>
</body>
</html>