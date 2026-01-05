<?php
require_once"connectdb.php";
if(isset($_POST['add'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO student(name,email) VALUES ('$name','$email')";
    mysqli_query($connection,$sql);

    $msg ="Student added sucessfully";

}

?>
<?php
require_once"connectdb.php";
try{
    $sql = "SELECT * FROM student ORDER BY id DESC";
    $list_res = mysqli_query($connection,$sql);
    
}
catch(Exception $e){
    $list_res=false;
    
    //show message if not already set
    if(!isset($msg)||$msg ==""){
        $msg = "Database Error". $e->getMessage();
    }

}

?>
<?php 
$edit_id="";
$edit_name="";
$edit_name="";

if(isset($_GET['edit'])){
    $edit_id =(int)$_GET['edit'];

    $sql = "SELECT * FROM student WHERE id = $edit_id";
    $res =  mysqli_query($connection,$sql);

    if(mysqli_num_rows($res) == 1){
         $row = mysqli_fetch_assoc($res);
         $edit_name =  $row['name'];
         $edit_email =  $row['email'];
    }
    else{
        $msg ="Record not found";
    }
}
?>
<?php
if(isset($_POST['update'])){

    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $email =$_POST['email'];

    $update_sql ="UPDATE student SET name= '$name', email = '$email' WHERE id = '$id'";
    if(mysqli_query($connection,$update_sql)){
        echo"Record updated sucessfully";
    }
    else{
        echo"Record update failed:". mysqli_error($connection);
    }


}
?>

<?php
if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    $sql = "DELETE FROM student WHERE id = $id";
    mysqli_query($connection,$sql);

    $msg = "Student deleted Sucessfully";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="crud.php" method="post">
        Name:
        <input type="text" name="name" >
        <br><br>

        Email:
        <input type="email" name="email">

        <input type="submit" name="add" value="Add Student">
    </form>

    <form action="crud.php" method="post">
        <input type="hidden" name="id" value="<?php echo  $edit_id;?>">

        Name:
        <input type="text" name="name" value="<?php echo  $edit_name;?>">
        <br><br>

        Email:
        <input type="email" name="email" value="<?php echo  $edit_email;?>">

        <input type="submit" name="add" value="Update Student">
        <a href="crud.php">Cancel</a>
    </form>
        <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        <?php
        if ($list_res && mysqli_num_rows($list_res) > 0) {
            while ($row = mysqli_fetch_array($list_res)) {
                ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td>
                        <a href="crud.php?edit=<?= $row['id']; ?>">Edit</a> |
                        <a href="crud.php?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='4'>No records found.</td></tr>";
        }
        ?>
    </table>

</body>
</html>
