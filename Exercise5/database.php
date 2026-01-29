<?php

$db_server="localhost";
$db_user="root";
$db_password="";
$db_name="form_app";
$_conn="";

try {
    $_conn=mysqli_connect($db_server,$db_user,$db_password,$db_name);
} catch (mysqli_sql_exception) {
    echo "<p>Database connection failed</p>";
}
if($_conn) {
    echo "<p>Database connection is successful</p>";
}

?>