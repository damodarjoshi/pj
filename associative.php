<?php
$student = [
    "name"=> "Ram",
    "age"=> 21,
    "grade"=>"A"
];
foreach ($student as $x) {
  echo "$x <br>";
}
echo "\n<br>";

$student = [
    "name"=> "Damodar",
    "age"=> 22,
    "grade"=>"B",
    "rollno"=> 45
];


  foreach ($student as $x) {
  echo "$x <br>";
}
    
?>




<?php
$grades = [
    "Aarav" => "A+",
    "Sita" => "A",
    "Bipin" => "B+",
    "Nirmala" => "A",
    "Kiran" => "B",
    "Laxmi" => "A+",
    "Prakash" => "B",
    "Mina" => "A",
    "Ganesh" => "C+",
    "Sunita" => "B+"
];


echo "<h4>Student Grades</h4>";
echo "<table border = '5'>";
echo "<tr><td>Name</td><td>Grade</td></tr>";

foreach ($grades as $name => $grade) {
    echo "<tr><td>$name</td><td>$grade</td></tr>";
}

echo "</table>";
?>

<?php
$fruits = ["Apple, Banana", "Orange", "Mango"];
for ($i = 0; $i < count($fruits); $i++) {
    echo $fruits[$i] . "<br>";
}
?>

// associate array example


<?php
$Student = ["name" => "Rita", "age" => 20,"grade" => "A"];
foreach ($Student as $key => $value) {
    echo "$key : $value <br>";
}
?>

<?php
$inventory = [["fruit" => "Apple", "quantity" => 50, "price" => 0.5], 
              ["Drink" => "Orange Juice", "quantity" => 30, "price" => 1.5], 
              ["vegetable" => "Carrot", "quantity" => 20, "price" => 0.8]];

foreach ($inventory as $item) {
    echo "Item: " . $item["fruit"] . ", Quantity: " . $item["quantity"] . ", Price: $" . $item["price"] . "<br>";
}
?>