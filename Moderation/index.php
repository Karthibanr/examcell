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
			
			
        <!-- main content area start -->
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
                                <li><span>Moderation</span></li>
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
            <!-- page title area end -->
            <div class="main-content-inner">
                <div class="row">
                   
				  
                    <!-- Progress Table start -->
				
                    <div class="col-12 mt-5">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Moderation List</h4>
								 
                                <div class="single-table">
								<form action="insert_mod.php" method="POST">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
												<?php include '../php/Assessment.php'; ?>
										  	
												</div>
												</td>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php include '../php/Batch.php'; ?>
										  	
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php include '../php/Degree_Branch.php'; ?>
					
                
										  	
												</div>
												</td>
												
												<td>
													<input class="form-control" name="max_mark" id="max_mark" placeholder="Enter the Max mark">
													
												</td>
												
			
													
													
																								
											</tr>
											</table>
											
											<div class="dropdown col-lg-12 col-md-4 col-sm-6" id="studlist">
                                           
										   
										    
											
                                            
										</div>
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="save" id="save" class="btn btn-primary" >Save</button>
                                            </div>
											
                                    
									</form>
                                </div>
								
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
 $(document).ready(function(){  
      $('#max_mark').change(function(){ 
	  var Mod_mark = $('#max_mark').val(); 
	  var ass = $('#ass').val();
	  var batch = $('#batch').val();
	  var branch = $('#branch').val();
            
				   
           $.ajax({  
                url:"load_Student.php", 
                method:"GET",  
                data:{ass:ass,branch:branch,batch:batch,Mod_mark:Mod_mark},  
                success:function(response){ 
										
                     $('#studlist').html(response);  
					 
                }  
				
           });  
      });  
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
