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
</head>

<body>
		<div class="page-container">
			<?php include "../php/Menu.php";?> 
        <div class="main-content">
			<?php include "../assets/master/Header.php";?>
            <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                                <ul class="breadcrumbs pull-left">
                                <li><a href="../index.php">Home</a></li>
                                <li><span><a href="index.php">Consolidated List</a></span></li>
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
                            <div class="card-body">
								<h4 class="header-title">Consolidated List</h4>
                                <div class="single-table">
								<form action="consolidated_pdf.php" method="POST">
                                    <div class="table-responsive">
									   <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-6 col-sm-6">
													   <?php include '../php/Assessment.php';?>
												</div>
                                                
												</td>
                                                <td>
												<div class="dropdown col-lg-12 col-md-6 col-sm-6">
													   <?php include '../php/Batch.php';?>
												</div>
                                                
												</td>
												<td>
											<button class="btn btn-primary" name="Export" id="Export">Download</button>
											</td>
											</tr>
											
											
											</table>
										
                                    </div>
									</div>
									<!-- <div id="consolidated_list" name="consolidated_list"> -->

																
							<!-- </div> -->
                            </div>
									
								</form>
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
        <?php include "../php/Scripts.php";?>
</body>
<script type="text/javascript" src="consolidated_list.js" ></script>

</html>
