<?php 
session_start();
include ("connects.php");
//include ("functions.php");
if(isset($_POST['btnsubmit']))
{
	
$name=test_input($_POST['name']);
$email=test_input($_POST['email']);
$number=test_input($_POST['number']);
$message=test_input($_POST['message']);




//mysql_connect("localhost", "root","");
$mysqli=connectdb();
$query = "INSERT INTO feedback(name,email,number,message) VALUES(?,?,?,?)";
$statement = $mysqli->prepare($query);
//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
$statement->bind_param('ssss',$name,$email,$number,$message);



if($statement->execute())
{
	echo '<script type="text/javascript"> window.location="recipientdashboard.php"; alert("Your feedback is successfully sent!");</script>';
  //echo'your feedback is sent';
}
else
{
   echo '<script type="text/javascript">alert("Error... in posting feedback try again!"); </script>';
}
$statement->close();
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>

