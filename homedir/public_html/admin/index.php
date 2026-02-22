<?php 
@session_start();
include "config.php";
if(@$_SESSION['loveexceladmin']!="")
{
?>
<script type="text/javascript">
window.location.href = 'dashboard.php';
</script>
<?php 
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin</title>
<!-- BOOTSTRAP STYLES-->
<link href="assets/css/bootstrap.css" rel="stylesheet" />
<!-- FONTAWESOME STYLES-->
<link href="assets/css/font-awesome.css" rel="stylesheet" />
<!-- CUSTOM STYLES-->
<link href="assets/css/custom.css" rel="stylesheet" />
<!-- GOOGLE FONTS-->
<link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
$(document).ready(function(e) {
  $('#username').keypress(function(e){
      if(e.keyCode==13)
      $('#login_btn').click();
    });
	$('#password').keypress(function(e){
      if(e.keyCode==13)
      $('#login_btn').click();
    });
	 $('#radio1').keypress(function(e){
      if(e.keyCode==13)
      $('#login_btn').click();
    });
	$('#radio2').keypress(function(e){
      if(e.keyCode==13)
      $('#login_btn').click();
    });
  $("#login_btn").click(function(e) {
  //insert data into database
 

  var edata = $("#loginform").serialize();	
if($("#username").val()=="" || $("#password").val()=="")
		{
			$("#fillall").show();
		}
else if($("#username").val()!="" && $("#password").val()!="")
		{
			$("#fillall").hide();
			

		
	$.ajax({
		
		url:"loginapi.php",
		type:"POST",
		data:edata,
		success: function(res)
		{
		$('#message').html(res);
		if(res == ' <label class="label label-success center-block" style="width:250px;height:auto;line-height:15px;font-size:13px;">Logged In</label>'){
		window.location.href = 'dashboard.php';
		}
		}
		});
		}
		
});

});



</script>
</head>
<body>

<div id="wrapper">
  <nav class="navbar navbar-default navbar-cls-top " role="navigation" style="margin-bottom: 0">
    <div class="navbar-header"> <a class="navbar-brand" href="index.html">Admin</a> </div>
    <div style="color: white;
padding: 15px 50px 5px 50px;
float: right;
font-size: 16px;"></div>
  </nav>
  <div id="page-wrapper" style="margin:0 auto;">
    <div id="page-inner">
      <div id="confirmmessage"></div>
      <div class="row">
        <div class="col-md-12 text-center">
          <h2 >LOG IN</h2>
          <h5>Welcome , Love to see you back. </h5>
        </div>
      </div>
      <!-- /. ROW  -->
      <hr />
      <div style="width:100%;"> 
        
        <!-- Form Elements -->
        <div class="panel panel-default" style="margin:auto !important;width:320px;">
          <div class="panel-heading" style="background-color:#C90000;border-color:#C90000;text-align:center;color:white;"> LOG IN </div>
          <div class="panel-body">
            <div class="row">
              <form id="loginform" action="#" method="post">
                <div class="col-md-12">
                <div class="form-group input-group"> <span class="input-group-addon"><i class="fa fa-user"></i></span>
                  <input type="text" name="username" id="username" class="form-control" placeholder="Username" />
                </div>
                <div class="form-group input-group"> <span class="input-group-addon"><i class="fa fa-lock" style="font-size:18px;"></i></span>
                  <input type="password" autocomplete="off" name="password" id="password" class="form-control" placeholder="Password" />
                </div>
               
                  
                <div id="message"></div>
                <label class="label label-danger center-block" id="fillall" style="width:250px;height:20px;line-height:15px;font-size:13px;display:none;">Please Fill All Fields</label>
                <button type="button" id="login_btn" class="btn btn-danger center-block">LOG IN</button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- End Form Elements --> 
    </div>
  </div>
  <!-- /. PAGE INNER  --> 
</div>
<!-- /. PAGE WRAPPER  -->
</div>
<!-- /. WRAPPER  --> 
<!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME--> 
<!-- JQUERY SCRIPTS --> 
<script src="assets/js/jquery-1.10.2.js"></script> 
<!-- BOOTSTRAP SCRIPTS --> 
<script src="assets/js/bootstrap.min.js"></script> 
<!-- METISMENU SCRIPTS --> 
<script src="assets/js/jquery.metisMenu.js"></script> 
<!-- CUSTOM SCRIPTS --> 
<script src="assets/js/custom.js"></script>
</body>
</html>
