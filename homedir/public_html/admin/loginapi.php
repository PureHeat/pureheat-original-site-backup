 <?php 
@session_start();

include 'config.php';

	
	$username = $_POST['username'];
	$password = $_POST['password'];

	
	if($username=="admin" && $password=="admin123"){
		
	
					$_SESSION['loveexceladmin']=$_POST['username'];

echo '<label class="label label-success center-block" style="width:250px;height:auto;line-height:15px;font-size:13px;">Logged In</label>';
		
		}
	else{
		echo '<label class="label label-danger center-block" style="width:250px;height:20px;line-height:15px;font-size:13px;">Invalid Username Or Password</label>';
		}	
	
	
?>