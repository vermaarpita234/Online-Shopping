<?php
session_start();
$a=$_POST['e'];
$b=$_POST['p'];
$connection=mysqli_connect("localhost","root","","shoping");
if(!$connection)
{
	echo "connection failed";

}
else
{
	//echo "connection ok";
}
$sel="select * from ragistration where email='$a' or password='$b'";
$res=mysqli_query($connection,$sel);
$r=mysqli_fetch_array($res,MYSQLI_BOTH);
if($a=='' or  $b=='')
{
		header("location:login.php");

}
else	
{
	if($r['2']==$a)
	{
		if($r['3']==$b)
		{
			$_SESSION['user']=$a;
			//echo "ok";
			header("location:profile.php");

		}
		else
		{
			echo "<script>window.location.href='login.php';alert('Your Password is wrong');</script>";
  
		}
	}
	else
	{
		echo "<script>window.location.href='login.php';alert('your E-mail ID is wrong');</script>";
  
	}
}
?>