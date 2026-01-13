<div class="card-body" >
   <h4 class="header-title">Degree Classification</h4>
   <div class="single-table">
      <div class="data-tables datatable-dark">
         <table id="dataTable" class="text-center" width=100%>
            <thead class="text-uppercase">
               <tr>
                  <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#deg_class_add">Add</button>
               </tr>
               <tr>
                  <th scope="col">Classification ID</th>
                  <th scope="col">Regulation</th>
                  <th scope="col">Classification</th>
                  <th scope="col">Min CGPA</th>
                  <th scope="col">Max CGPA</th>
                  <th scope="col">Attempts (Yes/No)</th>
				  <th scope="col">Number of Assessments</th>
                  <th scope="col">Action</th>
               </tr>
            </thead>
            <tbody>
               <!-- Insert -->                                                                                                                   
               <?php
                  $rid = $_GET['rid'];
                  $sql = "SELECT  distinct r.regulation_id,r.regulation_name rn,dc.*  
							FROM degree_classification dc 
                  			join regulation r
                  			on dc.regulation_id=r.regulation_id
                  			where dc.regulation_id=$rid";
                  $result = $conn->query($sql);
                  //echo $result;
                  $count = 0;
                  if ($result->num_rows > 0)
                  {
                  
                      while ($row = $result->fetch_assoc())
                      {
                          echo "<tr>
                  			<td id=td_" . $count . "> " . $row['deg_classid'] . "</td>" . " 
							<td > " . $row['rn'] . "</td>" . " 
							<td> " . $row['deg_classification'] . "</td>" . "
							<td>" . $row['min_cgpa'] . "</td>" . "
							<td>" . $row['max_cgpa'] . "</td>" . "
							<td>" . $row['attempts'] . "</td>"."
							<td>" . $row['no_of_assId'] . "</td>
                  			<td>
                                <ul class='d-flex justify-content-center'>
                                 <li class='mr-3'><a href='#' class='icon-container' id=Ded_" . $count . "><i class='ti-pencil'></i></a></li>
                                   <li><a href='#' class='icon-container' id=Ddel_" . $count . "><i class='ti-trash'></i></a></li>
                                  </ul>
                               </td>
                  			 </tr>";
                          //echo $index;
                          $count++;
                      }
                  }
                  
                  ?>
            </tbody>
         </table>
         <form action="degClass_insert.php" method="post">
            <div class="modal fade" id="deg_class_add">
               <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title">Manage Regulation</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                     </div>
                     <div class="modal-body">
                        <div class="form-group">
                           <label for="example-text-input" class="col-form-label">Classification ID</label>
                           <?php
                              $sql = "SELECT max(convert(deg_classid,int)) mdc 
									               FROM degree_classification order by deg_classid desc;";
                              $result = mysqli_query($conn, $sql);
                              while ($row = mysqli_fetch_array($result))
                              {
                                  $deg_classid = $row['mdc'] + 1;
                                  echo '<input class="form-control" name="deg_classid" id="deg_classid" value="' . $deg_classid . '" readonly>';
                              }
                              ?>
                        </div>
                        <div class="form-group">
                           <label>Regulation Name</label>
                           <?php
                              $sql = "SELECT distinct regulation_name rn FROM regulation where regulation_id='$rid';";
                              $result = mysqli_query($conn, $sql);
                              while ($row = mysqli_fetch_array($result))
                              {
                                  echo '<input class="form-control" name="rname" id="rname" value="' . $row['rn'] . '" readonly>';
                                  echo '<input class="form-control" type="hidden" name="rid" id="rid" value="' . $rid . '">';
                              }
                              ?>
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Classification</label>
                           <select class="form-control" id="degclass" name="degclass" required> 
                              <option selected disabled hidden>Select Classification</option>
                              <option value="FIRST CLASS WITH DISTINCTION">FIRST CLASS WITH DISTINCTION</option>
                              <option value="FIRST CLASS">FIRST CLASS</option>
                              <option value="SECOND CLASS">SECOND CLASS</option>
                           </select>
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Min CGPA</label>
                           <input class="form-control" id="min_cgpa" name="min_cgpa">
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Max CGPA</label>
                           <input class="form-control" id="max_cgpa" name="max_cgpa">
                        </div>
						<div class="form-group">
                           <label class="col-form-label">Attempts (Yes/No)</label>
                           <select class="form-control" id="attpt" name="attpt" required> 
                              <option selected disabled hidden>Select Attempts</option>
                              <option value="Yes">Yes</option>
                              <option value="No">No</option>
                           </select>
                        </div>
                        <div class="form-group">
							<label class="col-form-label">Number of Assessments</label>
                            <input class="form-control" id="no_of_assId" name="no_of_assId">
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
   <div class="modal fade" id="editmodal" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title">Edit Degree Classification Details</h5>
               <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form class="modal-body2" action="degClass_update.php" method="POST">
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
   <div class="modal fade" id="confirm" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <form class="modal-body2" action="degClass_delete.php" method="POST">
               <div class="modal-body">
                  <div class="g_check">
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