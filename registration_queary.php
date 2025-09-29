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

 $d=$_POST['no'];
  //echo "$d";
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


$ins="insert into ragistration(name,email,password,phone,date,time)  
values('$a','$b','$c','$d','$date','$time')";

if(mysqli_query($connection,$ins))
{
  //echo "data insert";
     $in="insert into login(email,password,date,time)  values('$b','$c','$date','$time')";
     if(mysqli_query($connection,$in))
     {
       //echo "data insert";
  
        echo "<script>window.location.href='regitration.php';alert('Congrats your Data Submitted');</script>";
  
  
      }
      else
      {
       echo "koi galti";
       }
}
else
{
  //echo "koi galti";
}

?>

      
  