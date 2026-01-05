<?php 
 $animals = ['Cat', 'Dog'];
 $animals[] = 'giraffe';
 echo $animals[1];
 echo "\n<br>";
 $animals[1]= 'Elephant';   
 echo $animals[1];
?>



<?php
$students = ["Aarav", "Sita", "Bipin", "Nirmala", "Kiran", "Laxmi", "Prakash", "Mina", "Ganesh", "Sunita"];
echo "<h3>List of Students:</h3>";
foreach ($students as $index => $name) {
    echo ($index + 1) . ". " . $name . "<br>";
}
?>
