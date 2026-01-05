<?php

$fileHandle = fopen("test.txt", "w") or die("Unable to open file!");
$txt = "Hello World! My name is Damodar Joshi. \n I am from Kathamanudu.\n helooo i am here bro.";
fwrite($fileHandle, $txt) or die("Unable to write to file!");
fclose($fileHandle);
echo "File created and text written successfully.\n";

?>


