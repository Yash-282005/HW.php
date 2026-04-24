<?php
// a. Index-based array using for loop
$cars = ["Toyota", "Ford", "Tesla", "BMW", "Honda"];

for ($i = 0; $i < count($cars); $i++) {
    echo "Car: " . $cars[$i] . "<br>";
}

echo "<hr>";

// b. Associative array using foreach
$car_prices = [
    "Toyota" => 20000,
    "Ford" => 25000,
    "Tesla" => 50000
];

foreach ($car_prices as $car => $price) {
    echo "$car costs $$price <br>";
}

echo "<hr>";

// c. Array functions
array_push($cars, "Audi");
print_r($cars);
echo "<br>";

array_pop($cars);
print_r($cars);
echo "<br>";

$newArray = array_merge($cars, ["Kia", "Hyundai"]);
print_r($newArray);
echo "<br>";

$sliced = array_slice($cars, 1, 3);
print_r($sliced);
echo "<br>";

$keys = array_keys($car_prices);
print_r($keys);
?>