
<?php 
require_once('lib/functions1.php');
$db=new class_functions;


$res_edit_id="";
if(isset($_GET['edit_id'])) 
{
  echo $res_edit_id = $_GET['edit_id'];
  $_SESSION['edit_id']  =  $res_edit_id;
}

 $res_edit_id =  $_SESSION['edit_id'] ;

if(isset($_POST['submit_btn'])) 
{
	
	
      $var_first_name                =  $_POST['first_name'];
      $var_last_name                 =  $_POST['last_name'];
	  $var_needtype                  =  $_POST['needtype'];
      $var_contact_number            =  $_POST['contact_number'];
	  $var_email_id                  =  $_POST['email_id'];
      $var_detailed_description      =  $_POST['detailed_description'];	
	  $var_service_time              =  $_POST['service_time'];
	  $var_location                  =  $_POST['location'];
	  $var_city_location             =  $_POST['city'];
	  $var_state_location            =  $_POST['state'];
	  $var_country_location          =  $_POST['country'];
	  $var_offered_amount            =  $_POST['offered_amount'];
   
   
 $db->update_user_record($var_first_name,$var_last_name,$var_needtype,$var_contact_number,$var_email_id,$var_detailed_description,$var_service_time,$var_location,$var_city_location,$var_state_location,$var_country_location,$var_offered_amount, $res_edit_id);

}

$users_data = array();
$users_data = $db->get_user_data_from_id($res_edit_id);

if(!empty($users_data))
{
        $res_id                  =$users_data['id'];	
		$res_first_name          =$users_data['first_name'];
		$res_last_name           =$users_data['last_name'];
		$res_needtype            =$users_data['needtype'];
		$res_mobile_number       =$users_data['mobile_number'];
		$res_email_id            =$users_data['email_id'];
		$res_detailed_description=$users_data['detailed_description'];
		$res_service_time        =$users_data['service_time'];
		$res_location            =$users_data['location'];
		$res_city                =$users_data['city'];
		$res_state               =$users_data['state'];
		$res_country 			 =$users_data['country'];
		$res_offered_amount		 =$users_data['offered_amount'];
		$res_date				 =$users_data['date'];
		$res_time 				 =$users_data['time'];	
	
	
	

}

?>

<html>
<head>
<title>edit-basic registration</title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-grid.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-reboot.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-utilities.css">
<link rel="stylesheet" type="text/css" href="css/style.css">

<script type="text/javascript" src="js/bootstrap.bundle.js"></script>
<script type="text/javascript" src="js/bootstrap.esm.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>

</head>
<body style="background-image:images/15.png;">

<div class="cstm_header" >
<image src="images/logo.jpeg" class="cstm_logo" style="height:48px;" />
<label class="cstm_web_name" > PerPeTual SerVices</label>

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
     <h5 style="text-align:center;">Update Your Post Here</h5>
	 
<form style="background-image:url('images/12.JPEG'); background-repeat:no-repeat; background-size:cover;"action="edit-record.php" method="POST">

	 
	  <div class="input-group">
	  
  <span class="input-group-text">First and last name</span>
  <input type="text" name="first_name" aria-label="First name" class="form-control" required value="<?php echo $res_first_name ; ?>">
  <input type="text" name="last_name" aria-label="Last name" class="form-control" required value="<?php echo  $res_last_name ; ?>" >
</div>
<br />
<label> Type of need</label><br />
<input type="radio" name="needtype" value="basic" <?php if($res_needtype=="basic"){ ?> checked<?php }?>  />Basic
<input type="radio" name="needtype"  value="emergency" <?php if($res_needtype=="emergency"){ ?> checked<?php }?> />Emergency
<br />
<br />
<div>
<label>Mobile Number</label>
<input type="number" name="contact_number"  class="form-control" placeholder="enter mobile number" required value="<?php echo $res_mobile_number ; ?>" >
</div>
<br />
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Email address</label>
  <input type="email" name="email_id" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" required value="<?php echo 	$res_email_id   ;?>">
</div>

<label>Description here</label>
<div class="form-floating">
  <textarea class="form-control" name="detailed_description" required value="<?php echo $res_detailed_description ; ?>" placeholder="detailed description" id="floatingTextarea2" style="height: 100px"></textarea>
  <label for="floatingTextarea2">Detailed Description</label>
</div>
<br />
<label>Within time</label>
<input type="text" name="service_time"  class="form-control" required placeholder="enter the time limit" value="<?php echo $res_service_time ;?>">
<br />

<label>Location link</label>
<input type="text" name="location"  class="form-control" required placeholder="enter address here" value="<?php echo 	$res_location ;?>" >
<br />

<label>City</label>
<input type="text" name="city"  class="form-control" required placeholder="enter city here"  style="width:20%;" value="<?php echo $res_city  ;?>">
<br />
<label>State</label>
<input type="text" name="state"  class="form-control" required placeholder="enter state here" style="width:20%;" value="<?php echo $res_state  ;?>">
<br />
<label>Country</label>
<input type="text" name="country"  class="form-control" required placeholder="enter country here"  style="width:30%;" value="<?php echo 	$res_country  ;?>">
<br />

<label>Offered service amount</label>
<div class="input-group mb-3" >
  <span class="input-group-text">₹/$</span>
  <span class="input-group-text">0.00</span>
  <input type="text" name="offered_amount" class="form-control" required aria-label="Dollar amount (with dot and two decimal places)" value="<?php echo $res_offered_amount	;?>">
</div>


<center><input type="submit" name="submit_btn" class="btn btn-primary" value="update"></center>

</form>
<hr>
<div class="panel-footer">
<label>@PerPeTual SerVices</label>
</div>

</div>
</div>
</div>
</body>
</html>

