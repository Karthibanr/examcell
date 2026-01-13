<div class="card-body" >
   <h4 class="header-title">Embedded Subject Details</h4>
   <div class="single-table">
      <div class="data-tables datatable-dark">
         <table id="dataTable5" class="text-center" width=100%>
            <thead class="text-uppercase">
               <tr>
                  <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#addModal">Add</button>
               </tr>
               <tr>
                  <th scope="col">Regulation ID</th>
                  <th scope="col">Course Type</th>
                  <th scope="col">Lab Internal %</th>
                  <th scope="col">Theory Internal %</th>
                  <th scope="col">Lab External %</th>
                  <th scope="col">Theory External %</th>
                  <th scope="col">Pass Mark</th>
                  <th scope="col">Action</th>
               </tr>
            </thead>
            <tbody>
               <!-- Insert -->                                                                                                                   
               <?php
                  $rid = $_GET['rid'];
                  $sql = "SELECT distinct emb.regulation_id,course_type,internal_lab,
                           internal_theory,external_lab,external_theory,emb.pass 
                           FROM `embedded_split` emb
                  			join regulation r
                  			on emb.regulation_id=r.regulation_id
                  			where emb.regulation_id=$rid";
                          // echo $sql;
                  $result = $conn->query($sql);
                  //echo $sql;
                  $count = 0;
                  if ($result->num_rows > 0)
                  {
                  
                      while ($row = $result->fetch_assoc())
                      {
                  
                          echo "<tr>
                  			<td id=td_" . $count . "> " . $row['regulation_id'] . "</td>" . " 
                           <td id=ct_" . $count . "> " . $row['course_type'] . "</td>" . " 
                           <td> " . $row['internal_lab'] . "</td>" . "
                           <td>" . $row['internal_theory'] . "</td>" . "
                           <td>" . $row['external_lab'] . "</td>" . "
                           <td>" . $row['external_theory'] . "</td>" . "
                           <td>" . $row['pass'] . "</td>
                  			<td>
                                <ul class='d-flex justify-content-center'>
                                 <li class='mr-3'><a href='#' class='icon-container manage' id=Eed_" . $count . "><i class='ti-pencil'></i></a></li>
                                   <li><a href='#' class='icon-container manage' id=Edel_" . $count . "><i class='ti-trash'></i></a></li>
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
         <form action="emb_insert.php" method="post">
            <div class="modal fade" id="addModal">
               <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title">Manage Embedded Subject Details</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                     </div>
                     <div class="modal-body">
                        <div class="form-group">
                           <label for="example-text-input" class="col-form-label">Regulation ID</label>
                           <?php
                             $rid = $_GET['rid'];
                             echo '<input class="form-control" name="rid" id="rid" value="' . $rid  . '" readonly>';
                              ?>
                        </div>
                        <div class="form-group">
                           <label>Course Type</label>
                           <?php
                              $courseTypeCat = [
                                 "Embedded_1022",
                                "Embedded_1043",
                                "Embedded_2023",
                                "Embedded_2044",
                                "Embedded_3024",
                             ];
                              $sql = "SELECT distinct course_type ct FROM embedded_split where regulation_id='$rid';";
                              $ctInReg=array();
                              $result = mysqli_query($conn, $sql);
                              while ($row = mysqli_fetch_array($result))
                              {
                                  array_push($ctInReg,$row['ct']);   
                              }
                              echo '<select class="form-control" name="ct" id="ct">';
		                        echo '<option>Select Course Type</option>';
                              $remCT=array_diff($courseTypeCat,$ctInReg);
                              foreach ($remCT as $tempct) {
                                 echo "<option value=".$tempct.">".$tempct."</option>";
                              }
                              echo '</select>';
                              ?>
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Lab Internal Percentage</label>
                           <input class="form-control" type="number" id="labint" name="labint">
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Theory Internal Percentage</label>
                           <input class="form-control" type="number" id="theint" name="theint">
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Lab External Percentage</label>
                           <input class="form-control" type="number" id="labext" name="labext">
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Theory External Percentage</label>
                           <input class="form-control" type="number" id="theext" name="theext">
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Pass</label>
                           <input class="form-control" type="number" id="pass" name="pass">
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
               <h5 class="modal-title">Edit Embedded Subjects Details</h5>
               <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form class="modal-body2" action="emb_update.php" method="POST">
               <div class="modal-body">
                  <div class="embDetailsModal">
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
            <form class="modal-body2" action="emb_delete.php" method="POST">
               <div class="modal-body">
                  <div class="e_check">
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