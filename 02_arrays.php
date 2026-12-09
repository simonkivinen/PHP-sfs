<?php
$colors = ["röd", "grön", "blå"];                       
echo $colors[0] . "<br>";                            
echo"<br>";
$person = ["name" => "Stina", "age" => 18];             
echo $person["name"] . "<br>";                          

//foreach
foreach ($person as $key => $value) {
    echo "$key = $value<br>";
}

$pupils = [
    ["name" => "Stina", "age" => 18],
    ["name" => "Pelle", "age" => 17],
    ["name" => "Lisa",  "age" => 16],
    ["name" => "Omar",  "age" => 17],
    ["name" => "Elin",  "age" => 18],
];
echo "<ul>";
foreach ($pupils as $pupil) {
    echo "<li>{$pupil['name']}, {$pupil['age']} år</li>";
}
echo "</ul>";

$students = [
    [
        "name" => "Stina",
        "age" => 18,
        "courses" => [
            "programming" => "A",
            "webdevelopment" => "C"
        ]
    ],
    [
        "name" => "Pelle",
        "age" => 17,
        "courses" => [
            "programming" => "B",
            "webdevelopment" => "A"
        ]
    ]
];
echo "Stinas betyg i programmering: " . $students[0]["courses"]["programming"] . "<br>";

echo "<table border='1' cellpadding='5'><tr><th>Namn</th><th>Kurs</th><th>Betyg</th></tr>";
foreach ($students as $student) {
    echo "<tr><td>{$student['name']}</td><td>webdevelopment</td><td>{$student['courses']['webdevelopment']}</td></tr>";
}
echo "</table>";
echo "<table border='1' cellpadding='5'><tr><th>Namn</th><th>Kurs</th><th>Betyg</th></tr>";
foreach ($students as $student) {
    foreach ($student["courses"] as $course => $grade) {
        echo "<tr><td>{$student['name']}</td><td>$course</td><td>$grade</td></tr>";
    }
}
echo "</table>";
?>