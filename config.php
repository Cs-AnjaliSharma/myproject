<?php

require 'vendor/autoload.php';

session_start();

$conn =
mysqli_connect(
"localhost",
"root",
"",
"student_db"
);

$client =
new Google_Client();

$client->setClientId(
getenv(
'CLIENT_ID'
));

$client->setClientSecret(
getenv(
'CLIENT_SECRET'
));

$client->setRedirectUri(
"http://localhost/myproject/google-callback.php"
);

$client->addScope("email");

$client->addScope("profile");

?>