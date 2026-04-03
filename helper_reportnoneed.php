<?php
require_once('lib/functions1.php');
$db=new class_functions;


?>

<html>
<head>
<title>helper report</title>
<style>

</style>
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
<center><h1 style="color:rgba(1,4,136,0.9);">Helper List</h1></center>

<center><table style="border:1px solid black;" cellspacing="0" cellpadding="5">
<thead style="border:1px solid black;"  >
<th style="border:1px solid black;"  >Sr no </th>
<th style="border:1px solid black;" >First name </th>
<th style="border:1px solid black;" >Last name </th>
<th style="border:1px solid black;" >Mobile no </th>
<th style="border:1px solid black;" >Email address </th>
<th style="border:1px solid black;" >Qualification</th>
<th style="border:1px solid black;" >City </th>
<th style="border:1px solid black;" >State </th>
<th style="border:1px solid black;" >Country </th>
<th style="border:1px solid black;">Date </th>
<th style="border:1px solid black;">Time </th>


</thead>
<tbody >
<?php
$users_data=array();
$users_data=$db->get_helpers_data();

if(!empty($users_data))
{
	$counter=0;
	foreach($users_data as $record)
	{
		$res_id                  =$users_data[$counter]['id'];	
		$res_first_name          =$users_data[$counter]['first_name'];
		$res_last_name           =$users_data[$counter]['last_name'];
		$res_mobile_number       =$users_data[$counter]['mobile_number'];
		$res_email_id            =$users_data[$counter]['email_id'];
		$res_qualification       =$users_data[$counter]['qualification'];
		$res_city                =$users_data[$counter]['city'];
		$res_state               =$users_data[$counter]['state'];
		$res_country 			 =$users_data[$counter]['country'];
		$res_date				 =$users_data[$counter]['date'];
		$res_time 				 =$users_data[$counter]['time'];
	?>
	<tr style="border:1px solid black;" >
	<td style="border:1px solid black;" ><?php echo $counter+1 ;?></td>
	<td style="border:1px solid black;"><?php echo $res_first_name ;?></td>
	<td style="border:1px solid black;"><?php echo $res_last_name ;?></td>
	<td style="border:1px solid black;"><?php echo $res_mobile_number ;?></td>
	<td style="border:1px solid black;"><?php echo $res_email_id ;?></td>
	<td style="border:1px solid black;"><?php echo $res_qualification ;?></td>
	<td style="border:1px solid black;"><?php echo $res_city ;?></td>
	<td style="border:1px solid black;"><?php echo $res_state ;?></td>
	<td style="border:1px solid black;"><?php echo $res_country ;?></td>
	<td style="border:1px solid black;"><?php echo $res_date ;?></td>
	<td style="border:1px solid black;"><?php echo $res_time ;?></td>
	
	</tr>
	
	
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
</table></center>
</body>
</html>