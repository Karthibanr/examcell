<div class="card-body">
                           <h4 class="header-title">Regulation</h4>
                           <div class="single-table">
                              <div class="data-tables datatable-dark">
                                 <table id="dataTable3" class="text-center" width="100%">
								 <colgroup>
									<col span="1" style="visibility:collapse">
								 </colgroup>
                                    <thead class="text-uppercase">
                                       <tr>
                                          <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#exampleModalCenter">Add</button>							
                                          </tr>
                              
                              <tr>
                              <th scope="col"></th>
                              <th scope="col">Regulation Name</th>
			      <th scope="col">Type of Course</th>
                              <th scope="col">Internal test Mark</th>
                              <th scope="col">Atendance Mark</th>
                              <th scope="col">Assignment Mark</th>
                              <th scope="col">Maximum External Mark</th>
                              <th scope="col">Minimum Internal Mark</th>
                              <th scope="col">Minimum External Mark</th>
                              <th scope="col">Pass Mark</th>
                              <th scope="col">Maximum Internal Mark Attempts</th>
                              <th scope="col">Total Credits</th>
                              <th scope="col">Action</th>
                              </tr>
                              </thead>
                              <tbody>     
                              <?php
                                 if ($conn->connect_error) 
                                 {
                                 die("Connection failed: " . $conn->connect_error);
                                 	}
								$rid = $_GET['rid'];
                                 $sql = "SELECT `regulation_id`, `regulation_name`, `internal`, `external`, 
											`attendance`, `assignment`, `pass`, `min_internal`, `min_external`,
											`max_attempts_int`, `total_credits`, `type_course` FROM regulation
											where regulation_id='$rid'";
                                 $result = $conn->query($sql);
                                 //echo $result;
                                 $count = 0;
                                 if ($result->num_rows > 0){
                                 
                                 while($row = $result->fetch_assoc()) {
                                 												
                                 echo "<tr>
                                 		<td id=reg_".$count."> " . $row['regulation_id']. "</td>" . " 
                                 		<td > " . $row['regulation_name']."</td>
										<td id=regtc_".$count."> " . $row['type_course']."</td>
                                 		<td > " . $row['internal']. "</td>
                                 		<td > " . $row['attendance']. "</td>
                                 		<td > " . $row['assignment']. "</td>
                                 		<td > " . $row['external']. "</td>
                                 		<td > " . $row['min_internal']. "</td>
                                 		<td > " . $row['min_external']. "</td>
                                 		<td > " . $row['pass']. "</td>
                                 		<td > " . $row['max_attempts_int']. "</td>
                                 		<td > " . $row['total_credits']. "</td>
                                 		<td> 
                                            <ul class='d-flex justify-content-center'>
                                             <li class='mr-3'><a href='#' class='icon-container manage' id=reged_".$count."><i class='ti-pencil'></i></a></li>
                                               <li class='mr-3'><a href='#' class='icon-container manage' id=regdel_".$count."><i class='ti-trash'></i></a></li>
                                              </ul>
                                               </td></tr>";
                                 			//echo $index;
                                 					$count++;
                                 					}
                                 						}
                                 							//$conn->close();
                                 ?>
                              </tbody>	
                              </table>
                              <form action="regMark_insert.php" method="post">
                                 <div class="modal fade" id="exampleModalCenter">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                       <div class="modal-content">
                                          <div class="modal-header">
                                             <h5 class="modal-title">Add Regulation Details</h5>
                                             <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                          </div>
                                          <div class="modal-body">
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Regulation ID</label>
                                                <?php
													$rid = $_GET['rid'];
                                                   echo '<input class="form-control" type="text" id="regid" name="regid" value='.$rid.' readonly>';
                                                ?>
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Regulation Name</label>
												<?php
													$regsql="select regulation_name from regulation where regulation_id='$rid';";
													$regexe=mysqli_query($conn,$regsql);
													$regres=mysqli_fetch_row($regexe);
                                                   echo '<input class="form-control" type="text" id="regname" name="regname" value='.$regres[0].' readonly>';
                                                ?>
                                             </div>
											 <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Type of Course</label>
                                                <select name='typeCourse' id='typeCourse' class="form-control">
														<option value="Theory">Theory</option>
														<option value="Practical">Practical</option>
														<option value="Embedded_1043">Embedded_1043_T</option>
														<option value="Embedded_1022">Embedded_1022_T</option>
														<option value="Embedded_2023">Embedded_2023_T</option>
														<option value="Embedded_3024">Embedded_3024_T</option>
														<option value="Embedded_2044">Embedded_2044_T</option>
														<option value="Embedded_1043">Embedded_1043_P</option>
														<option value="Embedded_1022">Embedded_1022_P</option>
														<option value="Embedded_2023">Embedded_2023_P</option>
														<option value="Embedded_3024">Embedded_3024_P</option>
														<option value="Embedded_2044">Embedded_2044_P</option>
														</select>
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Maximum Internal Mark</label>
                                                <input class="form-control" type="text"  id="internal" name="internal">
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Maximum External Mark</label>
                                                <input class="form-control" type="text"  id="external" name="external">
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Attendance Mark</label>
                                                <input class="form-control" type="text"  id="attendance" name="attendance">
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Assignment Mark</label>
                                                <input class="form-control" type="text"  id="assignment" name="assignment">
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Total Pass Mark</label>
                                                <input class="form-control" type="text"  id="pass" name="pass">
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Minimum Internal</label>
                                                <input class="form-control" type="text"  id="min_internal" name="min_internal">
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Minimum External</label>
                                                <input class="form-control" type="text"  id="min_external" name="min_external">
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Maximum Attempts for Internal Marks</label>
                                                <input class="form-control" type="text"  id="max_attempts_int" name="max_attempts_int">
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Total Credits</label>
                                                <input class="form-control" type="text"  id="total_credits" name="total_credits">
                                             </div>
                                          </div>
                                          <div class="modal-footer">
                                             <button type="button1" class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-dismiss="modal">Close</button>
                                             <button type="submit" class="btn btn-rounded btn-success mb-3 test" style="float: right;">Save changes</button>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
	<div class="modal fade" id="editmodal2" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title">Edit Regulation Details</h5>
               <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form class="modal-body2" action="regMark_update.php" method="POST">
               <div class="modal-body">
                  <div class="modal-body1">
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
   <div class="modal fade" id="confirm2" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <form class="modal-body2" action="regMark_delete.php" method="POST">
               <div class="modal-body">
                  <div class="reg_check">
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
</div>