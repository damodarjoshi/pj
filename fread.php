<?php
$fh = fopen("test.txt", "r") or die("Unable to open file!");
$size = filesize("test.txt");
$line =  fread($fh,$size);
echo "<br>{$line}";
fclose($fh);    
?>