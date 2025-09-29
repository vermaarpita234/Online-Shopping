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
$sel="select * from adminlogin where email='$a' or password='$b'";
$res=mysqli_query($connection,$sel);
$r=mysqli_fetch_array($res,MYSQLI_BOTH);
if($a=='' or  $b=='')
{
		header("location:adminlogin.php");

}
else	
{
	if($r['1']==$a)
	{
		if($r['2']==$b)
		{
			$_SESSION['user']=$a;
			//echo "ok";
			header("location:dashboard.php");

		}
		else
		{
		
			echo "<script>window.location.href='adminlogin.php';alert('Password is wrong');</script>";
  
		}
	}
	else
	{
		//echo "E-mail is wrong";
		echo "<script>window.location.href='adminlogin.php';alert('E-Mail is wrong');</script>";
  
	}
}
?>.