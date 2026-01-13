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
                        <li><span><h5>Branch</h5></span></li>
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
                <label><h4>Branches</h4></label>
                  <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#addModal" style="float: right;">Add</button>
                  <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#BulkUpload" style="float: right;">Branch Details Bulk Upload</button>
              </div>
                  <div class="single-table">
                <div class="table-responsive-sm">
                <div class="data-tables datatable-dark table-striped table-hover">
                      <table id="dataTable2" class="text-center" width="100%">
                        <thead class="text-uppercase">
                          
                            <div class="modal fade" id="BulkUpload">
                              <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                  <form action="../Bulk_Upload/Branch_Insert.php" method="POST" enctype="multipart/form-data">
                                    <div class="modal-body">
                                      <div class="mb-3"><label for="file" class="form-label">Select CSV File</label><input class="form-control" type="file" id="branch" name="branch"></div>
                                    </div>
                                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button><button type="branchsubmit" name="branchsubmit" value="Import" class="btn btn-primary">Save</button></div>
                                  </form>
                                </div>
                              </div>
                            </div>
                            <div class="modal fade" id="addModal">
                              <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title">Add Branch</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                  </div>
                                  <div class="modal-body">
                                      <form action="Branch_Insert.php" method="POST"><label><b>Branch Id</b></label><input type="text" class="form-control" placeholder="Enter Branch ID" name="branchid" id="branchid" required></br><label for="Programme Name"><b>Programme Name</b></label> <?php
											echo '<select class="form-control" name="prgid" id="prgid" required ><option>Select</option>';
											$sql = "SELECT programme_id,programme_name FROM programme;";
											$result = mysqli_query($conn, $sql);
											while ($row = mysqli_fetch_array($result)) {
												echo '<option value="'.$row['programme_id'].'">'.$row['programme_name'].'</option>';
											}
											echo '</select>';
									?></br>
									<label><b>Branch Name</b></label>
									<input type="text" class="form-control" placeholder="Enter the Branch Name" name="branchname" id="branchname" required />
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button><button type="submit" id="add" class="btn btn-primary">Save changes</button>
								  </div>
                </form>
              </div>
                                </div>
                              </div>
                            </div>
                          </tr>
                          <tr>
                            <th scope="col">Branch Id</th>
                            <th scope="col">Programme Name</th>
                            <th scope="col">Branch Name</th>
                            <th scope="col">action</th>
                          </tr>
                        </thead>
                        <tbody> <?php
						$sql = "select programme_name,branch_id,branch_name from programme p join branch b on p.programme_id=b.programme_id ";
						$result = $conn->query($sql);
						$index=0;
						if ($result->num_rows > 0) {
							while($row = $result->fetch_assoc()) {
							echo "<tr>
									<td id=td_".$index."> " . $row['branch_id']. "</td>" . " 
									<td> " . $row['programme_name']. "</td><td> " . $row['branch_name']. "</td>
									<td>
										<ul class='d-flex justify-content-center'>
											<li class='mr-3'>
												<a href='#' class='icon-container manage' title='Edit' id=ed_".$index."><i class='ti-pencil'></i></a>
											</li>
											<li>
												<a href='#' class='icon-container manage' title='Delete' id=del_".$index."><i class='ti-trash'></i></a>
											</li>
										</ul>
									</td>
								</tr>";
													
													$index++;
														}
													}
													$conn->close();
													
												?></tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal fade" id="confirm" name="umodal">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<form action="Branch_Delete.php" method="POST">
					<div class="modal-body">
						<div class="b_check">
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
						<button type="submit" id="delete" class="btn btn-primary" >Yes</button>
					</div>
					</form>
				</div>
			</div>
		</div>
      <div class="modal fade" id="editmodal" name="umodal">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Edit Branch Information</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form class="branchDetailsModal" action="Branch_Update.php" method="POST">
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button><button type="submit" id="update" class="btn btn-primary">Update</button></div>
            </form>
          </div>
        </div>
      </div>
      <footer> <?php include "../assets/master/Footer.php";?></footer> 
    </div>
  </body>
  <script type="text/javascript" src="Branch.js"></script>
  <?php include "../php/Scripts.php";?>
</html>
