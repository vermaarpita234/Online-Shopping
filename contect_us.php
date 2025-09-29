<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
	<script type="text/javascript" src="js/jquery-slim.min.js"></script>
	<script type="text/javascript" src="js/popper.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.js"></script>
	<style type="text/css">
	#a{
			height: 600px;
			width: 900px;
			margin-left: 350px;
			margin-top: 70px;
			float: left;
			background: white;
		}
		#b{
			height: 530px;
			width: 480px;
			margin-left: 260px;
			margin-top: -630px;
			float: left;
			color: white;
			background: darkblue;
		}
		#m{
	     	height: 35px;
	     	width: 35px;
	     	margin-left: 35px;
	     	margin-top: 30px;
	     	border-radius: 50%;
         }
         #n{
	     	height: 30px;
	     	width: 30px;
	     	float: left;
	     	margin-left: 70px;
	     	margin-top: 60px;
	     	border-radius: 50%;

        }
       h3{
        	margin-left: 100px;
        	font-size: 23px;
        }
        input{
        	margin-left: 450px;
        	height: 40px;
        	width: 300px;
        	font-size: 20px;
        	text-align: center;
        	background: whitesmoke;
        	color: white;
        	border:none;
        	outline: none;
        }
        button{
        	height: 50px;
        	width: 180px;
        	text-align: center;
        	margin-left: 450px;
        	margin-top: 30px;
        	font-size: 25px;
        	border-radius: 25px 25px;
        	color: white;
        	background: skyblue;
        	border:none;
        }
        ul
	{
		list-style-type: none;
		margin-left: 300px;
	}
	 ul li{
			height: 50px;
			width: 120px; 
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
		    margin-left: -300px;
			background: linear-gradient(red,yellow,green);
			-webkit-text-fill-color:transparent;
			-webkit-background-clip:text;
		}
		#a12{
	height: 15px;
	background-color: blue;
}

#a13{
	height: 100px;
}
#a14{
	height: 290px;
}
#a14 ul
	{
		list-style-type: none;
		margin-left: 100px;
	}
		#a14 ul li{
			height: 50px;
			width: 250px; 
			font-size:20px;
			font-weight: bold; 
            color: white;
            font-style: italic;
			//text-align: center; 
			
		}
		#a14 ul li a{
			text-decoration: none;
			font-size:25px;
			color: white;
			line-height: 50px;
			font-weight: bold; 
			font-style: italic;
		}
    </style>
</head>
<body style="background-color: skyblue">
<div class="container-fluid">
	<div class="row">
		<div class="col-sm-12" style="height: 50px;background-color: skyblue">
			<ul>
					<li><h1 id="h1">Speedo</h1></li>
					<li><a href="homepage.php">Home</a></li>
					<li><a href="about.php">About</a></li>
					<li><a href="shop.php">Shop</a></li>
					<li><a href="regitration.php">Registration</a></li>
					<li><a href="login.php">Login</a></li>
					<li><a href="contect_us.php">Contect Us</a></li>
				    

				</ul>
				<hr style="height: 15px;background-color: green;margin-top: 60px;">
		</div>
	</div>
	<div class="row" style="height: 800px">
		<div class="col-sm-8" id="a">
			<h1 style="margin-left: 450px;margin-top: 60px">Get in Touch</h1>
	<h3 style="margin-left: 450px;color: #696969">Feel free to drop us a line below!</h3>
	<form action="contect_queary.php" method="post">
	<input type="text" name="n" placeholder="Name......" style="color: black"><br><br>
	<input type="email" name="e" placeholder="Email......" style="color: black"><br><br>
	<input type="text" name="m" placeholder="Your Massage...." style="height: 120px;color: black" ></input><br>
	<button>SEND</button>
</form>
		</div>
        <div class="col-sm-4" id="b">
        	<h1 style="margin-left: 30px;">Contect Us</h1>
	<div id="m" style="background: url(picture/location.jpg);background-size: 100% 100%"></div>
	<div id="m" style="background: url(picture/email.jpg);background-size: 100% 100%"></div>
	<div id="m" style="background: url(picture/s.jpg);background-size: 100% 100%"></div>
	<div id="m" style="background: url(picture/phone.jpg);background-size: 100% 100%"></div>

    <h3 style="margin-top: -230px;">Ambedkarnager,U.P.</h3>
    <h3 style="margin-top: 40px;">Speedo@gmail.com</h3>
    <h3 style="margin-top: 40px">Speedo</h3>
    <h3 style="margin-top: 40px">+33619530144</h3>
	<div id="n" style="background: url(camrab.jpg);background-size: 100% 100%"></div>
	<div id="n" style="background: url(twe.jpg);background-size: 100% 100%"></div>
	<div id="n" style="background: url(in.jpg);background-size: 100% 100%"></div>
        </div>
	</div>
	<div class="row" >
		<div class="col-sm-12"s style="height: 400px;background-color: black">
			<div class="footer">
					<div class="row">
						<div class="col-sm-12"><div class="progress">
	                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="color: blue;width: 100%"></div></div>
					</div>
					<div class="row">
						<div class="col-sm-4" id="a14">
							<ul>
								<li><h1 style="color: brown">My Skills</h1></li>
								<li>Analytical Skill</li>
								<li>Problem-solving Skill</li>
								<li>Critical-thinking Skill</li>
								<li>Detail-oriented</li>
								<li>Multitasking</li>
								<li>Self-motivated</li>
                                
							</ul>
						</div>
						<div class="col-sm-4" id="a14">
							<ul>
								<li><h1 style="color: brown">Navigate</h1></li>
								<li><a href="homepage.php" style="font-style: italic;">Home</a></li>
								<li><a href="shop.php" style="font-style: italic;">Shop</a></li>
								<li><a href="about.php" style="font-style: italic;">About</a></li>
								<li><a href="contect_us.php" style="font-style: italic;">Contect</a></li>


							</ul>
						</div>
						<div class="col-sm-4" id="a14">
							<ul>
								<li><h1 style="color: brown">Contect:</h1></li>
								<li>Ambedkarnager</li>
								<li>speedo@gmail.com</li>
								<li>7689949239</li>
								<li>Utter Pradesh , India</li>
							</ul>
						</div>

					</div>
				    <div class="row"><div class="col-sm-12" style="height: 50px;background-color: green;margin-top: 40px">
						<footer>
                              <div class="footer-copyright text-center py-3" style="font-style: initial;font-size: 20px;font-weight: bold;">© 2021 Copyright:<a href="homepage.php" style="font-style: initial;font-size: 20px;font-weight: bold;color: black"> Speedo.com</a>
                              </div>
                         </footer>
					</div></div>
				</div>
			</div>
			
		</div>
	</div>
</div>
</body>
</html>