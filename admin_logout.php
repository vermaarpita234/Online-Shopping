<?php
session_start();
$sesid=$_SESSION['user'];
session_destroy();
header("location:homepage.php");
?>