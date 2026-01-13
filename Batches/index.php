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
                           <label><h4>Batches</h4></label>
						   <button class="btn btn-rounded btn-success mb-3" style="float: right;" data-toggle="modal" data-target="#exampleModalCenter"type="submit">Add</button>
                                       <button class="btn btn-rounded btn-success mb-3" data-toggle="modal" data-target="#BulkUpload" style="float: right;">Upload</button>
						   </div>
						   <div class="single-table">
						    <div class="table-responsive-sm">
                           <div class="data-tables datatable-dark table-striped table-hover">
                              <table id="dataTable2" class="text-center" width="100%">
                                 <thead class="text-capitalize">
                                    
                                    <tr>
                                       <th>Batch Year</th>
                                       <th>Batch Code</th>
                                       <th>Regulation</th>
                                       <th>Current Sem</th>
                                       <th>action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $sql = "SELECT distinct BatchYear,BatchCode,r.regulation_name as re,
												current_sem as cs FROM batches b 
												join regulation r 
												on r.regulation_id=b.regulationid";
                                       $result = $conn->query($sql);
                                       $index=0;
                                       if ($result->num_rows > 0) {
										   while($row = $result->fetch_assoc()) {
												echo "<tr>
														<td> " . $row['BatchYear']. "</td>" . " 
														<td id=td_".$index."> " . $row['BatchCode']. "</td> 
														<td> " . $row['re']. "</td><td> " . $row['cs']. "</td> 
														<td>
															<ul class='d-flex justify-content-center'>
																<li class='mr-3'>
																	<a href='#' class='icon-container manage' title='Increment semester' id=up_".$index.">
																	<i class='ti-upload '></i>
																	</a>
																</li>
																<li class='mr-3'>
																	<a href='#' class='icon-container manage' title='Edit' id=ed_".$index.">
																	<i class='ti-pencil '></i>
																	</a>
																</li>
																<li class='mr-3'>
																	<a href='#' class='icon-container manage' title='Delete' id=del_".$index.">
																	<i class='ti-trash '></i>
																	</a>
																</li>
                                                <li class='mr-3'>
																	<a href='#' class='icon-container manage' title='Update Batch as PassedOut' id=po_".$index.">
																	<i class='fa fa-graduation-cap '></i>
																	</a>
																</li>
															 </ul>
														</td>
													</tr>";
												$index++;
											}
                                       }
                                       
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
                  <h5 class="modal-title">Edit Batch Information</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
               </div>
			   
               <div class="modal-body">
                  <div class="modal-body">
               <form class="modal-body1" action="Batch_Update.php" method="POST">      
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
      <div class="modal fade" id="BulkUpload">
                                          <div class="modal-dialog modal-dialog-centered" role="document">
                                             <div class="modal-content">
                                                <div class="modal-body">
                                                   <form action="../Bulk_Upload/Batch_Insert.php" method="POST"  enctype="multipart/form-data" >
                                                      <div class="mb-3">
                                                         <label for="file" class="form-label">Select CSV File</label>
                                                         <input class="form-control" type="file" id="batch" name="batch">
                                                      </div>
                                                </div>
                                                <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="batchsubmit" name="batchsubmit" value="Import" class="btn btn-primary" >Save</button>
                                                </div>
                                                </form> 
                                             </div>
                                          </div>
                                       </div>
                                       <div class="modal fade" id="exampleModalCenter">
                                          <div class="modal-dialog modal-dialog-centered" role="document">
                                             <div class="modal-content">
                                                <div class="modal-header">
                                                   <h5 class="modal-title">Batch Details</h5>
                                                   <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body">
                                                   <form class="modal-body" action="Batch_Insert.php" method="POST">
                                                      <label><b>Batch Year</b></label>
                                                      <input type="text" class="form-control" placeholder="Enter Batch Year" id="byear" name="byear" required> </br>
                                                      <label><b>Batch Code</b></label>
                                                      <?php
                                                         $sql="select max(BatchCode) mb from batches";
                                                         $sqlexe=mysqli_query($conn,$sql);
                                                         while($sqlres=mysqli_fetch_array($sqlexe)){
                                                          $batch_id=$sqlres['mb']+1;
                                                         }
                                                         echo '<input type="text" class="form-control" value="'.$batch_id.'" id="bcode" name="bcode" readonly required> </br>'
                                                         ?>
                                                      <label for="Rid"><b>Regulation</b></label>
                                                      <?php
                                                         include "../php/Regulation.php";
                                                       ?>
													   </br>
                                                </div>
                                                <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" id="s1" class="btn btn-primary">Save changes</button>
                                                </div>
                                                </form>
                                             </div>
                                          </div>
                                       </div>
     <div class="modal fade" id="confirm" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <form class="modal-body2" action="Batch_Delete.php" method="POST">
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
   
   <div class="modal fade" id="confirmUpdate" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <form class="modal-body2" action="Batch_UpdateSem.php" method="POST">
               <div class="modal-body">
                  <div class="bu_check">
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


   <div class="modal fade" id="updateBatchPassedOut" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <form class="modal-body2" action="Batch_UpdatePassedOut.php" method="POST">
               <div class="modal-body">
                  <div class="passedout_update">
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
      </div>
   <script type="text/javascript" src="Batch.js" ></script>
   <?php include "../php/Scripts.php";?>
   </body>
</html>