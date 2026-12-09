<?php
$ages = [12, 17, 18, 25, 9, 40];
$adults = array_filter($ages, fn($age) => $age >= 18);

print_r($adults);
echo "</pre>";
echo"<br>";
echo "Efter array_values: " . implode(", ", array_values($adults)) . "<br>";

$names = ["stina", "pelle", "lisa"];
$upper = array_map(fn($name) => ucfirst($name), $names);

$prices = [100, 250, 40, 500];
$discounted = array_map(
    fn($p) => $p * 0.9,                          
    array_filter($prices, fn($p) => $p > 50)    
);
print_r($discounted);
echo "</pre>";

$numbers = [1, 3, 5, 6, 8, 2, 9, 4, 7, 10];
echo"<br>";
$result = array_map(fn($n) => $n * 2, array_filter($numbers, fn($n) => $n > 5));
$manual = [];
foreach ($numbers as $n) {
    if ($n > 5) {
        $manual[] = $n * 2;
    }
}
echo "Manuell loop: " . implode(", ", $manual) . "<br>";
?>