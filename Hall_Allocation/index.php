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
                                <li><span>Halls</span></li>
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
								<h4 class="header-title">Halls</h4>
                                <div class="single-table">								
                                    <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" type="button" data-toggle="modal" data-target="#myModal"> Add Hall</button>
                                         <div id="myModal" class="modal fade" role="dialog">
                                          <div class="modal-dialog">
                                             <div class="modal-content">
                                              <div class="modal-header">
                                              <h4 class="modal-title" style="float: left;">Add Hall</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                              </div>
                                              <div class="modal-body">
                                        <form method="GET" action="add_hall.php">
                                        <table class="table table-hover text-center">
                                          <tr> <td class="text-center">
                                                    Hall Number:
                                                   </td>
                                                    <td class="text-center"> <div class="form-group">
                                                        <input type="text" name="hallNumber" class="form-control" style="width: 300px"> </div>
                                                   </td>
                                          </tr> <tr>  <td class="text-center">
                                                    Hall Name:
                                                   </td> 
                                                    <td class="text-center"><div class="form-group">
                                                        <input type="text" name="hallName" class="form-control" style="width: 300px"></div>
                                                   </td>
                                          </tr>  <tr>         <td class="text-center">
                                                    Rows:
                                                   </td>
                                                    <td class="text-center"> <div class="form-group">
                                                        <input type="text" name="rows" class="form-control" style="width: 300px"> </div>
                                                   </td>
                                          </tr>  <tr> <td class="text-center">
                                                    Columns:
                                                   </td>
                                                    <td class="text-center"> <div class="form-group">
                                                        <input type="text" name="columns" class="form-control" style="width: 300px"> </div>
                                                   </td>
                                          </tr> <tr><td class="text-center">
                                                    Seating Capacity
                                                   </td>
                                                    <td class="text-center"> <div class="form-group">
                                                        <input type="text" name="seatCapacity" class="form-control" style="width: 300px"> </div>
                                                   </td>
                                          </tr>
                                        </table>
                                              <div class="modal-footer">
                                                <button class="btn btn-success mb-3 test"  type="submit" name="save"> Add </button>
                                                <button type="button" class="btn btn-success mb-3 test" data-dismiss="modal">Close</button>
                                              </div>
                                        </form>
                                    </div>
                                        </div>
                                          </div>
                                        </div>
                                    <div class="table-responsive">
                                        
                                        <form method = "POST" action = "<?php $_PHP_SELF ?>">

                                        <table class="table table-hover text-center">
                                        <thead>
                                                <tr class="text-capitalize">
                                                    <th class="text-center" style="width: 20%;" name = "hallNumber" id="hallNumber">Hall Number</th>
                                                    <th class="text-center" style="width: 20%;" name = "HallName" id="HallName">Hall Name</th>
													<th class="text-center" style="width: 20%;" >Rows</th>
                                                    <th class="text-center" style="width: 20%; min-width: 130px;" >Columns</th>
                                                    <th class="text-center" style="width: 20%; min-width: 130px;" name = "seatCapacity" id="seatCapacity">Seat Capacity</th>
                                                     <th class="text-center" style="width: 20%;">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i=0;
                                                $query="SELECT * FROM hall";
                                                $result=mysqli_query($conn,$query);
                                                while ($rows=mysqli_fetch_assoc($result))
                                                {
                                                ?>
                                                    <tr>
                                                    <td class="text-center"><?php echo $rows['HallNumber']; ?> </td>
                                                    <td class="text-center"><?php echo $rows['HallName']; ?> </td>
													<td class="text-center"><?php echo $rows['row']; ?> </td>
                                                    <td class="text-center"><?php echo $rows['col']; ?> </td>
                                                    <td class="text-center"><?php echo $rows['seatCapacity']; ?> </td>
                                                    <td class="text-center">
                                                    <a href="Delete_halls.php? HallNumber=<?php echo $rows["HallNumber"]; ?>"> Delete</a>
                                                    </td>
                                                </tr>  
                                                <?php  
                                                $i++;
                                                }
                                                ?>
                                                
                                               
                                            </tbody>                                            
                                        </table>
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
      $('#sess').change(function(){ 
	        var ass = $('#ass').val(); 
            var start_date = $('#start_date').val();
			var sess= $('#sess').val();
				   
           $.ajax({  
                url:"load_Sub.php",  
                method:"GET",  
                data:{ass:ass,sess:sess,start_date:start_date},  
                success:function(response){ 
							console.log(response);			
                     $('#sub').html(response);  
					 
                }  
				
           });  
      });

      $('#sub').change(function(){ 
	        var ass = $('#ass').val(); 
            var start_date = $('#start_date').val();
			var sess= $('#sess').val();
			var sub=$('#sub').val();
				   
           $.ajax({  
                url:"generate_dummy.php",  
                method:"GET",  
                data:{ass:ass,sess:sess,start_date:start_date,sub:sub},  
                success:function(response){ 
							console.log(response);			
                     $('#dummy').html(response);  
					 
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