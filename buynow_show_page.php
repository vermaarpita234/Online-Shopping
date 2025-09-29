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
$sel="select * from buynow";
$res=mysqli_query($connection,$sel);
?>

<!DOCTYPE html>
<html>
<head>

<title></title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
   <script type="text/javascript" src="js/jquery-slim.min.js"></script>
   <script type="text/javascript" src="js/popper.min.js"></script>
   <script type="text/javascript" src="js/bootstrap.js"></script>
   <style type="text/css">
      th{
         border:1px solid;
      }
      td{
         border:1px solid;
      }
       ul
   {
      list-style-type: none;
      margin-left: 0px;
   }
    ul li{
         height: 50px;
         width: 150px; 
         float: left;

         text-align: center; 
         
      }
       ul li a{
         text-decoration: none;
         font-size:18px;
         line-height: 50px;
         font-weight: bold; 
         color: black;
      }
      #h1{
         font-size: 45px;
         text-align: left;
          
         background: linear-gradient(red,yellow,green);
         -webkit-text-fill-color:transparent;
         -webkit-background-clip:text;
      }
   </style>
</head>
<body>
   <div class="container-fluid">
   <div class="row">
      <div class="col-sm-12"  style="height: 50px;background-color: skyblue">
                  <ul>
               <li><h1 id="h1">Speedo</h1></li>
               <li><a href="dashboard.php">Home</a></li>
               <li style="width: 200px"><a href="registration_show_page.php">All Registration</a></li>
               <li><a href="contect_show_page.php">All Contact</a></li>
               <li><a href="buynow_show_page.php">All Order</a></li>
               <li><a href="admin_change_pass.php"><button class="btn btn-danger">Change Password</button></a>
               <li><a href="admin_logout.php"><button class="btn btn-danger">logout</button></a>

                

            </ul>
      </div>
   </div>
   <div class="row">
      <div class="col-sm-12" style="height: 800px">
         <div class="row">
            <div class="col-sm-3"></div>
            <div class="col-sm-6">
   <h1 style="text-align: center;">All Orders</h1>
   <table style="border:1px solid">
   	<tr>
   		<th>ID</th>
   		<th>NAME</th>
   		<th>E-MAIL</th>
   		<th>Mobile No.</th>
   		<th>City</th>
   		<th>Quantity</th>
   		<th>Size</th>
         <th>color</th>
         <th>Address</th>
         <th>Date</th>
         <th>Time</th>
        
   	</tr>
   	<?php
   
   while($r=mysqli_fetch_array($res,MYSQLI_BOTH))
   {
      ?>
      <tr>
         <td><?php echo $r['0'];?></td>
         <td><?php echo $r['1'];?></td>
         <td><?php echo $r['2'];?></td>
         <td><?php echo $r['3'];?></td>
         <td><?php echo $r['4'];?></td>
         <td><?php echo $r['5'];?></td>
         <td><?php echo $r['6'];?></td>
         <td><?php echo $r['7'];?></td>
         <td><?php echo $r['8'];?></td>
         <td><?php echo $r['9'];?></td>
         <td><?php echo $r['10'];?></td>


        <td><a href="delete.php?ids=<?php echo $r['0'];?>">Delete</a></td>
         
      </tr>
   <?php   
   }
   ?>
   </table>
</div>
</div>
</div>
</body>
</html>