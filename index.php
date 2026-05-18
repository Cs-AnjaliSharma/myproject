<?php
include 'db.php';

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO students(name, email)
            VALUES('$name', '$email')";

    $result = mysqli_query($conn, $sql);

    if($result)
    {
        echo "<p style='color:green;'>
                Data Inserted Successfully
              </p>";
    }
    else
    {
        echo "<p style='color:red;'>
                Data Not Inserted
              </p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>

    <style>

        table{
            border-collapse: collapse;
            width: 60%;
            margin-top: 20px;
        }

        table, th, td{
            border:1px solid black;
            padding:10px;
        }

    </style>

</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST">

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <button type="submit" name="submit">
        Save Data
    </button>

</form>

<hr>

<h2>Student Records</h2>

<table>

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

<?php

$fetch = "SELECT * FROM students";

$data = mysqli_query($conn, $fetch);

while($row = mysqli_fetch_assoc($data))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
   <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">
        Edit
    </a>

    |

    <a href="delete.php?id=<?php echo $row['id']; ?>">
        Delete
    </a>
</td>
</tr>

<?php
}
?>

</table>

</body>
</html>