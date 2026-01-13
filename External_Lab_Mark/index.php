<?php 
   include "../assets/db/config.php";
   session_start();
   if(!isset($_SESSION["name"])){
		header("Location:../Login/login.html");
   }
   if ($conn->connect_error){
   		die("Connection failed: " . $conn->connect_error);
   }
?>
<!doctype html>
<html class="no-js" lang="en">
	<head><?php include "../php/CSS.php";?></head>
	<body>
		<div id="preloader">
			<div class="loader"></div>
		</div>
	<!-- page container area start -->
		<div class="page-container">
				<?php include "../php/Menu.php";?> 
			<!-- main content area start -->
			<div class="main-content">
				<?php include "../assets/master/Header.php";?>
            <!-- page title area start -->
            <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                                <ul class="breadcrumbs pull-left">
                                <li><a href="#">Home</a></li>
                                <li><span>External Laboratory Mark Entry</span></li>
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
                                <h4 class="header-title">External Laboratory Mark Entry</h4>
								 <b><p style="color:blue; text-align:center">Note:- Mark -1 for absentees</p></b>
                                <div class="single-table">
								<form action="insert_lab_mark.php" method="POST">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
					include "../php/Assessment.php";
																	
																?>
										  	
												</div>
												</td>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
					
include "../php/Batch.php";
																	
																?>
										  	
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
					
										include "../php/Degree_Branch.php";
					
                ?>
										  	
												</div>
												</td>

												
													
													
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
												<select class="form-control" name="sub" id="sub" required >
					                      <option>Select Subject</option>
													</div>	
												</td>
												
											</tr>
											</table>
											<div  id="studlist" >
											
                                        </div>
										
										<div class="modal-footer">
										        <button type="submit" name="save" id="update" class="btn btn-primary" >Update</button>
												<input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                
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
 

      $('#branch').change(function(){ 
	  var Reg_id = $('#batch').val(); 
            var dept = $('#branch').val();
			var ass = $('#ass').val();
			
				   
           $.ajax({  
                url:"load_sub.php",  
                method:"POST",  
                data:{Reg_id:Reg_id,dept:dept,ass:ass},  
                success:function(response){ 
										
                     $('#sub').html(response);  
					 
                }  
				
           });  
      });  
  
 
   
      $('#sub').change(function(){ 
	        var batch = $('#batch').val(); 
            var dept = $('#branch').val();
			var sub = $('#sub').val();
			var ass= $('#ass').val();
			
			//var subject=$('#sub').val();
				   
           $.ajax({  
                url:"load_Student.php",  
                method:"POST",  
                data:{batch:batch,dept:dept,sub:sub,ass:ass},  
                success:function(response){ 
							//console.log(response);			
                     $('#studlist').html(response);  
					 
                }  
				
           });  
      });  
 
 

 
 
   
 </script> 
 <script>
 function validate(field)
{
    var m1=Number(field.value);
	if(Number.isInteger(m1)){
		if(m1<-1 || m1>100)
		{
		   alert("Marks should be between 0 to 100");
		   field.value="";
		   field.focus();
		   return false;
		}
	}
	else{
		alert("Enter only the Mark in Numbers");
		field.value="";
		field.focus();
		return false;
	}
    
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
