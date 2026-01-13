<div class="card-body" >
   <h4 class="header-title">Grade Details</h4>
   <div class="single-table">
      <div class="data-tables datatable-dark">
         <table id="dataTable2" class="text-center" width=100%>
            <thead class="text-uppercase">
               <tr>
                  <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#exampleModalCenter1">Add</button>
               </tr>
               <tr>
                  <th scope="col">Grade ID</th>
                  <th scope="col">Regulation</th>
                  <th scope="col">Grade Letter</th>
                  <th scope="col">Grade Value</th>
                  <th scope="col">Start Range</th>
                  <th scope="col">End Range</th>
                  <th scope="col">Action</th>
               </tr>
            </thead>
            <tbody>
               <!-- Insert -->                                                                                                                   
               <?php
                  $rid = $_GET['rid'];
                  $sql = "SELECT distinct r.regulation_id, r.regulation_name rn,g.*  FROM grade g 
                  			join regulation r
                  			on g.regulation_id=r.regulation_id
                  			where g.regulation_id=$rid";
                  $result = $conn->query($sql);
                  //echo $sql;
                  $count = 0;
                  if ($result->num_rows > 0)
                  {
                  
                      while ($row = $result->fetch_assoc())
                      {
                  
                          echo "<tr>
                  			<td id=td_" . $count . "> " . $row['grade_id'] . "</td>" . " <td > " . $row['rn'] . "</td>" . " <td> " . $row['grade_letter'] . "</td>" . "<td>" . $row['grade_value'] . "</td>" . "<td>" . $row['start'] . "</td>" . "<td>" . $row['end'] . "</td>
                  			<td>
                                <ul class='d-flex justify-content-center'>
                                 <li class='mr-3'><a href='#' class='icon-container' id=ed_" . $count . "><i class='ti-pencil'></i></a></li>
                                   <li><a href='#' class='icon-container' id=del_" . $count . "><i class='ti-trash'></i></a></li>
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
         <form action="grade_insert.php" method="post">
            <div class="modal fade" id="exampleModalCenter1">
               <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title">Manage Regulation</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                     </div>
                     <div class="modal-body">
                        <div class="form-group">
                           <label for="example-text-input" class="col-form-label">Grade ID</label>
                           <?php
                              $sql = "SELECT max(convert(grade_id,int)) mg FROM grade order by grade_id desc;";
                              $result = mysqli_query($conn, $sql);
                              while ($row = mysqli_fetch_array($result))
                              {
                                  $grade_id = $row['mg'] + 1;
                                  echo '<input class="form-control" name="grade_id" id="grade_id" value="' . $grade_id . '" readonly>';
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
                           <label class="col-form-label">Grade Letter</label>
                           <input class="form-control" id="grade_letter" name="grade_letter">
                        </div>
                        <div class="form-group">
                           <label class="col-form-label">Grade Value</label>
                           <input class="form-control" id="grade_val" name="grade_val">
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
   <div class="modal fade" id="editmodal" name="umodal">
      <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title">Edit Grade Details</h5>
               <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form class="modal-body2" action="grade_update.php" method="POST">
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
            <form class="modal-body2" action="grade_delete.php" method="POST">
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
