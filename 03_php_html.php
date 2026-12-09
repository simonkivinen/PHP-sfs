<?php
$data = ["name" => "Stina", "age" => 18, "active" => true, "grade" => null];

echo $data["name"];

echo "<pre>";
print_r($data);                
echo "</pre>";

echo "<pre>";
var_dump($data);               
echo "</pre>";


$cars = [
    ["brand" => "Volvo", "model" => "V60", "year" => 2020],
    ["brand" => "Saab",  "model" => "9-3", "year" => 2008],
    ["brand" => "Tesla", "model" => "3",   "year" => 2022],
];
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Märke</th><th>Modell</th><th>År</th></tr>";
foreach ($cars as $car) {
    echo "<tr><td>{$car['brand']}</td><td>{$car['model']}</td><td>{$car['year']}</td></tr>";
}
echo "</table>";
?>