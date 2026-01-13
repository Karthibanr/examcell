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
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>CoE Sri Shakthi Institute of Engineering and Technology</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="assets/images/icon/favicon.ico">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/themify-icons.css">
    <link rel="stylesheet" href="../assets/css/metisMenu.css">
    <link rel="stylesheet" href="../assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../assets/css/slicknav.min.css">
    <!-- amcharts css -->
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
    <!-- Start datatable css -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.jqueryui.min.css">
    <!-- style css -->
    <link rel="stylesheet" href="../assets/css/typography.css">
    <link rel="stylesheet" href="../assets/css/default-css.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <!-- modernizr css -->
    <script src="../assets/js/vendor/modernizr-2.8.3.min.js"></script>



</head>

<body>
		
		<!-- page container area start -->
		<div class="page-container">
			<?php 
				if ($_SESSION["role"] == 'admin')
				include "../assets/menu/Menu_Admin.php";
				else if ($_SESSION["role"] == 'Evaluator')
				include "../assets/menu/Menu_Evaluator.php";
				else if ($_SESSION["role"] == 'HoD')
				include "../assets/menu/Menu_HoD.php";
				else if ($_SESSION["role"] == 'CA')
				include "../assets/menu/Menu_CA.php";
				else if ($_SESSION["role"] == 'FA')
				include "../assets/menu/Menu_FA.php";
			?>
			
			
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
                                <li><a href="#">Home</a></li>
                                <li><span>Professional Elective Selection</span></li>
                            </ul>
                        </div>
                    </div>
					<div class="col-sm-6">
						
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
                                <h4 class="header-title">Professional Electives</h4>
								 
                                <div class="single-table">
								<form action="insert_elective.php" method="GET">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
					
																	echo '<select class="form-control" name="batch" id="batch" required >
																	<option>Select Batches</option>';
																	 
																	$sql = "SELECT BatchCode,BatchYear FROM batches";
																	$result = mysqli_query($conn, $sql);
																	
																	while ($row = mysqli_fetch_array($result)) {
																		$selected = ( $row['BatchCode']=="id_for_compare" ? ' selected' : '' );
																	echo '<option value="'.$row['BatchCode'].'">'.$row['BatchYear'].'</option>';
																	
																	
																	}
																	 echo $selected;
																	echo '</select>';
																	
																?>
										  	
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
					
													echo '<select class="form-control" name="dept" id="dept" required >
													<option>Select Department</option>';
													 
													$sql = "SELECT concat(p.programme_name,concat('-',b.branch_name)) as prog,branch_id FROM branch b join programme p on p.programme_id=b.programme_id;";
													$result = mysqli_query($conn, $sql);
													while ($row = mysqli_fetch_array($result)) {
														$selected = ( $row['branch_id']=="id_for_compare" ? ' selected' : '' );
													echo '<option value="'.$row['branch_id'].'">'.$row['prog'].'</option>';
													
													
													}
													 echo $selected;
													echo '</select>';
					
                ?>
										  	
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
					                      <option>Select Number of professional electives for this semester</option>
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
	        var batch_id = $('#batch').val(); 
            var dept = $('#dept').val();
			var numpe = $('#numpe').val();				   
			var sem = $('#sem').val();
            $.ajax({  
                url:"load_Student.php",  
                method:"POST",  
                data:{batch_id:batch_id,dept:dept,numpe:numpe,sem:sem},  
                success:function(response){ 
							//console.log(response);			
                     $('#loadlist').html(response);  
					 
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
