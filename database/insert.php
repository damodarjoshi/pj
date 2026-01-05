<?php
require_once('connectdb.php');
$sql = "INSERT INTO student(name,email)
VALUES ('bikash','bikash@gamil.com')";

$result = mysqli_query($connection,$sql);
if($result){
    echo"Record inserted sucessfully!";

}
else{
    echo "Querey failed".mysqli_error($connection);
}
?>