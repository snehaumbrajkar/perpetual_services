<?php

//include the funtion file
 require_once('lib/functions1.php');

$db=new class_functions();

$res_id="";
if(isset($_GET['id'])) 
{
  echo $res_id = $_GET['id'];
  $_SESSION['id']  =  $res_id;
}

 $res_id =  $_SESSION['id'] ;


  if(isset($_POST['submit_btn']))
  {
	 $var_first_name     = $_POST['first_name'];
    $var_last_name       = $_POST['last_name'];
    $var_contact_number  = $_POST['contact_number'];
    $var_email_id        = $_POST['email_id'];
    $var_qualification   =$_POST['qualification'];
    $var_city            =$_POST['city'];	
	$var_state           =$_POST['state'];
	$var_country         =$_POST['country'];
	
	
	$db->helper_details($var_first_name,$var_last_name,$var_contact_number,$var_email_id,$var_qualification,$var_city,$var_state,$var_country,$res_id );
	
  }
?>

<html>
<head>
<title> Helper registration</title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-grid.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-reboot.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-utilities.css">
<link rel="stylesheet" type="text/css" href="css/stylehc.css">

<script type="text/javascript" src="js/bootstrap.bundle.jx"></script>
<script type="text/javascript" src="js/bootstrap.esm.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>

</head>
<body style="background-image:url('img/24.png'); background-repeat:no-repeat; background-size:cover;">

<div class="cstm_header" >

                 <strong><label style="color:#000066; margin:10px; font-size:30px;">.PerPeTual SerVices</label></strong>

<div class="menu_container">

<u><a href ="feed2.php" class="menu"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
  <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>

</svg></a></u>
</div>
</div>

<br />

<div class="container1">
  <div class="row">
    
    <div class="col col-md-6" style="border:1px solid lightgrey; margin:auto; margin-top:15px;">
     <h5 style="text-align:center; padding:10px;">Enter your details here</h5>
	<form  action="helper_details.php" method="POST">
	
	  <div class="input-group">
	  
  <span class="input-group-text">First and last name</span>
  <input type="text" aria-label="First name" required class="form-control" name="first_name"  >
  <input type="text" aria-label="Last name" required class="form-control" name="last_name"  >
</div>
<br />
<div>
<label>Contact Number</label>
<input type="number" name="contact_number" required class="form-control" placeholder="enter mobile number"  >
</div>
<br /> 
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Email address</label>
  <input type="email" class="form-control" required id="exampleFormControlInput1" placeholder="name@example.com" name="email_id" >
  <br />
 
  <div>
<label>Qualification</label>
<input type="text" name="qualification" required class="form-control" placeholder="enter qualification"  >

<br />
	  <div class="input-group">
	  
  <span class="input-group-text">City-State-Country</span>
  <input type="text" aria-label="city" required class="form-control" name="city"  >
  <input type="text" aria-label="state" required class="form-control" name="state"  >
  <input type="text" aria-label="country" required class="form-control" name="country"  >
</div>


<br />

<center><input type="submit" name="submit_btn" class="btn btn-primary" value="submit"></center>
  <br/>
  
  </form>
</div>
</div>
</body>
</html>