<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INFORMATION </title>
</head>
<body>
    <form action="create.php" method="post">
        <label>Name:</label>
        <input type="text" name="name" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Message:</label>
        <input type="text" name="message" required><br>

        <button type="submit">Submit</button>
    </form>

    <h4>Update here:</h4>

    <form action="update.php" method="post">
        <label>ID (to update):</label>
        <input type="text" name="id" required><br>

        <label>New Name:</label>
        <input type="email" name="name" required><br>

        <label>New Email:</label>
        <input type="text" name="email" required><br>

        <label>UpdateD Message:</label>
        <input type="text" name="message" required><br>

        <button type="submit">Update</button>

        <br>

    </form>

    <h4>Delete here:</h4>

    <form action="delete.php" method="post">

    <label>ID (to delete):</label>
        <input type="text" name="id" required><br>

        <button type="submit">Delete</button>

    <br>
    </form>

    <h4>INFO:</H4>

    <li>
        <strong>Host Name:</strong> 

        <?php echo $_SERVER['HTTP_HOST']; ?>
    </li>

    <li>
        <strong>PHP Version:</strong>
        <?php echo phpversion(); ?>
    </li>

    <li>
        <strong>Request Method:</strong>
        <?php echo $_SERVER['REQUEST_METHOD']; ?>

    </li>

    <h4>READ HERE:</h4>

    <?php 

    include 'database.php';

    $sql='SELECT * FROM contact_messages';

    $result=$_conn->query($sql);

    if($result->num_rows>0){
        echo"
        <table border='1'>
        <tr> 
           <th>email</th>
           <th>name</th>
           <th>message</th>
        </tr>
    ";
    while($row=$result->fetch_assoc()) {
        echo "
        <td>".$row['email']."</td>
        <td>".$row['name']."</td>
        <td>".$row['message']."</td>
        ";
    }
    }else{
        echo"no results";
    }
     $conn->close();
     ?>

    


</body>
</html>