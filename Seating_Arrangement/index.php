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
                                <li><span>Seating Arrangement</span></li>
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
                                <h4 class="header-title">Seating Arrangement</h4>
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
					
																	echo '<select class="form-control" name="assd" id="assd" required >
																	<option>Select Assessment</option>';
																	 
																	$sql = "SELECT assessment_id,assessment_name FROM assessment ";
																	$result = mysqli_query($conn, $sql);
																	
																	while ($row = mysqli_fetch_array($result)) {
																		$selected = ( $row['assessment_id']=="id_for_compare" ? ' selected' : '' );
																	echo '<option value="'.$row['assessment_id'].'">'.$row['assessment_name'].'</option>';
																	
																	
																	}
																	 echo $selected;
																	echo '</select>';
																	
																?>
										  	
												</div>
												</td>
											<td>
												<div><input class="form-control" type="Date" name="start_dated" id="start_dated"></div>
											</td>
											<td>
												<div><select name="sessd" id="sessd" class="form-control">Choose Session
												<option>Select Session
												<option value="FN" >FN
												<option value="AN">AN
											</select>
											</div>
											</td>
											</tr>
											</thead>
											</table>
										<form action="Seating_PDF.php" method="GET" target="_blank">
										<div align="center" name="seatlist" id="seatlist"></div>
										<button class="btn btn-primary" name="submit" id="submit">Download</button>			
										</form>
								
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
$('#sessd').change(function(){ 
	        var ass = $('#assd').val(); 
            var start_date = $('#start_dated').val();
			var sess= $('#sessd').val();
           $.ajax({  
                url:"Hall_Allot.php",  
                method:"GET",  
                data:{ass:ass,sess:sess,start_date:start_date},  
                success:function(response){ 
							console.log(response);			
                     $('#seatlist').html(response);  
					 
                }  
				
           });  
      });	 
   
 </script> 
 <script>
 function studHallCount(field){
	 var sum=parseInt(document.getElementById('selectCap').value);
	 if(field.checked ==true)
		sum+=Number(field.value);
	 else
		sum-=Number(field.value);
	 document.getElementById('selectCap').value=sum;
 }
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