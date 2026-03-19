<!DOCTYPE html>
<html lang="en">

<body>

Welcome <?php echo $_POST["name"]; ?><br>
Your email is <?php echo $_POST["email"]; ?>
<?php

$x = 10;
$a = 15;

$result = $x + $a;


?>

<h1>Result: <?php echo $result ?></h1>



<h1>Result:  <?php 

$grade = 75;

if ($grade >= 90){
    echo " Grade A";
}
else if ($grade >= 80){
    echo " Grade B";
}
else if ($grade >= 70){
    echo " Grade C";
}
else if ($grade >= 60){
    echo " Grade D";
}
else if($grade >= 50){
    echo " Grade E";
}

?></h1>

<?php  

for ($num = 0; $num <= 50; $num +=2) {
  
  if ($num % 2  ==0 ){

echo  "The number is: ".$num . "even" ."<br>";

}else{
echo  "The number is: ".$num . "odd" ."<br>";
}}
?>



</body>

</html>