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
                                <li><span><h5>Result Processing</h5></span></li>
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
								<a class="nav-link" href="#examRegister" id="ereg" >Exam registration Details</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#externalatt" id="eatt" >External Attendance-Theory</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#dummy" id="dum" >Dummy Generated Details</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#labMarks" id="lab" >Lab Marks Entered Details</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#finalGenerated" id="finalGen" > Final Generated </a>
							  </li>
							  
							 </ul>
							 
							 <div  id="examRegister">
                                <?php include "examRegistrationDetails.php";?>
                            </div>
							 
							  <div  id="externalatt">
                                <?php include "externalAttendanceDetails.php";?>
                            </div>
							 <div  id="dummy">
                                <?php include "dummyDetails.php";?>
                            </div>
							 
							<div  id="labMarks">
                                <?php include "labMarksDetails.php";?>
                            </div>
							<div  id="finalGenerated">
                                <?php include "finalGeneratedDetails.php";?>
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
