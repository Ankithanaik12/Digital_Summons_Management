<?php
function connectdb()
{
$dbhost= "localhost";
$dbuser= "root";
$dbpass = "";
$db = "digitaldb";
$conn = mysqli_connect($dbhost,$dbuser,$dbpass,$db);
if($conn->connect_error){die("connection fail".$mysqli->connect_error);}
return $conn;


}
?>