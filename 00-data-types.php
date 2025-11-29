<!-- Scaler Data Types -->


<?php
//  Integer 

$age = 25;

echo $age //output 25

?>





<?php
// 2. Float 
//  A float is a number with a decimal point or in exponential form.
$price = 99.99;
echo $price

?>



<?php
// 3. String

$name = "Rafi";

echo $name;  //Rafi
echo "hello $name"; //hello Rafi
echo 'hello $name'; //hello $name

?>

<?php
// 4. Boolean
$isActive = true;

if ($isActive) {
    echo "Active";
}

?>



<!-- Compound Data Types -->


<?php
// 1.Array
$colors = ["red", "green", "blue"];

echo $colors[0]


?>


<?php
// 2. Objects

class Car
{
    public $brand = "Toyota";
}

$car = new Car();

echo $car->brand;

?>


<!-- Special Data Types -->

<?php
// 1.NULL
$x = NULL;
var_dump($x)
?>

<?php
// 2.Resource
$handle = fopen("file.txt", "r");
var_dump($handle)

?>