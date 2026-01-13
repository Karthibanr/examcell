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
            $( "#tabswitch" ).tabs();  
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
                        <div class="breadcrumbs-area clearfix">
                                <ul class="breadcrumbs pull-left">
                                <li><a href="../index.php?id=1"><h5>Home</h5></a></li>
                                <li><span><h5>Assessment Report</h5></span></li>
                            </ul>
                        </div>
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
                        <div class="card">
							<div class="table-responsive" id="tabswitch">
							<ul class="nav nav-tabs">
							<li class="nav-item">
								<a class="nav-link" href="#studetails" id="studet" >Student Details</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#consolidate" id="cons" >Consolidated IAT Reports</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#IA" id="Ins" >Internal Marks Report</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#Att" id="Ats" >Attendance Percentage</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#condonation" id="cond" > Condonation List </a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#attlack" id="lacks" >Lack of Attendance </a>
							  </li>
							 </ul>
							 
							 <div  id="studetails">
                                <?php include "student_profile_report.php";?>
                            </div>
							 
							  <div  id="consolidate">
                                <?php include "consolidated_iat_report.php";?>
                            </div>
							 <div  id="IA">
                                <?php include "internal_mark_report.php";?>
                            </div>
							 
							
							
							<div  id="Att">
                                <?php include "atten_percentage_report.php";?>
                            </div>
							<div  id="attlack">
                                <?php include "att_lack_report.php";?>
                            </div>
							
							 <div  id="condonation">
                                <?php include "condonation_report.php";?>
                            </div>
							
							 
							 
							 
							 
							 
							</div>
								 
                            <div class="card-body" id="load">
                                
								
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
</div>
 </script> 
  <?php include "../php/Scripts.php";?>    
  
  
</body>

</html>
