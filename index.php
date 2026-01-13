<?php 
   session_start();
   if(!isset($_SESSION["name"]))
   {
   	header("Location:Login/login.html");
   }
   ?>	

<html class="no-js" lang="en">
	<head>
    <?php include "php/CSS.php";?>
</head>
   <body>
   <div class="page-container">
<?php include "php/Menu.php";?> 
      <!-- main content area start -->
      <div class="main-content">
	  
         <?php include "assets/master/Header.php";?>
         <!-- page title area start -->
         <div class="page-title-area">
            <div class="row align-items-center">
                 <div class="col-sm-12 pull-left">
                  <ul class="breadcrumbs pull-right">
                     <p style="text-align:right"><h5><?php echo "<b>Logged in as </b>". $_SESSION["role"]; ?></h5></p>
                  </ul>
               </div>
            </div>
         </div>
         <!-- page title area end -->
         <div class="main-content-inner">
            <div class="row">
               <!-- Progress Table start -->
               <div class="col-12 mt-5">
                  <div class="card">
                     <div class="card-body">
                        <p>
                        <h3> Welcome to </H3>
                         <BR> 
                        
                        <h2>
                        Center for Examination</H2></p>	<BR>
                        
                        <H1>
                        SRI SHAKTHI INSTITUTE OF ENGINEERING AND TECHNOLOGY, COIMBATORE.</H1></p>
                     </div>
                  </div>
               </div>
               <!-- Progress Table end -->
            </div>
	 </div>
      </div>
      <!-- main content area end -->
      <!-- footer area start-->
      <footer>
         <?php include "assets/master/Footer.php";?>
      </footer>
      <!-- footer area end-->
      
      <!-- page container area end -->
	  </div>
      <!-- bootstrap 4 js -->
		 <?php include "php/Scripts.php";?> 
   </body>
</html>
