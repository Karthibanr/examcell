<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	session_start();
	if(!isset($_SESSION["name"]))
	{
		header("Location:../Login/login.html");
	}
?>
<!doctype html>
<html class="no-js" lang="en">
   <head>
      <?php include "../php/CSS.php";?>
   </head>
   <body>
   <div id="preloader">
        <div class="loader"></div>
    </div>
   
      <div class="page-container">
<?php include "../php/Menu.php";?> 
        <div class="main-content">
            <!-- header area start -->
           <?php include "../assets/master/Header.php";?>
            <!-- header area end -->
            <!-- page title area start -->
            <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                                <ul class="breadcrumbs pull-left">
                                <li><a href="../index.php?id=1"><h5>Home</h5></a></li>
                                <li><span><h5>Exam Attendance</h5></span></li>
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
			 <div class="col-12 mt-5">
                        <div class="card">
							<div class="table-responsive">
							<ul class="nav nav-tabs">
							  <li class="nav-item">
								<a class="nav-link" href="#" id="download" >Exam Attendance Download</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#" id="entry" >Exam Attendance Entry</a>
							  </li>
							 </ul>
								 </div>
								 
                            <div class="card-body" id="schedule_table">
                                
								
                            </div>
                    </div>
			
            <!-- page title area end -->
           
        <!-- main content area end -->
		
        <!-- footer area start-->
        <footer>
			<?php include "../assets/master/Footer.php";?>
		</footer>
        <!-- footer area end-->
    </div>
    <!-- page container area end -->
    <!-- offset area start -->
    
    <!-- offset area end -->
	</div>
    <!-- jquery latest version -->
    <script src="../assets/js/vendor/jquery-2.2.4.min.js"></script>
<script>  
 
 
  

 
 $("a").click(function(){
			var id=this.id;
			if (id=='download'){
			$.ajax({
				url:"Exam_att_down.php",
				type:"POST",
							
				success: function(response){
					$('#schedule_table').html(response);
					//location.reload();
					//console.log(html);
				}
			});
				}
				else if (id=='entry')
			{	
					$.ajax({
				url:"Exam_att_entry.php",
				type:"POST",
							
				success: function(response){
					$('#schedule_table').html(response);
					//location.reload();
					//console.log(html);
				}
			});
			}
							
		});


  

 
 
  $(function() {
    $('#download').click();
    
});
 

 
 
   
 </script> 
 
 
    <!-- bootstrap 4 js -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/owl.carousel.min.js"></script>
    <script src="../assets/js/metisMenu.min.js"></script>
    <script src="../assets/js/jquery.slimscroll.min.js"></script>
    <script src="../assets/js/jquery.slicknav.min.js"></script>

    <!-- others plugins -->
    <script src="../assets/js/plugins.js"></script>
    <script src="../assets/js/scripts.js"></script>
</body>

</html>