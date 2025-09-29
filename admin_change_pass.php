<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script type="text/javascript" src="js/jquery-slim.min.js"></script>
    <script type="text/javascript" src="js/popper.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href=".css">
</head>
<body>
<div class="container-fluid">
	<div class="row">
		<div class="col-sm-12" style="height: 500px;background-color: blue" id="m">
               <div class="row"> 
               <div class="col-sm-4"></div>
               <div class="col-sm-4">   
    <form action="admin_changepass_code.php" method="post">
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
	</div>
</div>
</body>
</html>