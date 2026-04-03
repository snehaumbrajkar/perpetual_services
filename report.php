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
<title>Users Report</title>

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
<body >
<center><h1>Users Report</h1></center>
	<a href="report.php?excel_export">Excel Export</a>

<table border="1" cellspacing="0" cellpadding="5">
<thead style="border:1px solid black;">
<th  style="border:1px solid black;">Sr no </th>
<th style="border:1px solid black;">First name </th>
<th style="border:1px solid black;">Last name </th>
<th style="border:1px solid black;">Needtype</th>
<th style="border:1px solid black;">Mobile no </th>
<th style="border:1px solid black;">Password </th>
<th style="border:1px solid black;">Email address </th>
<th style="border:1px solid black;">Description </th>
<th style="border:1px solid black;">Within time </th>
<th style="border:1px solid black;">Location </th>
<th style="border:1px solid black;">City </th>
<th style="border:1px solid black;">State </th>
<th style="border:1px solid black;">Country </th>
<th style="border:1px solid black;">Offered Amount </th>
<th style="border:1px solid black;">Date </th>
<th style="border:1px solid black;">Time </th>
<th style="border:1px solid black;">Edit</th>
<th style="border:1px solid black;">Delete</th>

</thead>
<tbody style="border:1px solid black;" >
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
		$res_password            =$users_data[$counter]['password'];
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
	<tr style="border:1px solid black;" >
	<td style="border:1px solid black;"><?php echo $counter+1 ;?></td>
	<td style="border:1px solid black;"><?php echo $res_first_name ;?></td>
	<td style="border:1px solid black;"><?php echo $res_last_name ;?></td>
	<td style="border:1px solid black;"><?php echo $res_needtype ;?></td>
	<td style="border:1px solid black;"><?php echo $res_mobile_number ;?></td>
	<td style="border:1px solid black;"><?php echo $res_password ;?></td>
	<td style="border:1px solid black;"><?php echo $res_email_id ;?></td>
	<td style="border:1px solid black;"><?php echo $res_detailed_description ;?></td>
	<td style="border:1px solid black;"><?php echo $res_service_time ;?></td>
	<td style="border:1px solid black;"><?php echo $res_location ;?></td>
	<td style="border:1px solid black;"><?php echo $res_city ;?></td>
	<td style="border:1px solid black;"><?php echo $res_state ;?></td>
	<td style="border:1px solid black;"><?php echo $res_country ;?></td>
	<td style="border:1px solid black;"><?php echo $res_offered_amount ;?></td>
	<td style="border:1px solid black;"><?php echo $res_date ;?></td>
	<td style="border:1px solid black;"><?php echo $res_time ;?></td>
	<td style="border:1px solid black;">
	<a href="edit-record.php?edit_id=<?php echo $res_id; ?>">Edit</a>
	</td>
	<td style="border:1px solid black;">
	<a href="report.php?delete_id=<?php echo $res_id; ?>">Delete</a>
	</td>
	
	
	
	</tr>
	
	
	<?php
	$counter++;
	}
}
    else
  {
	echo "no data found";
  }
  
  if(isset($_GET['excel_export']))
	{
		$filename = "user_report".date('Ymd') . ".xls";			
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=\"$filename\"");	
		$show_coloumn = false;
		if(!empty($users_data)) {
		  foreach($users_data as $record) {
			if(!$show_coloumn) {
			  // display field/column names in first row
			  echo implode("\t", array_keys($record)) . "\n";
			  $show_coloumn = true;
			}
			echo implode("\t", array_values($record)) . "\n";
		  }
		}
		exit;  
	}
?>
</tbody>
</table>
</body>
</html>