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
		<div class="main-content">
          <?php include "../assets/master/Header.php";?>
           <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                                <ul class="breadcrumbs pull-left">
                                <li><a href="#">Home</a></li>
                                <li><span>Condonation</span></li>
                            </ul>
                        </div>
                    </div>
					<div class="col-sm-6">
						
                    </div>
                </div>
            </div>
         <div class="main-content-inner">
                <div class="row">
             <div class="col-12 mt-5">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Condonation List - Generation</h4>
								<form action="generate_Condanation.php" method="POST">
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php include "../php/Assessment.php";?>
										  	
												</div>
												</td>
												<td>
													<input type="number" name="min" id="min" class="form-control" placeholder="Enter starting range value">
												</td>
												<td>
													<input type="number" name="max" id="max" class="form-control" placeholder="Enter end">
												</td>
												<td>
													<button class="btn btn-primary" name="submit">Generate</button>
												</td>
											</tr>
											</thead>
											</table>
								</form>
								<h4 class="header-title">Condonation List</h4>
                                <div class="single-table">
								<form action="update_condonation.php" method="POST">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php include "../php/Assessment.php";?>
										  	
												</div>
												</td>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php include "../php/Batch.php";?>
										  	
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php include "../php/Degree_Branch.php";?>
												</div>
												</td>
												<td>
													
												</td>
												
											</tr>
											</table>
											<table class="table table-hover progress-table text-center" id="myTable" form="s">
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                           <tbody align= "center" id="studlist">
										    </tbody>
                                        </table>
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="update" id="update" class="btn btn-primary" >Update</button>
                                            </div>
									</div>
									</form>
                                </div>
							</div>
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
<script type="text/javascript" src="Condonation.js">  </script> 
</html>
