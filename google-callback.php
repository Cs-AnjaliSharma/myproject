<?php

include 'config.php';

if(isset($_GET['code']))
{

$token =
$client
->fetchAccessTokenWithAuthCode(
$_GET['code']
);

if(
isset(
$token['error']
)
)
{

die(
"Login Failed"
);

}

$client
->setAccessToken(
$token
);

$google =
new Google_Service_Oauth2(
$client
);

$user =
$google
->userinfo
->get();

$name =
$user->name;

$email =
$user->email;

$google_id =
$user->id;


/*
CHECK USER
*/

$check =
mysqli_query(

$conn,

"SELECT *
FROM students
WHERE email='$email'"

);

if(
mysqli_num_rows(
$check
)==0
)
{

mysqli_query(

$conn,

"INSERT INTO students
(
name,
email
)

VALUES(

'$name',

'$email'

)"

);

}


$_SESSION['name']
=
$name;

header(
"Location: dashboard.php"
);

exit();

}

header(
"Location:index.php"
);

?>