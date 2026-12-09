<?php
for ($i = 1; $i <= 5; $i++) {
    echo "Varv $i<br>";
}

echo"<br>";
$n = 1;
while ($n <= 3) {
    echo "n = $n<br>";
    $n++;              
}

echo"<br>";
$m = 10;
do {
    echo "m = $m (körs en gång trots att villkoret är falskt)<br>";
} while ($m < 5);

echo"<br>";
$fruits = ["äpple", "banan", "päron"];
foreach ($fruits as $index => $fruit) {
    echo "$index: $fruit<br>";
}
echo"<br>";

for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 === 0) continue;   // hoppa över jämna tal
    if ($i > 7) break;            // avbryt loopen helt
    echo "$i ";
}
?>