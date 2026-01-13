<div class="card-body" >
   <h4 class="header-title">Attendance</h4>
   <div class="single-table">
      <div class="data-tables datatable-dark">
         <table id="dataTable4" class="text-center" width=100%>
            <thead class="text-uppercase">
               <tr>
                  <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#attendance_add">Add</button>
               </tr>
               <tr>
                  <th scope="col">Attendance ID</th>
                  <th scope="col">Regulation</th>
                  <th scope="col">Mark</th>
                  <th scope="col">Start Range</th>
                  <th scope="col">End Range</th>
                  <th scope="col">Action</th>
               </tr>
            </thead>
            <tbody>
               <!-- Insert -->                                                                                                                   
               <?php
                  $rid = $_GET['rid'];
                  $sql = "SELECT  distinct r.regulation_id,r.regulation_name rn,a.*  FROM attendance a
                  			join regulation r
                  			on a.regulation_id=r.regulation_id
                  			where a.regulation_id=$rid";
                  $result = $conn->query($sql);
                  //echo $result;
                  $count = 0;
                  if ($result->num_rows > 0)
                  {
                  
                      while ($row = $result->fetch_assoc())
                      {
                  
                          echo "<tr>
                  			<td id=atd_" . $count . "> " . $row['attendance_id'] . "</td>" . " 
                  			<td > " . $row['rn'] . "</td>" . " 
                  			<td>" . $row['attendance_mark'] . "</td>" . "
                  			<td>" . $row['start'] . "</td>" . "
                  			<td>" . $row['end'] . "</td>
                  			<td>
                                <ul class='d-flex justify-content-center'>
                                 <li class='mr-3'><a href='#' class='icon-container' id=Aed_" . $count . "><i class='ti-pencil'></i></a></li>
                                   <li class='mr-3'><a href='#' class='icon-container' id=Adel_" . $count . "><i class='ti-trash'></i></a></li>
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
         <form action="attendance_insert.php" method="post">
            <div class="modal fade" id="attendance_add">
               <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title">Manage Regulation</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                     </div>
                     <div class="modal-body">
                        <div class="form-group">
                           <label for="example-text-input" class="col-form-label">Attendance ID</label>
                           <?php
                              $sql = "SELECT max(convert(attendance_id,int)) mg FROM attendance order by attendance_id desc;";
                              $result = mysqli_query($conn, $sql);
                              while ($row = mysqli_fetch_array($result))
                              {
                                  $attendance_id = $row['mg'] + 1;
                                  echo '<input class="form-control" name="attendance_id" id="attendance_id" value="' . $attendance_id . '" readonly>';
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
                           <label class="col-form-label">Mark</label>
                           <input class="form-control" id="atte_mark" name="atte_mark">
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Start Range</label>
                           <input class="form-control" type="number" id="start" name="start" min="-1" max="100">
                        </div>
                        <div class="form-group">
                           <label for="example-text-input" class="col-form-label">End Range</label>
                           <input class="form-control" type="number" id="end" name="end" min="-1" max="100">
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
   <div class="modal fade" id="editmodal1" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title">Edit Attendance Details</h5>
               <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form class="modal-body2" action="attendance_update.php" method="POST">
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
   <div class="modal fade" id="confirm1" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <form class="modal-body2" action="attendance_delete.php" method="POST">
               <div class="modal-body">
                  <div class="att_check">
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
