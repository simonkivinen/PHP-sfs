<?php


$sentence = "PHP är tråkigt att lära sig";

$words = explode(" ", $sentence);
echo "<pre>";
print_r($words);                    
echo "</pre>";
echo "Antal ord: " . count($words) . "<br>";

echo implode("-", $words) . "<br>";        
echo implode(", ", ["äpple", "banan"]) . "<br>";

echo str_replace("kul", "roligt", $sentence) . "<br>";
echo str_replace(["PHP", "kul"], ["JavaScript", "svårt"], $sentence) . "<br>";   

$csv = "Stina,18,Stockholm";
[$name, $age, $city] = explode(",", $csv);
echo "$name är $age år och bor i $city.<br>";

echo strlen($sentence) . " tecken<br>";
echo strtoupper($sentence) . "<br>";
echo substr($sentence, 0, 3) . "<br>";        
echo strpos($sentence, "kul") . "<br>";       
echo trim("   mellanslag runt   ") . "|<br>"; 
?>