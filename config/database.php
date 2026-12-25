<?php

$host = "127.0.0.1";
$user = "delivery_app";
$password = "dafali@2005";
$database = "covoitgo";
$port = 3306;

$con = new mysqli(
    $host,
    $user,
    $password,
    $database,
    $port
);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

echo "Connexion réussie!";
?>