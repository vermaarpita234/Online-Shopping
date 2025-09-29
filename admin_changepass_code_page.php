<?php

$a=$_POST['op'];
  //echo "$a";
  //echo "</br>";

 $b=$_POST['np'];
  //echo "$b";
  //echo "</br>";

 $c=$_POST['cp'];
  //echo "$c";
  //echo "</br>";

 session_start();
 $sesid=$_SESSION['user'];

 if(!$sesid)
{
    header("location:dashboard.php");
}

$connection=mysqli_connect("localhost","root","","shoping");

$sel="select * from adminlogin where email='$sesid'";
$res=mysqli_query($connection,$sel);
$r=mysqli_fetch_array($res,MYSQLI_BOTH);

if($r['3']==$a)
{
	if($b==$c)
	{
		$up="update ragistration set password='$b' where email='$sesid'";
		if(mysqli_query($connection,$up))
		{
			echo "<script>window.location.href='admin_change_pass.php';alert('Your Password is changed');</script>";
  
			//header("location:profile.php");
		}
		else
		{
		
			echo "<script>window.location.href='admin_change_pass.php';alert('Password not changed');</script>";
  
		}
	}
	else
	{

		echo "<script>window.location.href='admin_change_pass.php';alert('Your New and Confirm Pssword not matched');</script>";
  
	}
}
else
{
	echo "old password not match";
	echo "<script>window.location.href='admin_change_pass.php';alert('Your old password not match');</script>";
  
}
?>