
<?php
require_once('lib/functions1.php');
$db=new class_functions;
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Bootslander Bootstrap Template - Index</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/stylesheet.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Bootslander
  * Updated: May 30 2023 with Bootstrap v5.3.0
  * Template URL: https://bootstrapmade.com/bootslander-free-bootstrap-landing-page-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center header-transparent">
    <div class="container d-flex align-items-center justify-content-between">

      <div class="logo">
        <h1><a href="index.html"><span>.PerPeTual SerVices</span></a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
      </div>

      <nav id="navbar" class="navbar">
        <div class="menu" style="margin-top:10px;">
                        <label style="padding:15px;color:black;">City:</label>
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
					
					
					
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero">

    

    <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28 " preserveAspectRatio="none">
      <defs>
        <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z">
      </defs>
      <g class="wave1">
        <use xlink:href="#wave-path" x="50" y="3" fill="rgba(255,255,255, .1)">
      </g>
      <g class="wave2">
        <use xlink:href="#wave-path" x="50" y="0" fill="rgba(255,255,255, .2)">
      </g>
      <!--<g class="wave3">
        <use xlink:href="#wave-path" x="50" y="9" fill="#fff">
      </g>!-->
    </svg>


  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container-fluid">

        <div class="sidebar1">
                        <a href="#home"><i class="fa fa-fw fa-home" style="padding:10px;"></i> Home</a><br />
                        <a href="#services"><i class="fa fa-fw fa-wrench"></i> About-us</a><br />
                         <a href="#clients"><i class="fa fa-fw fa-user"></i> Contact-us</a><br />
                          <a href="#contact"><i class="fa fa-fw fa-envelope"></i> Feedback</a>
                             </div>

        

      </div>
    </section><!-- End About Section -->

    <!-- ======= Features Section ======= -->
    <section id="features" class="features">
      <div class="container">

                  
          

        </div>

      </div>
    </section><!-- End Counts Section -->

    <!-- ======= Details Section ======= -->
    <section id="details" class="details">
      <div class="container">

    <!--=======Card section=======-->    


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























        

        

        

      </div>
    </section><!-- End Details Section -->

    <!-- ======= Gallery Section ======= -->
    <section id="gallery" class="gallery">
      <div class="container">

        

          
          

        </div>

      </div>
    </section><!-- End Gallery Section -->

    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials">
      <div class="container">

       


           
      </div>
    </section><!-- End Testimonials Section -->

    <!-- ======= Team Section ======= -->
    <section id="team" class="team">
      <div class="container">

       
<div class="card w-75" style="margin-left:20%; margin-top:10%;">
  <div class="card-body">
    <h5 class="card-title">Card title</h5>
    <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
    <a href="#" class="btn btn-primary">I am intrested</a>
  </div>
</div>
          

      </div>
    </section><!-- End Team Section -->

    <!-- ======= Pricing Section ======= -->
    <section id="pricing" class="pricing">
      <div class="container">

        

      </div>
    </section><!-- End Pricing Section -->

    <!-- ======= F.A.Q Section ======= -->
    <section id="faq" class="faq section-bg">
      <div class="container">

        

      </div>
    </section><!-- End F.A.Q Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">

        

         

       

      </div>
    </section><!-- End Contact Section -->

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  

    <center><div class="footer" style="left:10;">
                    <a href="#" class="btn btn-light rounded-pill py-2 px-4 ms-3 d-none d-lg-block" style="background-color:#1acc8d;"><h3>+</h3></a>
                </div>
				</div></center>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>