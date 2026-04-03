<?php
require_once('lib/functions1.php');
$db=new class_functions;


?>

<html>
<head>
<title>helper particular report</title>
<style>

</style>
<link rel="stylesheet" type="text/css" href="css/externalcss.css" />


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
<body style="background-image:url('images/13.png'); background-repeat:no-repeat; background-size:cover;">

<div class="cstm_header" >
<strong><label style="color:#000066; margin:10px; font-size:30px;">.PerPeTual SerVices</label></strong>


<div class="menu_container">

<u><a href ="feed2.php" class="menu"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
  <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>

</svg></a></u>
</div>
</div>

<br />

<center><h1 style="color:rgba(1,4,136,0.9);">Helper List</h1></center>

<center><table style="border:1px solid black; background-image:url('img/12.jpeg');background-repeat:no-repeat; background-size:cover;" cellspacing="0" cellpadding="5">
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
<th style="border:1px solid black;">pin </th>
<th style="border:1px solid black;">Date </th>
<th style="border:1px solid black;">Time </th>


</thead>
<tbody >
<?php
$users_data=array();
$res_pin="";
/*echo $_GET['pin'];*/
/*$res_pin=$users_data[$counter]['pin'];*/


/*$users_data=$db->get_helpers_data_particular($res_password);*/

/*echo $res_pin; */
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
		$res_pin     			 =$users_data[$counter]['pin'];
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
	<td style="border:1px solid black;"><?php echo $res_pin ;?></td>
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