<?php
 
include('database.php');

 if($_SERVER['REQUEST_METHOD'] == "post") {
    $id=$_POST['ID'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $message=$_POST['message'];
 }
$sql="UPDATE contact_messages SET name='$name', email='$email', message='$message', WHERE id='$id";
 
if($_conn->query($sql) === TRUE) {
    echo "UPDATED SUCCESSFULLY";

} else {
    echo "Error updating record:" .$conn->error;
}

$_conn->close();


 
?>