<?php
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

$delid=$_REQUEST['ids'];
$del="delete  from ragistration where id=$delid";
if(mysqli_query($connection,$del))
{
 
   header("location:registration_show_page.php");
}
else
{
   echo "koi galti";
}
?>