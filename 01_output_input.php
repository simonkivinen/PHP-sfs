<?php
$x = 5;                
var_dump($x);
echo "<br>";
$x = "fem";             
var_dump($x);    
echo "<br>";
$x = 5.5;
var_dump($x);           
echo "<br>";
$x = true;
var_dump($x);           
echo "</pre>";

echo "5 + 5 = " . (5 + 5) . "<br>";      
echo "5 . 5 = " . (5 . 5) . "<br>";      


echo "\"5\" + \"5\" = " . ("5" + "5") . "<br>";   
echo "\"5\" . \"5\" = " . ("5" . "5") . "<br>"; 

try {
    echo "\"abc\" + 1 = " . ("abc" + 1);           
} catch (TypeError $e) {
    echo "Fel (PHP 8): " . $e->getMessage();
}
echo "<br>";


echo "<table border='1' cellpadding='4'><tr><th>Jämförelse</th><th>==</th><th>===</th></tr>";
$tests = [
    ["5, \"5\"",       5,     "5"],
    ["1, true",        1,     true],
    ["0, false",       0,     false],
    ["\"\", null",     "",    null],
    ["\"abc\", \"ABC\"", "abc", "ABC"],
    ["\"10\", \"1e1\"", "10", "1e1"],
    ["5, 5",           5,     5],
];
foreach ($tests as [$label, $a, $b]) {
    echo "<tr><td>$label</td><td>" . var_export($a == $b, true) . "</td><td>" . var_export($a === $b, true) . "</td></tr>";
}
echo "</table>";
?>