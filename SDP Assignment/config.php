
<?php
$hostname = "localhost"; //127.0.0.1
$user = "root"; //
$password = "";
$database = "questhub";

$conn = mysqli_connect($hostname, $user, $password, $database);
if($conn===false){
    die("Connection failed" . mysqli_connect_error());
} 
?>