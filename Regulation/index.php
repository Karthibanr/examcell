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
                        <li>
                           <a href="../index.php?id=1">
                              <h5>Home</h5>
                           </a>
                        </li>
                        <li>
                           <span>
                              <h5>Regulations</h5>
                           </span>
                        </li>
                     </ul>
                  </div>
                  <div class="col-sm-6">
                     <ul class="breadcrumbs pull-right">
                        <p style="text-align:right">
                        <h5><?php echo "<b>Logged in as </b>". $_SESSION["role"]; ?></h5>
                        </p>
                     </ul>
                  </div>
               </div>
            </div>
            <div class="main-content-inner">
               <div class="row">
                  <div class="col-12 mt-5">
                     <div class="card">
                        <div class="card-body">
                           <h4 class="header-title">Regulations</h4>
                           <div class="single-table">
                              <div class="data-tables datatable-dark">
                                 <table id="dataTable3" class="text-center" width="100%">
                                    <thead class="text-uppercase">
                                       <tr>
                                          <button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#exampleModalCenter">Add</button>							
                                          <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#BulkUpload1" style="float: right;">Regulation Details Bulk Upload</button>
                                          <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#BulkUpload2" style="float: right;">Grade Details Bulk Upload</button>
                                          <div class="modal fade" id="BulkUpload1">
                                             <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                   <div class="modal-body">
                                                      <form action="../Bulk_Upload/reg_Insert.php" method="post"  enctype="multipart/form-data" >
                                                         <div class="mb-3">
                                                            <label for="file" class="form-label">Select CSV File</label>
                                                            <input class="form-control" type="file" id="reg" name="reg">
                                                         </div>
                                                   </div>
                                                   <div class="modal-footer">
                                                   <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                   <button type="submit" name="submit" value="Import" class="btn btn-primary" >Save</button>
                                                   </div>
                                                   </form> 
                                                </div>
                                             </div>
                                          </div>
                                          <div class="modal fade" id="BulkUpload2">
                                             <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                   <div class="modal-body">
                                                      <form action="../Bulk_Upload/Grade_Insert.php" method="post"  enctype="multipart/form-data" >
                                                         <div class="mb-3">
                                                            <label for="file" class="form-label">Select CSV File</label>
                                                            <input class="form-control" type="file" id="grade" name="grade">
                                                         </div>
                                                   </div>
                                                   <div class="modal-footer">
                                                   <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                   <button type="submit" name="gradesubmit" value="Import" class="btn btn-primary" >Save</button>
                                                   </div>
                                                   </form> 
                                                </div>
                                             </div>
                                          </div>
                                          <!--<a href="reg_manage.php"><button class="btn btn-rounded btn-success mb-3 test" style="float: right;" data-toggle="modal" data-target="#exampleModalCenter1">Manage</button></a>-->
                                       </tr>
                              </div>
                              <tr>
                              <th scope="col">Regulation ID</th>
                              <th scope="col">Regulation Name</th>
                              <th scope="col">Action</th>
                              </tr>
                              </thead>
                              <tbody>     
                              <?php
                                 if ($conn->connect_error) 
                                 {
                                 die("Connection failed: " . $conn->connect_error);
                                 	}
                                 $sql = "SELECT DISTINCT regulation_id,regulation_name FROM regulation";
                                 $result = $conn->query($sql);
                                 //echo $result;
                                 $count = 0;
                                 if ($result->num_rows > 0){
                                 
                                 while($row = $result->fetch_assoc()) {
                                 												
                                 echo "<tr>
                                 		<td id=td_".$count."> " . $row['regulation_id']. "</td>" . " 
                                 		<td > " . $row['regulation_name']."</td>
                                 		<td> 
                                            <ul class='d-flex justify-content-center'>
                                             <li class='mr-3'><a href='#' class='icon-container' id=ed_".$count."><i class='ti-pencil'></i></a></li>
                                               <li class='mr-3'><a href='#' class='icon-container' id=del_".$count."><i class='ti-trash'></i></a></li>
                                 	 	<li><a href='#' class='icon-container' id=man_".$count."><i class='ti-widget'></i></a></li>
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
                              <form action="reg_insert.php" method="post">
                                 <div class="modal fade" id="exampleModalCenter">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                       <div class="modal-content">
                                          <div class="modal-header">
                                             <h5 class="modal-title">Add Regulation</h5>
                                             <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                          </div>
                                          <div class="modal-body">
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Regulation ID</label>
                                                <?php
                                                   $sql="select max(regulation_id) mr from regulation;";
                                                   //echo $sql;
                                                   $sqlexe = mysqli_query($conn,$sql);
                                                   if($sqlexe->num_rows!=0){
                                                   		while($sqlres=mysqli_fetch_array($sqlexe)){
                                                   		$id=$sqlres['mr']+1;
                                                   		}
                                                   		echo '<input class="form-control" type="text"  id="regid" name="regid" value='.$id.' readonly>';
                                                   }
                                                   else{
                                                   		echo '<input class="form-control" type="text"  id="regid" name="regid" value=1 readonly>';
                                                   }
                                                   ?>
                                             </div>
                                             <div class="form-group">
                                                <label for="example-text-input" class="col-form-label">Regulation Name</label>
                                                <input class="form-control" type="text"  id="regname" name="regname">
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
                  <h5 class="modal-title">Edit Regulation</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
               </div>
               <div class="modal-body">
                  <div class="modal-body">
                     <form class="modal-body1" action="reg_update.php" method="POST">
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
      <div class="modal fade" id="delete_reg" name="umodal">
         <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
               <form class="modal-body2" action="reg_delete.php" method="POST">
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
      <footer>
         <?php include "../assets/master/Footer.php";?>
      </footer>
      </div>
      <?php include "../php/Scripts.php";?>
   </body>
   <script type="text/javascript" src="Regulation.js" ></script>
</html>
