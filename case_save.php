<?php 
session_start();
include ("connects.php");
//include ("functions.php");
if(isset($_POST['btnsubmit']))
{
	
$cid=test_input($_POST['cid']);
$message=test_input($_POST['message']);



//mysql_connect("localhost", "root","");
$mysqli=connectdb();
$query = "INSERT INTO casedb(cid,message) VALUES(?,?)";
$statement = $mysqli->prepare($query);
//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
$statement->bind_param('ss',$cid,$message);



if($statement->execute())
{
	echo '<script type="text/javascript"> window.location="officierdashboard.php"; alert("Your case is saved successfully");window.history.back();</script>';
  //echo'your feedback is sent';
}
else
{
   echo '<script type="text/javascript">alert("Error! May be duplicate value"); window.history.back();</script>';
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

