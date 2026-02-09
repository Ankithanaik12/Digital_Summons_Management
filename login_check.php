<?php 
session_start();
include ("connects.php");
//include ("functions.php");
if(isset($_POST['btnlogin']))
{
	
$id=test_input($_POST['id']);
$password=test_input($_POST['password']);


$conn=connectdb();
//mysql_connect("localhost", "root","");
$sql="Select * from officier where number= '".$id."' and upassword= '".$password."'";
	$result=$conn->query($sql);
	if($result->num_rows>0)
	{
				$_SESSION['USERID']=$id;

				/*while($row=$result->fetch_assoc())
				{
				$_SESSION['UMOBILE']=$row['cmobile'];	
				}*/
			  
					header("location: officierdashboard.php");
	}
	else
	{
		
		echo'<script type="text/javascript">alert("Incorrect Username or Password! Please check ID or Password!!!");window.history.back(); </script>';
	}
}


function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>

