<?php

include 'db.php';

$id = $_GET['id'];

$select = "SELECT * FROM students WHERE id='$id'";

$data = mysqli_query($conn, $select);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];

    $update = "UPDATE students 
               SET name='$name', email='$email'
               WHERE id='$id'";

    $result = mysqli_query($conn, $update);

    if($result)
    {
        header("Location: index.php");
    }
    else
    {
        echo "Data Not Updated";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Update Student Data</h2>

<form method="POST">

    <label>Name:</label><br>
    <input type="text"
           name="name"
           value="<?php echo $row['name']; ?>"
           required><br><br>

    <label>Email:</label><br>
    <input type="email"
           name="email"
           value="<?php echo $row['email']; ?>"
           required><br><br>

    <button type="submit" name="update">
        Update Data
    </button>

</form>

</body>
</html>