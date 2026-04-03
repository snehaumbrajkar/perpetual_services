<?php

date_default_timezone_set('asia/kolkata');
  class class_functions
  {
	  private $con;
	  
	  function __construct()
	  {   //database connectivity
		  $this->con=new mysqli("localhost","root","","perpetual_services");
	  }
	  
	  function helper_details($first_name,$last_name,$contact_number,$email_id)
	  {
		  $current_date=date("Y-m-d");
		  $current_time=date("H:i:s A");
	  if($stmt=$this->con->prepare("INSERT INTO `helper_details`( `first_name`, `last_name`, `mobile_number`, `email_id`, `date`, `time`) VALUES (?,?,?,?,?,?)"))
	  {
			 $stmt->bind_param("ssssss",$first_name,$last_name,$contact_number,$email_id,$current_date,$current_time);
		
		if($stmt->execute())
		{
		return true;
		}
		else
		{
		return false;
		}
		}
	  }
	  
	  function basic_compose($first_name,$last_name,$contact_number,$email_id,$detailed_description,$service_time,$location,$location,$location,$location,$offered_amount)
	  {
		  $current_date=date("Y-m-d");
		  $current_time=date("H:i:s A");
	  if($stmt=$this->con->prepare("INSERT INTO `basic_compose`(`first_name`, `last_name`, `mobile_number`, `email_id`, `detailed_description`, `service_time`, `location`, `city`, `state`, `country`, `offered_amount`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)"))
	  {
		  $stmt->bind_param("sssssssssssss",$first_name,$last_name,$contact_number,$email_id,$detailed_description,$service_time,$location,$location,$location,$location,$offered_amount,$current_date,$current_time);
		  if($stmt->execute())
		  {
			  return true;
		  }
		  else{
			  return false;
		  }
	  }
	  
	  }
	 
      function emergency_compose($first_name,$last_name,$contact_number,$detailed_description,$service_time,$location,$location,$location,$location,$offered_amount)
	  {
		$current_date=date("Y-m-d"); 
        $curent_time=date("H:i:s A");

		if($stmt=$this->con->prepare("INSERT INTO `emergency_compose`( `first_name`, `last_name`, `mobile_number`, `description`, `service_time`, `location`, `offered amount`, `city`, `state`, `country`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)"))
		{
			$stmt->bind_param("ssssssssssss",$first_name,$last_name,$contact_number,$detailed_description,$service_time,$location,$location,$location,$location,$offered_amount,$current_date,$current_time);
			
			if($stmt->execute())
			{
				return true;
			}
			else
			{
				return false;
			}
		} 
	  }
	  
	  function get_users_data()
	  {
		  if($stmt=$this->con->prepare("SELECT  `first_name`, `last_name`, `mobile_number`, `email_id`, `detailed_description`, `service_time`, `location`, `city`, `state`, `country`, `offered_amount`, `date`, `time` FROM `basic_compose` "))
		  {
			  $stmt->bind_result($res_first_name,$res_last_name,$res_mobile_number,$res_email_id,$res_detailed_description,$res_service_time,$res_location,$res_city,$res_state,$res_country,$res_offered_amount,$res_date,$res_time);
			  if($stmt->execute())
			  {
				  $data=array();
				  $counter=0;
				  while($stmt->fetch())
				  {
					 
					  $data[$counter]['first_name']=$res_first_name;
					  $data[$counter]['last_name']=$res_last_name;
					  $data[$counter]['mobile_number']=$res_mobile_number;
					  $data[$counter]['email_id']=$res_email_id;
					  $data[$counter]['detailed_description']=$res_detailed_description;
					  $data[$counter]['service_time']=$res_service_time;
					  $data[$counter]['location']=$res_location;
					  $data[$counter]['city']=$res_city;
					  $data[$counter]['state']=$res_state;
					  $data[$counter]['country']=$res_country;
					  $data[$counter]['offered_amount']=$res_offered_amount;
					  $data[$counter]['date']=$res_date;
					  $data[$counter]['time']=$res_time;
					  
					  $counter++;
				  }
				  if(!empty($data))
				  {
					  return $data;
				  }
				  return false;
		  }
	  }
	  
  }
  }
  ?>