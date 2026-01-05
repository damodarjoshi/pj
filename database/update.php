<?php
require_once('connectdb.php');
$sql ="update student
set name = 'Damodarjoshi' where id = 6";

$result = mysqli_query($connection,$sql);

if($result){
    echo "Record update sucessfully";

}
else{
    echo"Query failed:". mysqli_error($connection);
}

?> 