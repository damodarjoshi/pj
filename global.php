<?php
$y = 50;
function testGlobal(){
    global $y;
    echo "Value of globle y inside function:$y <br> ";

}
testGlobal();
echo"outside the Function:$y <br>";
// using $GLOBALS array
$x = 20;
 function testLocal(){
     echo $GLOBALS['x'];

 }
 testLocal();
    echo "<br>outside function: $x<br>"; // This will cause an undefined variable notice
// global variable example

?>