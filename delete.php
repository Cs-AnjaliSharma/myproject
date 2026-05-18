<?php

include 'db.php';

$id = $_GET['id'];

$delete = "DELETE FROM students WHERE id='$id'";

$result = mysqli_query($conn, $delete);

if($result)
{
    header("Location: index.php");
}
else
{
    echo "Data Not Deleted";
}

?>