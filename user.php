<?php


// paramater less function
function greetUser() {
     echo "ma PHP sekdai xuu hai sathi haruu <br>";

}
greetUser();


// parameterized function
function displaySum($a, $b) {
    $sum = $a + $b;
    echo "The sum of $a and $b is: $sum";
}

displaySum(5, 10);

// returning value from function
function multiply($x, $y) {
    return $x * $y;
}   
$result = multiply(4, 6);
echo "<br>The product is: $result<br>";


function welcomeUser($name = "Damodar Joshi"){
    echo "Welcome, $name!<br>";
}
welcomeUser();
welcomeUser("Safal K.c");


function testLocal(){
    $x = 10;
    echo "inside function: $x<br>";

}

testLocal();
echo "outside function: $x<br>"; // This will cause an undefined variable notice

// global variable example

$y = 50;
	function testGlobal(){
		global $y;
		echo "Value of globle y inside function:$y <br> ";
		
	}
	testGlobal();
	echo"outside the Function:$y";


function testSuperGlobal(){
   
}
testSuperGlobal();  

?>