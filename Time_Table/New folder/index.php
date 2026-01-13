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
				include "../assets/menu/Menu_admin.php";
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
                                <li><a href="../">Home</a></li>
                                <li><span>Exam TT</span></li>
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
							<div class="table-responsive">
							<ul class="nav nav-tabs">
							  <li class="nav-item">
								<a class="nav-link" href="#" id="allot" >Allot</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#" id="download" >Download</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#" id="change">Change</a>
							  </li>
							</ul>
								 </div>
								 
                            <div class="card-body" id="schedule_table">
                                
								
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
  
	  
	  
	  $("a").click(function(){
			var id=this.id;
			if (id=='download'){
			$.ajax({
				url:"Download_TT.php",
				type:"POST",
							
				success: function(response){
					$('#schedule_table').html(response);
					//location.reload();
					//console.log(html);
				}
			});
				}
				else if (id=='allot')
			{	
					$.ajax({
				url:"Schedule_Allot.php",
				type:"POST",
							
				success: function(response){
					$('#schedule_table').html(response);
					//location.reload();
					//console.log(html);
				}
			});
			}
			else{
				$.ajax({
				url:"timetable.php",
				type:"POST",
							
				success: function(response){
					$('#schedule_table').html(response);
					//location.reload();
					//console.log(html);
				}
			});
			}
				
		});
	  
 });  
 

 $(function() {
    $('#allot').click();
});
 
   
 </script> 
 
 
    <!-- bootstrap 4 js -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/owl.carousel.min.js"></script>
    <script src="../assets/js/metisMenu.min.js"></script>
    <script src="../assets/js/jquery.slimscroll.min.js"></script>
    <script src="../assets/js/jquery.slicknav.min.js"></script>

<!-- Start datatable js -->
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>
		

    <!-- others plugins -->
    <script src="../assets/js/plugins.js"></script>
    <script src="../assets/js/scripts.js"></script>
</body>

</html>