<?php
require_once('lib/functions1.php');
$db=new class_functions;
?>

<!DOCTYPE html>
<html lang="en">

<head>
<style>
.container
{
background-color:white;
right:0;
top:0;
}


</style>
    <meta charset="utf-8">
    <title>PerPeTual Services-Compose page</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/stylesheet.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar & Hero Start -->
        <div class="container-xxl position-relative p-0" id="home">
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0 ">
                
                 <h3 style="color:#000066;">.PerPeTual SerVices</h3>
                    
                <button class="navbar-toggler rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
				<div class="nav1">
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-auto py-0">
					<div class="menu" style="margin-top:10px;">
                        <label style="padding:20px;color:black;">City:</label>
                       <select class="input" name="city" >
                       <option value="select">select city</option>
                        <option value="solapur">solapur</option>
                           </select>&nbsp &nbsp &nbsp &nbsp
                         <label style="padding:10px;color:black;"> State:</label>
                          <select class="input" name="city" >
                          <option value="select">select state</option>
                              <option value="solapur">Maharashtra</option>
                                 </select>&nbsp &nbsp &nbsp &nbsp
                                   <label style="padding:10px;color:black;"> Country:</label>
                                    <select class="input" name="city" >
                                   <option value="select">select country</option>
                                   <option value="solapur">India</option>
                                  </select>
                                   </div>
                    </div>
					
					<a href="helper_report.php"> <img src="images/logo.png" style="height:60px; margin-left:50px; border-radius:40px;"></a>
					
					
					<button class="openbtn" onclick="openNav()"><img src="images/emergency.png " style="height:50px;"></button>
					         <div id="mySidepanel" class="sidepanel">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
  <h3> Emergency Contacts</h3>
  <label>Ambulance:108</label><br />
  <label>Ambulance:108</label><br />
  <label>Ambulance:108</label>
</div>
<script>
function openNav() {
  document.getElementById("mySidepanel").style.width = "250px";
}

function closeNav() {
  document.getElementById("mySidepanel").style.width = "0";
}
</script>


					
					
					
<div class="sidebar1">





  <a href="perpatualfinal.php"><i class="fa fa-fw fa-home" style="padding:10px;"></i> Home</a><br />
   <a href="perpatualfinal.php#about"><i class="fa fa-fw fa-wrench"></i> About-us</a><br />
   <a href="perpatualfinal.php#contact"><i class="fa fa-fw fa-user"></i> Contact-us</a><br />
    <a href="perpatualfinal.php#testimonials"><i class="fa fa-fw fa-envelope"></i> Feedback</a>
   </div>
  </nav>
			


            <div class="container-xxl bg-primary hero-header">
              <strong><center><h1 style="margin-left:10%;">Feed page<h1></center></strong>
            </div>
        </div>
        <!-- Navbar & Hero End -->

        <!-- Feature Start -->
        
            <div class="container " >
			<!-- title Start -->
		
      <!-- Navbar & Hero End -->  				
                <div class="main-column">
				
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
	<!--<strong><h1></h1 style="margin-left:50%;">Feed page</strong>-->
	<div class="card w-75" style="margin-left:200px; margin-top:30px;">
  <div class="card-body " style="background-color:white; border:2px solid grey; border-radius:7px; 
<?php if($res_needtype=="emergency"){ ?>background-color:#ff4d4d; <?php }?>">
  
    <h5 class="card-title">Needy's Details:-</h5>
   <p class="card-text">
	<label style="color:black;"><strong>Name:</strong></label> <h6 style="color:black;"><?php echo $res_first_name ;?>
	<?php echo  $res_last_name ;?></h6>
	<label style="color:black;"><strong>Needtype:</strong></label>
<div class="text" style="color:black;">	
	<?php echo  $res_needtype ;?>
	<br />
	<label style="color:black;"><strong>Contact Number:</strong></label>
	<?php echo $res_mobile_number ;?>&nbsp &nbsp
	<br />
	<label style="color:black;"><strong>Email id:</strong></label>
	<?php echo $res_email_id ;?> 
	<br />
	<label style="color:black;"><strong>Service Description:</strong></label>
	<?php echo $res_detailed_description ;?>
	<br />
	<label style="color:black;"><strong>Service within time:</strong></label>
	<?php echo $res_service_time ;?>
	<br />
	<label style="color:black;"><strong>Address:</strong></label>
	<?php echo $res_location ;?>
	<br />
	<label style="color:black;"><strong>City:</strong></label>
	<?php echo $res_city ;?>
	<br />
	<label style="color:black;"><strong>State:</strong></label>
	<?php echo $res_state ;?>
	<br />
	<label style="color:black;"><strong>Country:</strong></label>
	<?php echo $res_country ;?>
	<br />
	<label style="color:black;"><strong>Offered Amount:</strong></label>
	<?php echo $res_offered_amount ;?>
	</div>
	
	</p>
    <a href="helper_details.php?id=<?php echo $res_password; ?>" class="btn btn-primary" style="background-color:rgba(1,4,136,0.9);">I am interested!</a>
	<a href="helper_pin.php" class="btn btn-primary" style="background-color:rgba(1,4,136,0.9);">View Interests!</a>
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
				</div>
            </div>
      
        <!-- Feature End -->


        <!-- About Start -->
        <div class="container-xxl py-6" id="about">
            <div class="container">
			<div class="main-column" style="width:200px;">
				  
				</div>
             
            </div>
        </div>
        <!-- About End -->


        <!-- Overview Start -->
        <div class="container-xxl bg-light my-6 py-5" id="overview">
            <div class="container">
                
                    
                
            </div>
        </div>
        <!-- Overview End -->


        <!-- Advanced Feature Start -->
        <div class="container-xxl py-6" id="features">
            <div class="container">
                
            </div>
        </div>
        <!-- Advanced Feature End -->


        <!-- Facts Start -->
        <div class="container-xxl bg-primary my-6 py-6 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                
            </div>
        </div>
        <!-- Facts End -->


        <!-- Process Start -->
        <div class="container-xxl py-6">
            <div class="container">
                
            </div>
        </div>
        <!-- Process End -->


        <!-- Pricing Start -->
        <div class="container-xxl py-6" id="pricing">
            <div class="container">
                
            </div>
        </div>
        <!-- Pricing End -->


        <!-- Testimonial Start -->
        <div class="container-xxl py-6" id="testimonial">
            <div class="container">
               
            </div>
        </div>
        <!-- Testimonial End -->


        <!-- Contact Start -->
        <div class="container-xxl py-6" id="contact">
            <div class="container">
                
            </div>
        </div>
        <!-- Contact End -->
        


     
		
		
		/* */
		
		
		<!-- card end -->
		
<center><div class="footer">
                    <a href="basic_compose.php" class="btn btn-light rounded-pill py-2 px-4 ms-3 d-none d-lg-block" style="background-color:#1acc8d;"><h3>+</h3></a>
                </div>
				</div></center>
        


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top" style="background-color:rgba(1,4,136,0.9);"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>