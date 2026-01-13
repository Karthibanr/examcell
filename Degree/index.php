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
                        <li><span><h5>Degree</h5></span></li>
						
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
                <label><h4>Programme</h4></label>
                  <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#addModal" style="float: right;">Add</button>
                  <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#BulkUpload" style="float: right;">Programme Details Bulk Upload</button>
                </div>
                  <div class="single-table">
                <div class="table-responsive-sm">
                <div class="data-tables datatable-dark table-striped table-hover">
                      <table id="dataTable2" class="text-center" width="100%">
                      <thead class="text-uppercase">
                          <div class="modal fade" id="BulkUpload">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-body">
                                  <form action="../Bulk_Upload/Degree_Insert.php" method="post" enctype="multipart/form-data">
                                    <div class="mb-3"><label for="file" class="form-label">Select CSV File</label><input class="form-control" type="file" id="degree" name="degree"></div>
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button><button type="degreesubmit" name="degreesubmit" value="Import" class="btn btn-primary">Save</button></div>
                                </form>
                              </div>
                            </div>
                          </div>
                          <div class="modal fade" id="addModal">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Add Degree</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">      
                                <form action="deg_insert.php" method="post">
                                  <label><b>Progrmme Id</b></label> 
                                  <?php
														  $sql="SELECT max(programme_id) mp FROM `programme`;";
														  $sqlexe=mysqli_query($conn,$sql);
														  while($sqlres=mysqli_fetch_array($sqlexe)){
															  $p_id=$sqlres['mp']+1;
														  }
														  echo '<input type="text" class="form-control" value="'.$p_id.'" id="pid" name="pid" readonly required>'
														?>
                            <label><b>Programme Name</b></label><input type="text" class="form-control" placeholder="Enter Programme Name" name="pname" id="pname" required />
                            <label><b>Number of Semester</b></label><input type="text" class="form-control" placeholder="Number of Semester" name="nsem" id="nsem" required />
                                  
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button><button type="submit" id="add" class="btn btn-primary">Save changes</button></div>
                                </form>
                              </div>
                            </div>
                          </div>
                        
                        <tr>
                          <th scope="col">Programme ID</th>
                          <th scope="col">Programme Name</th>
                          <th scope="col">Number of Semester</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody> <?php
								$sql = "SELECT * FROM programme";
								$result = $conn->query($sql);
								$index=0;
								if ($result->num_rows > 0) 
								{
								// output data of each row
									while($row = $result->fetch_assoc()) {
									echo "<tr>
											<td id=td_".$index."> " . $row['programme_id']. "</td>" . " 
											<td> " . $row['programme_name']. "</td>
											<td> " . $row['no_of_Semester']. "</td>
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
            <form action="deg_delete.php" method="POST">
               <div class="modal-body">
                  <div class="d_check">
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
            <h5 class="modal-title">Edit Degree Information</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="modal-body">
              <form class="degreeDetailsModal" action="deg_update.php" method="POST">
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button><button type="submit" id="update" class="btn btn-primary">Update</button></div>
          </form>
        </div>
      </div>
    </div>
    <footer> <?php include "../assets/master/Footer.php";?></footer>
	<?php include "../php/Scripts.php";?>
    </div> 
	<script type="text/javascript" src="Degree.js"></script>
  </body>
 </html>