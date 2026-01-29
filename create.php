<?php 

include 'database.php';

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $message=$_POST['message'];

    $sql="INSERT INTO contact_messages (name,email,message) VALUES ('$name', '$email', '$message')";
 
if($_conn->query($sql) === TRUE) {
    echo "New record has been created";
} else {
    echo "Error" .$sql. "<br>". $_conn->error;
}

$conn->close();
}
?>