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
                        <li><span><h5>Courses</h5></span></li>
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
                     <label><h4>Courses</h4></label>
                        <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#addModal"type="submit">Add</button>
                           <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#BulkUpload" style="float: right;">Course Details Bulk Upload</button>
                        </div>
                        <div class="single-table">
						    <div class="table-responsive-sm">
                           <div class="data-tables datatable-dark table-striped table-hover">
                              <table id="dataTable3" class="text-center" width="100%">
                                 <thead class="text-uppercase">
                                       <div class="modal fade" id="BulkUpload">
                                          <div class="modal-dialog modal-dialog-centered" role="document">
                                             <div class="modal-content">
                                                <div class="modal-body">
                                                   <form action="../Bulk_Upload/Course_Insert.php" method="post"  enctype="multipart/form-data" >
                                                      <div class="mb-3">
                                                         <label for="file" class="form-label">Select CSV File</label>
                                                         <input class="form-control" type="file" id="course" name="course">
                                                      </div>
                                                </div>
                                                <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="coursesubmit" name="coursesubmit" value="Import" class="btn btn-primary" >Save</button>
                                                </div>
                                                </form> 
                                             </div>
                                          </div>
                                       </div>
                                       <div class="modal fade" id="addModal">
                                          <div class="modal-dialog modal-dialog-centered" role="document">
                                             <div class="modal-content">
                                                <div class="modal-header">
                                                   <h5 class="modal-title">Course Details</h5>
                                                   <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body">
                                                   <form action="course_insert.php" method="post">
                                                      <label><b>Subject Code</b></label>
                                                      <input type="text" class="form-control" placeholder="Enter the subject code" id="scode" name="scode" required> </br>
                                                      <label><b>Subject Name</b></label>
                                                      <input type="text" class="form-control" placeholder="Enter the subject name" id="sname" name="sname" required> </br>
                                                      <label for="Subject Category">Choose Subject Category</label>
                                                      <select class="form-control" name="scategory" id="scategory" required>
                                                         <option value="0">Select</option>
                                                         <option value="Humanity Social Science">Humanity Social Science</option>
                                                         <option value="Basic Science">Basic Science</option>
                                                         <option value="Engineering Science">Engineering Science</option>
                                                         <option value="Professional Core">Professional Core</option>
                                                         <option value="Professional Elective">Professional Elective</option>
                                                         <option value="Open Elective">Open Elective</option>
                                                         <option value="Employability Enhancement Course">Employability Enhancement Course</option>
                                                      </select>
                                                      <br>
                                                      <label for="credit">Choose credit point</label>
                                                      <select class="form-control" name="credit" id="credit" required>
                                                         <option value="0">Select</option>
                                                         <option value="1">1</option>
                                                         <option value="2">2</option>
                                                         <option value="3">3</option>
                                                         <option value="4">4</option>
                                                         <option value="6">6</option>
                                                         <option value="12">12</option>
                                                      </select>
                                                      <br>
                                                      <label for="course type">Choose course type</label>
                                                      <select class="form-control" name="ctype" id="ctype" required>
                                                         <option value="0">Select</option>
                                                         <option value="Theory">Theory</option>
                                                         <option value="Practical">Practical</option>
                                                         <option value="EMBEDDED_3024">EMBEDDED_3024</option>
                                                         <option value="EMBEDDED_2023">EMBEDDED_2023</option>
                                                      </select>
                                                      <br>
                                                      <label for="course mode">Choose course mode</label>
                                                      <select class="form-control" name="cmode" id="cmode" required>
                                                         <option value="0">Select</option>
                                                         <option value="Internal">Internal</option>
                                                         <option value="External">External</option>
                                                      </select>
                                                      <br>
                                                      <label for="Rid"><b>Regulation</b></label>
                                                      <?php
                                                         include "../php/Regulation.php";
                                                         
                                                                    ?></br>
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
								</thead>
                              </table>
                              <div class="data-tables datatable-dark">
                                 <table id="dataTable2" class="text-center" width="100%">
                                    <thead>
                                       <tr>
                                          <th>Regulation</th>
                                          <th>Subject Code</th>
                                          <th>Subject Name</th>
                                          <th>Subject Category</th>
                                          <th>Credit</th>
                                          <th>Course Type</th>
                                          <th>Course Mode</th>
                                          <th>action</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php include "../php/Course_List.php";?>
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
         <div class="modal fade" id="confirm" name="umodal">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<form action="course_delete.php" method="POST">
					<div class="modal-body">
						<div class="c_check">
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
                     <h5 class="modal-title">Edit Course Information</h5>
                     <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                  </div>
                  <div class="modal-body">
                     <div class="modal-body">
                        <form class="courseDetailsModal" action="course_update.php" method="POST">
                     </div>
                  </div>
                  <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" id="update" class="btn btn-primary" >Update</button>
                  </div>
                  </form> 
               </div>
            </div>
         </div>
         <footer>
            <?php include "../assets/master/Footer.php";?>
         </footer>
      </div>
     </div>
   
   <script type="text/javascript" src="Course.js" ></script>
<?php include "../php/Scripts.php";?>
   </body>
</html>