<?php

echo "<table border='1' cellpadding='5'>";
$chosen = [
    "REQUEST_METHOD" => "HTTP-metoden (GET/POST) som användes för att begära sidan",
    "REMOTE_ADDR"    => "Klientens IP-adress (på din egen dator ::1 eller 127.0.0.1)",
    "HTTP_USER_AGENT"=> "Webbläsare och OS enligt webbläsaren själv",
    "SCRIPT_NAME"    => "Sökvägen till det här PHP-skriptet",
    "SERVER_NAME"    => "Serverns värdnamn (t.ex. localhost)",
];
foreach ($chosen as $key => $explanation) {
    $value = htmlspecialchars($_SERVER[$key] ?? "(saknas)");
    echo "<tr><td><b>$key</b></td><td>$value</td><td>$explanation</td></tr>";
}
echo "</table>";
echo "Sidan begärdes med: <b>" . $_SERVER['REQUEST_METHOD'] . "</b>";
?>
<form method="post"><button>Ladda om med POST</button></form>
<?php
echo "<pre>";
print_r($_SERVER);       
echo "</pre>";

?>