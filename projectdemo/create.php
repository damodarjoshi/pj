<?php
require_once('connectdb.php');
$sql = "CREATE TABLE IF NOT EXISTS student(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE

)";
$result = mysqli_query($connection,$sql);

if($result){
    echo"Table Created Sucessfully";

}
else{
    echo "Query Failed:". mysqli_error($connection);

}
?>









   