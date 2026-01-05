<?php

echo strlen("Apollosem3S");
echo "\n<br>";
echo substr("Apollosem3",strlen("apollo"));

?>

<?php
// 1. Indexed Array: $subjects
$subjects = array("Math", "Science", "English", "Computer", "Economics");

echo "<h3>1. Indexed Array (Subjects):</h3>";
foreach ($subjects as $subject) {
    echo $subject . "<br>";
}

// 2. Associative Array: $student
$student = [
    "Name" => "Damodar Joshi",
    "Age" => 20,
    "Course" => "BSc IT"
];

echo "<h3>2. Associative Array </h3>";
foreach ($student as $key => $value) {
    echo "$key : $value "."<br>";
}

// 3. 2D Array: $marks (3 students × 3 subjects)
$marks = [
    [85, 78, 90],
    [88, 92, 76],
    [80, 85, 89]
];


echo "<h3>3. 2D Array (Marks of 3 Students × 3 Subjects):</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Student</th><th>Subject 1</th><th>Subject 2</th><th>Subject 3</th></tr>";

for ($i = 0; $i < 3; $i++) {
    echo "<tr><td>Student " . ($i + 1) . "</td>";
    for ($j = 0; $j < 3; $j++) {
        echo "<td>" . $marks[$i][$j] . "</td>";
    }
    echo "</tr>";
}
echo "</table>";


// 4. String Functions
$sentence = "Jindagii ma garooo xa hai";
echo "<h3>4. String Functions :</h3>";
echo "Original Sentence: $sentence<br>";
echo "Uppercase: " . strtoupper($sentence) . "<br>";
echo "Reversed: " . strrev($sentence) . "<br>";
echo "Repeated: " . str_repeat($sentence . " ", 2) . "<br>";


echo "<h3>5. Count Vowels using For Loop and Conditional Statements:</h3>";


$str = "maile vowels count gareko chu.";
$str = strtolower($str);
$count = 0;

for ($i = 0; $i < strlen($str); $i++) {
    if ($str[$i] == 'a' || $str[$i] == 'e' || $str[$i] == 'i' || $str[$i] == 'o' || $str[$i] == 'u') {
        $count++;
    }
}
echo "Number of vowels in \"$str\": " . $count;
?>


