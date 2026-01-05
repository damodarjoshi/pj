<?php
require_once('connectdb.php');
$sql = "SELECT * from student";

$result = mysqli_query($connection,$sql);
if($result){
    while($row = mysqli_fetch_array($result)){
    echo $row['name']."".$row['email'];
}
}
else{
    echo"Query failed:".mysqli_error($dbc);
}

?> 