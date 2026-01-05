<?php
file_put_contents("damodar.txt", "Hello World! My name is Damodar Joshi. \n I am from Kathamanudu.\n helooo i am here bro.");
$data = file_get_contents("damodar.txt");

if ($data !== false) {
    echo $data;
} else {
    echo "Error reading file.";
}
?>
