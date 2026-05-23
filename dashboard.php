<?php

session_start();

if(
!isset(
$_SESSION['name']
)
)
{

header(
"Location:index.php"
);

exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<title>

Dashboard

</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{

background:
linear-gradient(
135deg,
#4f46e5,
#2563eb
);

height:100vh;

display:flex;

justify-content:center;

align-items:center;

}

.card{

background:white;

width:500px;

padding:40px;

border-radius:20px;

text-align:center;

box-shadow:
0 10px 30px
rgba(0,0,0,.2);

}

.avatar{

width:100px;

height:100px;

margin:auto;

border-radius:50%;

background:#2563eb;

color:white;

display:flex;

align-items:center;

justify-content:center;

font-size:40px;

margin-bottom:20px;

}

h1{

color:#222;

margin-bottom:10px;

}

p{

color:#777;

margin-bottom:25px;

}

.btn{

display:inline-block;

padding:12px 24px;

background:#ef4444;

color:white;

text-decoration:none;

border-radius:10px;

}

.btn:hover{

opacity:.9;

}

</style>

</head>

<body>

<div class="card">

<div class="avatar">

<?=

strtoupper(
substr(
$_SESSION['name'],
0,
1
)
)

?>

</div>

<h1>

Welcome

</h1>

<p>

<?=

$_SESSION['name']

?>

</p>

<a
class="btn"
href="logout.php"
>

Logout

</a>

</div>

</body>

</html>