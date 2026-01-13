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
							<ul class="breadcrumbs pull-left">
										<li>
											<a href="../index.php?id=1"><h5>Home</h5></a>
										</li>
										<li>
											<span>
												<a href="#" style="color:#0000FF;"><h5>Student Details</h5></a>
											</span>
										</li>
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
				<div class="col-12 mt-10">
					<div class="card">
						<div class="card-body">
							<h4 class="header-title">Student's Information</h4>
							<table>
								<tr>
									<td>
										<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<?php 
											$response='<select class="form-control" name="batch" id="batch" required >
											<option>Select Batches</option>';
											$sql = "SELECT BatchCode,BatchYear FROM batches";
											$result = mysqli_query($conn, $sql);
											while ($row = mysqli_fetch_array($result)) {
												$response.='<option value="'.$row['BatchCode'].'">'.$row['BatchYear'].'</option>';
											}
											$response.='</select>';									
											echo $response;
											?>
										</div>
									</td>
									<td>
										<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<?php 
											$response= '<select class="form-control" name="branch" id="branch" required >
											<option>Select Department</option>';												 
											$sql = "SELECT concat(p.programme_name,concat('-',b.branch_name)) as prog,branch_id FROM branch b join programme p on p.programme_id=b.programme_id;";
											$result = mysqli_query($conn, $sql);
											while ($row = mysqli_fetch_array($result)) {
												$response.='<option value="'.$row['branch_id'].'">'.$row['prog'].'</option>';
											}
											$response.='</select>';
											echo $response;
											?>
										</div>
									</td>
									<td>
										<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<?php
											$regulationsql="select distinct regulation_id rid,regulation_name rn from regulation;";
											$result=mysqli_query($conn,$regulationsql);
											$response='';
											if($result->num_rows!=0){
												$response.="<select class='form-control' name='rid' id='rid'>";
												$response.="<option>Select Regulation</option>";
												while($row=mysqli_fetch_array($result)){
													$response.="<option value=".$row['rid'].">".$row['rn']."</option>";
												}
												$response.="</select>";
											}
											echo $response;
											?>
										</div>
									</td>
									<td>
										<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<?php 
											$response='<select class="form-control" name="status" id="status">
											<option>Select Status</option>';
											$sql = "SELECT distinct status from student_details;";
											$result = mysqli_query($conn, $sql);
											while ($row = mysqli_fetch_array($result)) {
												$response.='<option value="'.$row['status'].'">'.$row['status'].'</option>';
											}
											$response.='</select>';									
											echo $response;
											?>
										</div>
									</td>
									<td>
										<button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#uploadimage" style="float: right;">Add Photo</button>
									</td>
									<td>									
										 <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#bulkUpload" style="float: right;">Bulk Upload</button>
									</td>									 									  </tr>
						</table>
						<form action="../Bulk_Upload/Stu_Insert.php" method="post"  enctype="multipart/form-data" >
							<div class="modal fade" id="bulkUpload">
								<div class="modal-dialog modal-dialog-centered" role="document">
									<div class="modal-content">
										<div class="modal-body">
											<div class="mb-3">
												<label for="file" class="form-label">Select CSV File</label>
												<input class="form-control" type="file" id="file" name="file">
											</div>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
											<button type="submit" name="submit" value="Import" class="btn btn-primary" >Save</button>
										</div>
									</div>
								</div>
							</div>
						</form>
						<form action="stu_photo.php" method="POST"  enctype="multipart/form-data" >
							<div class="modal fade" id="uploadimage">
								<div class="modal-dialog modal-dialog-centered" role="document">
									<div class="modal-content">
										<div class="modal-body">
											<div class="mb-3">
												<label for="file" class="form-label">Select Folder to upload Photo</label>
												<input id="folder" name="folder[]" type="file" multiple >
											</div>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
											<button type="Upload" name="Upload" value="Upload" class="btn btn-primary" >Upload</button>
										</div>
									</div>
								</div>
							</div>
						</form> 
						<div class="data-tables datatable-dark" name="list" id="list">
						</div>
					</div>
				</div>
			</div>
		<!-- Progress Table end -->
	</div>
    <div class="modal fade" id="edit">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Edit Student Details</h5>
						<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="modal-body">
						<form class="update" action="stu_update.php" method="POST"> 
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" id="update" name="update" class="btn btn-primary" >Update</button>
				</div>
						</form> 
			</div>
		</div>
	</div>
		<!-- footer area start-->
		<footer>
			<?php include "../assets/master/Footer.php";?>
		</footer>
		<!-- footer area end-->
		</div>
		<?php include "../php/Scripts.php";?>
	<script>  
		$('select').on('change', function() { 
			  var batch_id = $('#batch').val();
			  var rid = $('#rid').val();
			  var branch_id = $('#branch').val();
			  var status = $('#status').val();
			  //alert(rid);
				   $.ajax({  
						url:"../php/Student_Info.php",
						method : "POST",
						data :{batch_id:batch_id,rid:rid,branch_id:branch_id,status:status},
						success:function(response){ 
							 $('#list').html(response);
							 }  
				   });
			 
		});
	</script>
	</body>
</html>
