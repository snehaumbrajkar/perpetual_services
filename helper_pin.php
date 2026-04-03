<?php
	//Include function file
	require_once('lib/functions1.php');
	$db = new class_functions();
	
	/*if(isset($_POST['submit_btn']))
	{
		$var_password	=	$_POST['password'];
		if($db_password=="")
		{
			echo "This user is not registered with us. Check Mobile Number";
		}
		else
		{	
		if($var_password==$db_password)
		{
			
		}
		
	}*/
?>	
<html>
<head>


<title>See who are there to help you!</title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-grid.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-reboot.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-utilities.css">
<link rel="stylesheet" type="text/css" href="css/stylehc.css">

<script type="text/javascript" src="js/bootstrap.bundle.js"></script>
<script type="text/javascript" src="js/bootstrap.esm.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>
</head>
<body style="background-image:url('images/24.PNG'); background-repeat:no-repeat; background-size:cover;" >

<div class="cstm_header" style="background-color:white;">

<strong><label style="color:#000066; margin:10px; font-size:30px;">.PerPeTual SerVices</label></strong>

<div class="menu_container">

<u><a href ="feed2.php" class="menu"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
  <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
</svg></a></u>
</div>
</div>

<br />

<div class="container" style="padding:10px;">
  <div class="row">
  
    
    <div class="col col-md-6" style="border:1px solid lightgrey; margin:auto; margin-top:15px;padding:20px;">
	
	<form action="helper_report.php" method="POST">
	
	
<label>Pin number</label>
<input type="text" name="pin"  class="form-control" required placeholder="enter pin here">

<br />

<!--<center><a href="perticular.php" class="btn btn-primary" input type="submit" style="background-color:rgba(1,4,136,0.9);">Submit</a></center>-->


<center><input type="submit"  name="submit_btn" class="btn btn-primary" style="background-color:rgba(1,4,136,0.9);"><center>

</form>
<hr>
<div class="panel-footer">
<label>@PerPeTual SerVices</label>
</div>

</div>
<br />
</body>
</html>