<?php 
include 'connects.php';
session_start();
if(isset($_POST['btnsubmit']))
{
$name=test_input($_POST['name']);
$number=test_input($_POST['number']);
$upassword=test_input($_POST['upassword']);
$email=test_input($_POST['email']);
$address=test_input($_POST['address']);
$city=test_input($_POST['city']);	

$mysqli=connectdb();
$sql="select * from officier where number='".$number."'";
$result=$mysqli->query($sql);
	if($result->num_rows>0)
	{
		echo '<script type="text/javascript">alert("Mobile/ID  already exists. Please choose another ID.!"); window.history.back();</script>';
	}
	else
	{	
		$query = "INSERT INTO  officier(name,number,upassword,email,address,city) VALUES(?,?,?,?,?,?)";
		$statement = $mysqli->prepare($query);
		//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
		$statement->bind_param('ssssss',$name,$number,$upassword,$email,$address,$city);
		if($statement->execute())
		{
			//sending mail
			
		/*	$to = $email;
			$subject = "Registration successfully done!!!";
			$txt = "Hi! Your registration is done in ADVOCATE DIARY App. Now you can save unlimited cases. Thank You";
			$headers = "From: secretsnowy37@gmail.com";
			 //"Cc: secretsnowy37@gmail.com \r\n" ;
			mail($to,$subject,$txt,$headers);
			//mail ended*/
			$_SESSION['USERID']=$mobile;
			
		echo '<script type="text/javascript">alert("Registration successfully done!!!") ;  window.location="login.html";</script>';	
		}
		else
		{
		   echo '<script type="text/javascript">alert("Error... in registration try again!") ;  window.history.back();</script>';
		}
		
		$statement->close();
		
	}	
}

function test_input($data) 
{
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}


?>
