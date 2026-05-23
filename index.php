<?php

include 'db.php';
include 'config.php';

$login_url =
$client->createAuthUrl();

if(isset($_POST['submit']))
{

$name=
$_POST['name'];

$email=
$_POST['email'];

$password=
$_POST['password'];

$sql=
"INSERT INTO students
(
name,
email,
password
)

VALUES(

'$name',

'$email',

'$password'

)";

$result=
mysqli_query(
$conn,
$sql
);

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Student CRUD</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{

background:#f4f7fb;

padding:40px;

}

.container{

max-width:1100px;

margin:auto;

}

.card{

background:white;

padding:30px;

border-radius:15px;

box-shadow:
0 5px 20px
rgba(0,0,0,.08);

margin-bottom:30px;

}

h1{

color:#222;

margin-bottom:20px;

}

input{

width:100%;

padding:12px;

border:1px solid #ddd;

border-radius:8px;

margin-bottom:15px;

}

.btn{

background:#2563eb;

color:white;

padding:12px 20px;

border:none;

border-radius:8px;

cursor:pointer;

}

.google{

display:inline-block;

background:#ea4335;

color:white;

padding:12px 20px;

border-radius:8px;

text-decoration:none;

margin-bottom:20px;

}

table{

width:100%;

border-collapse:collapse;

}

th{

background:#2563eb;

color:white;

}

td,th{

padding:12px;

border:1px solid #ddd;

}

.edit{

color:#2563eb;

text-decoration:none;

}

.delete{

color:red;

text-decoration:none;

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>

Student Registration

</h1>

<a
class="google"
href="<?= $login_url ?>"
>

Login with Google

</a>

<form method="POST">

<input
type="text"
name="name"
placeholder="👤 Enter Name"
required
>

<input
type="email"
name="email"
placeholder="📧 Enter Email"
required
>

<input
type="password"
name="password"
placeholder="🔒 Enter Password"
required
>

<button
class="btn"
name="submit"
>

Save Data

</button>

</form>

</div>

<div class="card">

<h1>

Student Records

</h1>

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Action</th>

</tr>

<?php

$fetch=
mysqli_query(
$conn,
"SELECT * FROM students"
);

while(
$row=
mysqli_fetch_assoc(
$fetch
)
)
{

?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['name'] ?></td>

<td><?= $row['email'] ?></td>

<td>

<a
class="edit"
href="edit.php?id=<?=$row['id']?>"
>

Edit

</a>

|

<a
class="delete"
href="delete.php?id=<?=$row['id']?>"
>

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>