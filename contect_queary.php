<?php
$a=$_POST['n'];
  //echo "$a";
  //echo "</br>";

 $b=$_POST['e'];
  //echo "$b";
  //echo "</br>";

 $c=$_POST['m'];
  //echo "$c";
  //echo "</br>";

 

$connection=mysqli_connect("localhost","root","","shoping");
if(!$connection)
{
	echo "connection failed";

}
else
{
	//echo "connection ok";
}
$date=date("d/m/y");
date_default_timezone_set("asia/kolkata");
$time=date("h:i:sa");


$ins="insert into contect(name,email,massage,date,time)  
values('$a','$b','$c','$date','$time')";

if(mysqli_query($connection,$ins))
{
	//echo "data insert";
  echo "<script>window.location.href='contect_us.php';alert('Your Massage send Succsefully');</script>";
    
}
else
{
	echo "koi galti";
}

?>