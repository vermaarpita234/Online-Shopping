<!DOCTYPE html>
<html>
<head>
	<title></title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script type="text/javascript" src="js/jquery-slim.min.js"></script>
    <script type="text/javascript" src="js/popper.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href=".css">
    <style type="text/css">
        #mno ul
    {
        list-style-type: none;
        margin-left: 300px;
    }
     #mno ul li{
            height: 50px;
            width: 120px; 
            float: left;

            text-align: center; 
            
        }
         #mno ul li a{
            text-decoration: none;
            font-size:18px;
            line-height: 30px;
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
    height: 250px;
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
            font-size:18px;
            color: white;
            line-height: 30px; 
            font-style: italic;
        }
        th{
            font-size: 25px;
            color: white;
            margin-top: 10px;
        }
        td{
            font-size: 20px;
            color: white;
            margin-top: 10px;
        }
        label{
            font-size: 25px;
            color: white;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12"  style="height: 50px;background-color: skyblue" id="mno">
                        <ul>
                    <li><h1 id="h1">Speedo</h1></li>
                    <li><a href="homepage.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="regitration.php">Registration</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="contect_us.php">Contect Us</a></li>
                    

                </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12" style="height: 500px;background-color: blue" id="m">
               <div class="row"> 
               <div class="col-sm-4"></div>
               <div class="col-sm-4">   
    <form action="changepass_code.php" method="post">
                    <div class="form-group">
                        <label>Old Password</label>
                        <input type="password" name="op" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="Password" name="np" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="Password" name="cp" class="form-control">
                    </div>
 
    <a href="logout.php"><button class="btn btn-danger">Change</button></a>
</form>
</div>
</div>
<div class="col-sm-4"></div>
</div>
</div>
<div class="row">
        <div class="col-sm-12" style="height: 400px;background-color: black">
            <div class="footer">
                    <div class="row">
                        <div class="col-sm-12"><div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" style="color: blue;width: 2000px"></div></div>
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
                                <li><a href="countect_us.php" style="font-style: italic;">Contect</a></li>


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
                    <div class="row"><div class="col-sm-12" style="height: 50px;background-color: green;margin-top: 100px;width: 1530px;margin-left: 20px">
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