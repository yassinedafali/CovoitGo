<?php 
$host ="127.0.0.1";
$user="root";
$passeword="dafali@2005";
$database="covoitgo";
$port=3306;

$con=new mysqli(
    $host,
    $user,
    $passeword,$database,$port);
if($con->connect_error){
    die("Connection failed: " . $con->connect_error);
}
?>
