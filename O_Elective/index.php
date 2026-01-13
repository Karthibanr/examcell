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
	<head><?php include "../php/CSS.php";?></head>
	<body>
		<!-- page container area start -->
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
						<div class="col-sm-10">
							<ul class="breadcrumbs pull-left">
										<li>
											<a href="../index.php?id=1"><h5>Home</h5></a>
										</li>
										<li>
											<span>
												<a href="#" style="color:#0000FF;"><h5>Open Elective Selection</h5></a>
											</span>
										</li>
						</div>
                    </div>
						<div class="col-sm-6">
							<ul class="breadcrumbs pull-right">
								<p style="text-align:right">
									<h5>
										<?php echo "<b>Logged in as </b>". $_SESSION["role"]; ?>
									</h5>
								</p>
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
                                <h4 class="header-title">Open Electives</h4>
								 
                                <div class="single-table">
								<form action="insert_elective.php" method="POST">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
				<?php include "../php/Batch.php";?>
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
<?php include "../php/Degree_Branch.php"; ?>
										  	
												</div>
												</td>
												<td><div class="dropdown col-lg-12 col-md-4 col-sm-6">
												
												<select class="form-control" name="sem" id="sem" required >
					                      <option>Select Semester</option>
														</div>
												</td>
												
													
													
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
												<select class="form-control" name="numpe" id="numpe" required >
					                      <option>Select Number of open electives for this semester</option>
										  <option>1</option>
										  <option>2</option>
										  <option>3</option>
										  <option>4</option>
										  <option>5</option>
													</div>	
												</td>
												
											</tr>
											</table>
											<table class="table table-hover progress-table text-center" id="stulist" name="stulist">
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">

												</thead>
                                           <tbody align= "center" name="loadlist" id="loadlist">
										    
											
                                            </tbody>
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                        </table>
										
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="save" id="update" class="btn btn-primary" >Update</button>
                                            </div>
											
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
	</div>
    <!-- jquery latest version -->
    <script src="../assets/js/vendor/jquery-2.2.4.min.js"></script>
<script>  
 $(document).ready(function(){  
      $('#batch').change(function(){ 
	  var batch_id = $('#batch').val();		   
           $.ajax({  
                url:"load_sem.php",  
                method:"POST",  
                data:{Reg_id:batch_id},  
                success:function(response){ 
										
                     $('#sem').html(response);  
					 
                }  
				
           });  
      });  
	  
      $('#numpe').change(function(){ 
	        var batch = $('#batch').val(); 
            var branch = $('#branch').val();
			var numpe = $('#numpe').val();				   
			var sem = $('#sem').val();
            $.ajax({  
                url:"load_Student.php",  
                method:"POST",  
                data:{batch:batch,branch:branch,numpe:numpe,sem:sem},  
                success:function(response){ 
							//console.log(response);			
                     $('#loadlist').html(response);  
					 
                }  
				
           });  
      });  
	  

	  
	});
</script>
	
		<?php include "../php/Scripts.php";?>
</body>

</html>
