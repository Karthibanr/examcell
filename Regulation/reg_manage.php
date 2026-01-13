<?php 
   include "../assets/db/config.php";
   session_start();
   if(!isset($_SESSION["name"]))
   {
   	header("Location:../Login/login.html");
   }
   if ($conn->connect_error){
   		die("Connection failed: " . $conn->connect_error);
   }
   ?>
<!doctype html>
<html class="no-js" lang="en">
 <head>
      <?php include "../php/CSS.php";?>
	 <script src="https://code.jquery.com/jquery-1.10.2.js"></script>  
     <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>  
	 <link rel="stylesheet"     href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/themes/smoothness/jquery-ui.css">
	 
	 <script>
		$(function() {  
            $( "#tabs-1" ).tabs();  
         }); 
		 
	</script>
   </head>
   <body>
   <div id="preloader">
        <div class="loader"></div>
    </div>
   
      <div class="page-container">
		<?php include "../php/Menu.php";?> 
         <div class="main-content">
            <?php include "../assets/master/Header.php";?>
            <div class="page-title-area">
                <div class="row align-items-center">

					<div class="col-sm-6">
						<ul class="breadcrumbs pull-left">
                                <li><a href="../index.php">Home</a></li>
                                <li><span><a href="index.php">Regulation</a></span></li>
								<li><span>Manage Regulation</span></li>
                            </ul>
                    </div>
					<div class="col-sm-6">
				      <ul class="breadcrumbs pull-right">
                     <p style="text-align:right"><h5><?php echo "<b>Logged in as </b>". $_SESSION["role"]; ?></h5></p>
                  </ul>
				  </div>
                </div>
            </div>
            <div class="main-content-inner">
                <div class="row">
                    <div class="col-12 mt-5">
					
							<div class="table-responsive" id="tabs-1">
							<div class="card"> 
							<ul class="nav nav-tabs">
								
								<li class="nav-item">
								<a class="nav-link" href="#reg_mark" >Regulation Details</a>
							  </li>
							   <li class="nav-item">
								<a class="nav-link" href="#embedded_details" >Embedded Subjects</a>
							  </li>
							  
							  <li class="nav-item">
								<a class="nav-link" href="#Grade" >Grade Details</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#Attendance" >Attendance Details</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#degreeClass" >Degree Classification</a>
							  </li>
							 
							 </ul>
							</div> 
							
							        <div  id="embedded_details">
                                <?php include "reg_manageEmb.php";?>
                          </div>
                            <div  id="Grade">
                                <?php include "reg_manageGrade.php";?>
                            </div> 
							<div  id="reg_mark">
                                <?php include "reg_manageMark.php";?>
                            </div> 
							<div id="Attendance">
								<?php include "reg_manageAtten.php";?>
							</div>
							<div id="degreeClass">
								<?php include "reg_manageDegClass.php";?>
							</div>
							
							 </div>
                    </div>
                        
                    </div>
              
                </div>
            </div>
        </div>
        <footer>
           <?php include "../assets/master/Footer.php";?>
        </footer>
        
    </div>
    <?php include "../php/Scripts.php";?>
</body>
<script type="text/javascript" src="Regulation_Manage.js" ></script>
</html>
