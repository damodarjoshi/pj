<?php

$fh = fopen("test.txt", "r") or die("Unable to open file!");
$line =  fgets($fh);
echo "<br>{$line}";
fclose($fh);

?>