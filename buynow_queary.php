<?php
$a=$_POST['n'];
  //echo "$a";
  //echo "</br>";

 $b=$_POST['e'];
  //echo "$b";
  //echo "</br>";

 $c=$_POST['p'];
  //echo "$c";
  //echo "</br>";

 $d=$_POST['c'];
  //echo "$d";
 // echo "</br>";
 $e=$_POST['q'];
  //echo "$e";
 // echo "</br>";
 $f=$_POST['s'];
  //echo "$f";
 // echo "</br>";
 $g=$_POST['t'];
  //echo "$g";
 // echo "</br>";
 $h=$_POST['a'];
  //echo "$h";
 // echo "</br>";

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


$ins="insert into buynow(name,email,mobile,city,quantity,size,color,address,date,time)  
values('$a','$b','$c','$d','$e','$f','$g','$h','$date','$time')";

if(mysqli_query($connection,$ins))
{

	     //echo "data insert";
       echo "<script>window.location.href='buy_now.php';alert('your order successfull');</script>";
}
else
{
	echo "koi galti";
}

?>