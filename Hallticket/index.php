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
                                <li><span>Hall Ticket</span></li>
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
							  <h4 class="header-title">Hall Ticket Download</h4>
								 <form action="Hall_Ticket_pdf.php" method="POST" target="_blank">
								 
									
                                        <table class="table table-hover progress-table text-center">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													<?php include "../php/Assessment.php"; ?>
										  		</div>
												</td>
											<td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													<?php include "../php/Batch.php"; ?>
										  	
												</div>
												</td>
											</td>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">					
													<?php include "../php/Degree_Branch.php"; ?>
												</div>
											</td>
												<td>
													<button class="btn btn-primary" name="create_pdf" id="create_pdf">Download</button>
												</td>
											</tr>
											</thead>
											</table>
	
								</form>
								<div>
									<?php include "../php/HallTicket.php";?>
								</div>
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
    <?php include "../php/Scripts.php";?>
</body>
</html>