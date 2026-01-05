 <?php

// mysqli_connect('localhost',root,'stuents');
?>
<?php
DEFINE('DBHOST','localhost');
DEFINE('DBUSER','root');
DEFINE('DBPASSWORD','');
DEFINE('DBNAME','testdb');
try{
    $connection=mysqli_connect(DBHOST,DBUSER,DBPASSWORD,DBNAME)OR die('could not connect to my sql'.mysqli_connect_error());

}
catch(Exception $e){
    echo  $e->getMessage();

}
if($connection){
    echo"Connected to Databases";
}

?>

