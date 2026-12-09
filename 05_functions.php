<?php

function add($a, $b) {
    return $a + $b;
}
$sum = add(2, 3); 
echo "add(2,3) = $sum<br>";

function averageNamed($a, $b) {
    return ($a + $b) / 2;
}

$averageAnonymous = function ($a, $b) {
    return ($a + $b) / 2;
};

$averageArrow = fn($a, $b) => ($a + $b) / 2;

echo "Medelvärde av 4 och 10" . "<br>";
echo "Namngiven: " . averageNamed(4, 10) . "<br>";
echo "Anonym: " . $averageAnonymous(4, 10) . "<br>";
echo "Arrow: " . $averageArrow(4, 10) . "<br>";


echo"<br>";
$outside = "jag finns utanför";

function testScope() {
    $inside = "jag finns bara i funktionen";
    return $inside;
}
echo testScope() . "<br>";

function useGlobal() {
    global $outside;
    return $outside;
}
echo useGlobal() . "<br>";

$multiplier = 3;
$anonWithUse = function ($n) use ($multiplier) {   
    return $n * $multiplier;
};
echo "Anonym med use: " . $anonWithUse(5) . "<br>";  

$arrowAuto = fn($n) => $n * $multiplier;              
echo "Arrow utan use: " . $arrowAuto(5) . "<br>";
?>