<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // $username = htmlspecialchars($_POST['username']);
    // $password = htmlspecialchars($_POST['password']);
    // echo "<h2>Your Input:</h2>";    
    // echo "Username: " . $username . "<br>";
    // echo "Password: " . $password . "<br>";
    //use of filter_input
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);
    echo "<h2>Your Input (using filter_input):</h2>";
    echo "Username: " . $username . "<br>";
    echo "Password: " . $password . "<br>";
}
else {
    echo "No data received.";
}

// echo "FIle: {$_SERVER['PHP_SELF']}<br>";
// echo "SERV ER:{$_SERVER['SERVER_NAME']}<br>";
// echo "Client IP: {$_SERVER['REMOTE_ADDR']}<br>";
// echo "User Agent: {$_SERVER['HTTP_USER_AGENT'] }<br>";
?> 