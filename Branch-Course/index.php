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
   <div id="preloader">
        <div class="loader"></div>
    </div>
   
      <div class="page-container">
		<?php include "../php/Menu.php";?> 
         <div class="main-content">
            <?php include "../assets/master/Header.php";?>
            <div class="page-title-area">
               <div class="row align-items-center">
                  <div class="col-sm-6">
                     <ul class="breadcrumbs pull-left">
					 
                        <li><a href="../index.php?id=1"><h5>Home</h5></a></li>
                        <li><span><h5>Batches</h5></span></li>
						
                     </ul>
					 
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
							<div class="col-sm-12">
                           <label><h4>List of Courses for the Departments</h4></label>
						   <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#exampleModalCenter"type="submit">Add</button>
						   <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#BulkUpload" style="float: right;">Branch-Course Details Bulk Upload</button>
							</div>
							<div class="single-table">
						    <div class="table-responsive-sm">
                           <div class="data-tables datatable-dark table-striped table-hover">
                              <table id="dataTable3" class="text-center" width="100%">
                                            <thead class="text-uppercase">
											<tr>
											<div class="modal fade" id="BulkUpload">
											<div class="modal-dialog modal-dialog-centered" role="document">
											   <div class="modal-content">
												  <div class="modal-body">
													 <form action="../Bulk_Upload/BranchCourse_Insert.php" method="post"  enctype="multipart/form-data" >
														<div class="mb-3">
														  <label for="file" class="form-label">Select CSV File</label>
														  <input class="form-control" type="file" id="branch_course" name="branch_course">
														</div>
												  </div>
												  <div class="modal-footer">
												  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
												  <button type="branch_coursesubmit" name="branch_coursesubmit" value="Import" class="btn btn-primary" >Save</button>
												  </div>
												  </form> 
											   </div>
											</div>
										 </div>
											<div class="modal fade" id="exampleModalCenter">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Link Course With Department</h5>
                                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                            </div>
                                            <div class="modal-body">
											<form class="modal-body" action="bc_insert.php" method="post">
											
											<label><b>Degree and Branch</b></label>
				<?php
					include "../php/Degree_Branch.php";
                ?>
											<label><b>Batch</b></label>
				<?php
					include "../php/Batch.php";	
                ?>
											
											<label><b>Subject Code</b></label>
				<?php
					
					echo '<select class="form-control" name="sc" id="sc" required >
					<option>Select</option>';
					 
					$sql = "select course_id as ci, course_name as cn, concat(course_id,concat('-',course_name)) as fn from course;";
					$result = mysqli_query($conn, $sql);
					
					while ($row = mysqli_fetch_array($result)) {
						
					echo '<option value="'.$row['ci'].'">'.$row['fn'].'</option>';
					
					
					}
					 //echo $selected;
					echo '</select><br>';
					
                ?>
											
											<label><b>Semester</b></label>
										
										<select name='sem' id='sem' class="form-control">
										<option value="1">1</option>
										<option value="2">2</option>
										<option value="3">3</option>
										<option value="4">4</option>
										<option value="5">5</option>
										<option value="6">6</option>
										<option value="7">7</option>
										<option value="8">8</option>
										
										</select>
												
													  </div>
											
                                               
                                            
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" id="s1" class="btn btn-primary">Save changes</button>
                                            </div>
											</form>
                                        </div>
                                    </div>
                                </div>
											</tr>
											</table>
									<div class="data-tables datatable-dark">
                                    <table id="dataTable2" class="text-center" width="100%">
                                        <thead class="text-capitalize">
                                                <tr>
                                                    <th scope="col" hidden>Hidden</th>
													<th scope="col">Degree and Branch</th>
													<th scope="col">Batch</th>
													<th scope="col">Regulation</th>
                                                    <th scope="col">Subject Code</th>
                                                    <th scope="col">Subject Name</th>
													<th scope="col">Credit</th>
													<th scope="col">Course Type</th>
													<th scope="col">Course Mode</th>
                                                   <th scope="col">Semester</th>
                                                    <th scope="col">action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
											
												<?php
												if ($conn->connect_error) {
														die("Connection failed: " . $conn->connect_error);
													}

													$sql = "SELECT distinct concat(c.course_id,concat(',',concat(b.branch_id,','),batch_code)) as del, 
															r.regulation_name re,batchyear bye,
															category cat,
															concat(p.programme_name,concat('-',b.branch_name)) fn ,
															c.course_id ci ,course_name cn ,credits ce ,
															type_of_course toc ,mode_of_course moc, 
															semester_no sem FROM branch_course bc 
															join course c
															on bc.course_id=c.course_id
															join batches ba
															on ba.BatchCode=bc.batch_code
															join regulation r
															on ba.RegulationId=r.regulation_id
															join branch b
															on b.branch_id=bc.branch_id
															join programme p
															on b.programme_id=p.programme_id";
													$result = $conn->query($sql);
													
													$index=0;
													
													if ($result->num_rows > 0) {
														while($row = $result->fetch_assoc()) {
															echo "<tr><td id=td_".$index." hidden> " . $row['del']. "</td><td> " . $row['fn']. "</td>" . " <td> " . $row['bye']. "</td> <td> " . $row['re']. "</td><td> " . $row['ci']. "</td><td> " . $row['cn']. "</td><td> " . $row['ce']. "</td><td> " . $row['toc']. "</td><td> " . $row['moc']. "</td><td> " . $row['sem']. "</td> <td>
                                                        <ul class='d-flex justify-content-center'>
                                                            
                                                            <li><a href='#' class='icon-container manage' title='Delete' id=del_".$index."><i class='ti-trash'></i></a></li>
                                                        </ul>
                                                    </td></tr>";
													$index++;
														}
													}
													$conn->close();
												?>
                                                    
                                            </tbody>
                                        </table>
                                    </div>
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
		

	<?php include "../php/Scripts.php";?>
	</body>
<script type="text/javascript" src="Branch_Course.js" ></script>
</html>
