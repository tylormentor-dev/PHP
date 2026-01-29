<?php

include ('database.php');

if($SERVER['REQUEST_METHOD'] == "POST") {
    $id=$_POST['id'];

$sql="DELETE FROM contact_messages WHERE id='$id'";

if($_conn->query($sql)) {
    echo "Recorded deleted successfully";
} else {
    echo "Error deleting record:" .$_conn->error;
}

$_conn->close();
}

?>