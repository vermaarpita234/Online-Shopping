<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
	<script type="text/javascript" src="js/jquery-slim.min.js"></script>
	<script type="text/javascript" src="js/popper.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.js"></script>
	<style type="text/css">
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
		#c{
			height: 100px;
			width: 200px;
			float: left;
			margin-left: 20px;
			margin-top: 20px;

		}
		#c h3{
			color: white;
			text-align: center;
			margin-top: 15px;

		}
		#c h5{
			color: white;
			text-align: center;
			
		}
	</style>
</head>
<body>
<div class="container-fluid">
	<div class="row">
		<div class="col-sm-12"  style="height: 50px;background-color: skyblue">
						<ul>
					<li><h1 id="h1">Speedo</h1></li>
					<li><a href="homepage.php">Home</a></li>
					<li style="width: 200px"><a href="registration_show_page.php">All Registration</a></li>
					<li><a href="contect_show_page.php">All Contact</a></li>
					<li><a href="buynow_show_page.php">All Order</a></li>
					<li><a href="admin_change_pass.php"><button class="btn btn-danger">Change Password</button></a>
					<li><a href="admin_logout.php"><button class="btn btn-danger">logout</button></a>

				    

				</ul>
		</div>
	</div>
	<div class="row">
		<div class="col-sm-12" style="height:600px;background-color: whitesmoke">
         <div class="row">
         	<div class="col-sm-12" style="height: 200px;">
         		<div class="card" id="c" style="background-color: skyblue"><h3>1,359</h3><h5>Customer Online</h5></div>
         		<div class="card" id="c" style="background-color: black"><h3>$7,349.90</h3><h5>Today's sales</h5></div>
         		<div class="card" id="c" style="background: skyblue"><h3>26</h3><h5>open tickets</h5></div>
         		<div class="card" id="c" style="background: black"><h3>776</h3><h5>New Order</h5></div>
         		<div class="card" style="height: 480px;width: 300px;margin-left: 20px;margin-top: 20px">
         			
         			<img src="picture/pic8.jpg">
         		</div>


         	</div>

         </div>
         <div class="row">
         	<div class="col-sm-12">
         		<div class="card" style="height: 300px;width: 860px;margin-left: 20px"><img src="picture/pic6.jpg"></div>
         	</div>
         </div>
        
	</div>
</div>
</body>
</html>