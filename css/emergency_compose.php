<?php 

if(isset($_POST['submit_btn'])) 
{
	
	
    $var_first_name                =  $_POST['first_name'];
    $var_last_name                 =  $_POST['last_name'];
    $var_contact_number            =  $_POST['contact_number'];
    $var_detailed_description      =  $_POST['detailed_description'];	
	$var_service_time              =  $_POST['service_time'];
	$var_location                  =   $_POST['location'];
	$var_city_location             =  $_POST['location'];
	$var_state_location            =  $_POST['location'];
	$var_country_location          =  $_POST['location'];
	$var_offered_amount            =  $_POST['offered_amount'];

}









?>
<html>
<head>
<title> emergency registration</title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-grid.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-reboot.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-utilities.css">
<link rel="stylesheet" type="text/css" href="css/style.css">

<script type="text/javascript" src="js/bootstrap.bundle.jx"></script>
<script type="text/javascript" src="js/bootstrap.esm.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>

</head>
<body>

<div class="cstm_header" >
<image src="images/logo.jpeg" class="cstm_logo" style="height:48px;" />
<label class="cstm_web_name" > Perpetual Services</label>

<div class="menu_container">

<u><a href ="home.html" class="menu"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
  <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>

</svg></a></u>
</div>
</div>

<br />

<div class="container">
  <div class="row">
    
    <div class="col col-md-6" style="border:1px solid lightgrey; margin:auto; margin-top:15px;">
     <h5 style="text-align:center;">Compose Your Post Here</h5>
	 
	 	<form action="emergency_compose.php" method="POST">

	  <div class="input-group">
  <span class="input-group-text">First and last name</span>
  <input type="text" name="first_name" aria-label="First name" class="form-control" required >
  <input type="text" name="last_name" aria-label="Last name" class="form-control" required >
</div>
<br />
<div>
<label>Contact Number</label>
<input type="number" name="contact_number" required placeholder="enter mobile number" class="form-control" >
</div>
<br />

<label>Description here</label>
<div class="form-floating">
  <textarea class="form-control" name="detailed_description" required class="form-control" placeholder="detailed description" id="floatingTextarea2" style="height: 100px"></textarea>
  <label for="floatingTextarea2">Detailed Description</label>
</div>
<br />
<label>Service within time</label>
<input type="text" name="service_time" required class="form-control" placeholder="enter the time limit">
<br />
<br />
<label>Location(location link)</label>
<input type="text" name="location" required class="form-control" placeholder="enter address here">
<br />
<br />
<label>City</label>
<input type="text" name="location" required class="form-control" placeholder="enter city here"  style="width:20%;">

<label>State</label>
<input type="text" name="location" required class="form-control" placeholder="enter state here" style="width:20%;">

<label>Country</label>
<input type="text" name="location" required class="form-control" placeholder="enter country here"  style="width:30%;">
<br />

<br />
<label>Offered service amount</label>
<div class="input-group mb-3" >
  <span class="input-group-text">$</span>
  <span class="input-group-text">0.00</span>
  <input type="text" name="offered_amount" required class="form-control" aria-label="Dollar amount (with dot and two decimal places)" >
</div>
<br />
<div class="d-grid gap-2">

  <center><input type="submit" name="submit_btn" class="btn btn-primary" value="submit"></center>
  
  </form>
</div>
    </div>
   
  </div>
</div>





</body>
</html>

