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
                        <li><span><h5>Assessment</h5></span></li>
						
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
                           <label><h4>Assessment</h4></label>
						   <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#addModal" style="float: right;">Add</button>
                           <div class="single-table">
                              <div class="data-tables datatable-dark table-striped table-hover">
                                 <table id="dataTable2" class="text-center" width="100%">
                                    <thead class="text-uppercase">
                                       <tr>                                          
                                          <div class="modal fade" id="addModal">
                                             <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                   <div class="modal-header">
                                                      <h5 class="modal-title">Add</h5>
                                                      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                   </div>
                                                   <div class="modal-body">
                                                      <div class="modal-body">
                                                         <form class="modal-body" action="Assessment_Insert.php" method="post" autocomplete="off">
                                                            <?php
                                                               $sqlass="select max(assessment_id) aid from assessment";
                                                               $exeass=mysqli_query($conn,$sqlass);
                                                               if($exeass->num_rows!=0){
                                                               	while($resass=mysqli_fetch_array($exeass)){
                                                               		$assid=$resass['aid']+1;
                                                               		echo'<label><b>Assessment ID</b></label>
                                                               			<input type="text" class="form-control" name="assid" id="assid" value="'.$assid.'" required  readonly/> </br>';
                                                               	}
                                                               	
                                                               }
                                                               else{
                                                               	echo'<label><b>Assessment ID</b></label>
                                                               			<input type="text" class="form-control" name="assid" id="assid" value="1" required  readonly/> </br>';
                                                               }
                                                               ?>
                                                            <label><b>Assessment Name</b></label>
                                                            <input type="text" class="form-control" placeholder="Enter Assessment Duration" name="assname" id="assname" required /> </br>
                                                            <label><b>Status</b></label>
                                                            <select class="form-control" name="status" id="status" required >
                                                               <option value="Active">Active</option>
                                                               <option value="Expired">Expired</option>
                                                            </select>
                                                      </div>
                                                   </div>
                                                   <div class="modal-footer">
                                                   <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                   <button type="submit" id="add" class="btn btn-primary" >Save changes</button>
                                                   </div>
												    
                                                   </form> 
                                                </div>
                                             </div>
                                          </div>
                                       </tr>
                                       <tr>
                                          <th scope="col">Assessment ID</th>
                                          <th scope="col">Assessment Name</th>
                                          <th scope="col">Status</th>
                                          <th scope="col">Action</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                          $sql = "SELECT * FROM assessment";
                                          $result = $conn->query($sql);
                                          
                                          $index=0;
                                          if ($result->num_rows > 0) {
                                          	while($row = $result->fetch_assoc()) {
                                          		echo "<tr>
														<td  id=td_".$index."> " . $row['assessment_id']. "</td>" . " 
														<td> " . $row['assessment_name']. "</td>  
														<td id=td_".$index."> " . $row['status']. "</td>
														<td>
															<ul class='d-flex justify-content-center'>
																<li class='mr-3'>
																<a href='#' class='icon-container manage' title='Edit' id=ed_" . $index . ">
																	<i class='ti-pencil '></i>
																</a>
																</li>
																<li>
																	<a href='#' class='icon-container manage'  title='Delete' id=del_" . $index . ">
																		<i class='ti-trash'></i>
																	</a>
																</li>
						</ul>
                                                        </td>
													</tr>";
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
         <div class="modal fade" id="editmodal" name="umodal">
            <div class="modal-dialog modal-dialog-centered" role="document">
               <div class="modal-content">
                  <div class="modal-header">
                     <h5 class="modal-title">Edit Assessment Details</h5>
                     <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                  </div>
                  <div class="modal-body">
                     <div class="modal-body">
                        <form class="assessDetailsModal" action="Assessment_Update.php" method="POST">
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
		 <div class="modal fade" id="del_confirm" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <form  action="assessment_delete.php" method="POST">
               <div class="modal-body">
                  <div class="ass_check">
				  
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
         <footer>
            <?php include "../assets/master/Footer.php";?>
         </footer>
      </div>
	  <script type="text/javascript" src="Assessment.js" ></script>
      <?php include "../php/Scripts.php";?>
   </body>
   
</html>
