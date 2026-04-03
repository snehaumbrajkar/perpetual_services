<?php
require_once('lib/functions1.php');
$db=new class_functions;

if(isset($_GET['delete_id']))
{
    $del_id= $_GET['delete_id'];
	
	$db->delete_user_record($del_id);
}
?>

<html>
<head>
<title>Card</title>

<link rel="stylesheet" type="text/css" href="css/externalcss.css" />


<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-grid.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-reboot.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-utilities.css">

<script type="text/javascript" src="js/bootstrap.bundle.jx"></script>
<script type="text/javascript" src="js/bootstrap.esm.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>
</head>
<body>


<!--<table border="1" cellspacing="0" cellpadding="5">
<thead >
<th >Sr no </th>
<th>First name </th>
<th>Last name </th>
<th>Needtype</th>
<th>Mobile no </th>
<th>Email address </th>
<th>Description </th>
<th>Within time </th>
<th>Location </th>
<th>City </th>
<th>State </th>
<th>Country </th>
<th>Offered Amount </th>
<th>Date </th>
<th>Time </th>
<th>Edit</th>
<th>Delete</th>

</thead>
<tbody >!-->








<?php
$users_data=array();
$users_data=$db->get_users_data();

if(!empty($users_data))
{
	$counter=0;
	foreach($users_data as $record)
	{
		$res_id                  =$users_data[$counter]['id'];	
		$res_first_name          =$users_data[$counter]['first_name'];
		$res_last_name           =$users_data[$counter]['last_name'];
		$res_needtype            =$users_data[$counter]['needtype'];
		$res_mobile_number       =$users_data[$counter]['mobile_number'];
		$res_email_id            =$users_data[$counter]['email_id'];
		$res_detailed_description=$users_data[$counter]['detailed_description'];
		$res_service_time        =$users_data[$counter]['service_time'];
		$res_location            =$users_data[$counter]['location'];
		$res_city                =$users_data[$counter]['city'];
		$res_state               =$users_data[$counter]['state'];
		$res_country 			 =$users_data[$counter]['country'];
		$res_offered_amount		 =$users_data[$counter]['offered_amount'];
		$res_date				 =$users_data[$counter]['date'];
		$res_time 				 =$users_data[$counter]['time'];
	?>
	
	<div class="card w-75">
  <div class="card-body">
    <h5 class="card-title">Card title</h5>
   <p class="card-text">
	<label><strong>Name:</strong></label> <?php echo $res_first_name ;?>
	<?php echo  $res_last_name ;?>
	<br />
	<label><strong>Needtype:</strong></label> <?php echo  $res_needtype ;?>
	<br />
	<?php echo $res_mobile_number ;?>&nbsp &nbsp
	<?php echo $res_email_id ;?> 
	<br />
	<?php echo $res_detailed_description ;?>
	<?php echo $res_service_time ;?>
	<?php echo $res_location ;?>
	<?php echo $res_city ;?>
	<?php echo $res_state ;?>
	<?php echo $res_country ;?>
	<?php echo $res_offered_amount ;?>
	
	
	</p>
    <a href="helper_details.php" class="btn btn-primary">I am interested!</a>
  </div>
</div>


	    
	

	
	
	<?php
	$counter++;
	}
}
    else
  {
	echo "no data found";
  }
?>
</tbody>
</table>
</body>
</html>