<?php 
@session_start();
unset($_SESSION['loveexceladmin']);

header("Location:index.php");
?>