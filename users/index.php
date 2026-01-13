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
   <head> <?php include "../php/CSS.php";?></head>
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
                              <h5>Batches</h5>
                           </span>
                        </li>
                     </ul>
                  </div>
                  <div class="col-sm-6">
                     <ul class="breadcrumbs pull-right">
                        <p style="text-align:right">
                        <h5> <?php echo "<b>Logged in as </b>". $_SESSION["role"]; ?></h5>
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
                           <div class="col-sm-12">
                              <label>
                                 <h4>List of Users</h4>
                              </label>
                              <button class="btn btn-rounded btn-success mb-3 test" data-toggle="modal" data-target="#addUser" style="float: right;">Add</button>
                           </div>
                           <div class="table-responsive-sm">
                              <div class="data-tables datatable-dark table-striped table-hover">
                                 <table id="dataTable2" class="text-center" width="100%">
                                    <thead class="text-uppercase">
                                       <div class="modal fade" id="addUser">
                                          <div class="modal-dialog modal-dialog-centered" role="document">
                                             <div class="modal-content">
                                                <div class="modal-header">
                                                   <h5 class="modal-title">Add New User</h5>
                                                   <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body">
                                                      <form action="user_insert.php" method="post" autocomplete="off">
                                                         <?php 
                                                            $sqlid="select max(user_id) uid from login;";
                                                            $exeid=mysqli_query($conn,$sqlid);
                                                            if($exeid->num_rows!=0){
                                                            	while($resid=mysqli_fetch_Array($exeid)){
                                                            		$id=$resid["uid"]+1;
                                                            		echo '<label><b>User ID</b></label><input class="form-control" name="uid" id="uid" value="'.$id.'"required readonly/>';
                                                            	}
                                                            }
                                                            else{
                                                            	echo '<label><b>User ID</b></label><input class="form-control" name="uid" id="uid" value="1" required readonly/>';
                                                            }
                                                            ?>
														<label><b>User Name</b></label><input type="email" class="form-control" placeholder="Enter Email id" name="uname" id="uname" required />
														<label><b>Password</b></label><input type="password" class="form-control" placeholder="Enter password" name="pwd" id="pwd" required />
														<label><b>Confirm Password</b></label><input type="password" class="form-control" placeholder="Retype password for Confirmation" name="cpwd" id="cpwd" onchange='check_pass();' required />
                                                        <p id="errormsgPwd" style="color:red;"></p>
                                                        <label><b>User Role</b></label>
                                                        <select class="form-control" name="role" id="role" required>
                                                            <option value="admin">Admin</option>
                                                            <option value="Coe">CoE</option>
                                                            <option value="Evaluator">Evaluator</option>
                                                            <option value="Staff">Staff</option>
                                                         </select>
                                                   </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
												<button type="submit" id="add" class="btn btn-primary">Save changes</button></div>
                                                </form>
                                             </div>
                                          </div>
                                       </div>
                                       </tr>
                                       <tr>
                                          <th scope="col">User ID</th>
                                          <th scope="col">User Name</th>
                                          <th scope="col">User Role</th>
                                          <th scope="col">action</th>
                                       </tr>
                                    </thead>
                                    <tbody> <?php
                                       $sql = "SELECT * FROM login";
                                       	$result = $conn->query($sql);
                                       	
                                       	$index=0;
                                       	if ($result->num_rows > 0) {
                                       		while($row = $result->fetch_assoc()) {
                                       			echo "<tr><td id=td_".$index."> " . $row['user_id']. "</td>" . " <td> " . $row['user_name']. "</td><td> " . $row['role']. "</td><td><ul class='d-flex justify-content-center'><li class='mr-3'><a href='#' class='icon-container manage' title='Edit' id=ed_".$index."><i class='ti-pencil'></i></a></li><li><a href='#' class='icon-container manage' title='Delete' id=del_".$index."><i class='ti-trash'></i></a></li></ul></td></tr>";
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
					<form class="modal-body2" action="user_delete.php" method="POST">
					<div class="modal-body">
						<div class="u_check">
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
                     <h5 class="modal-title">Edit User Details</h5>
                     <button type="button" class="close" data-dismiss="modal">
                     <span>&times;</span>
                     </button>
                  </div>
                  <div class="modal-body">
                    <form class="userDetailsModal" action="user_update.php" method="POST">
                  </div>
                  <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" id="update" class="btn btn-primary">Update</button>
                  </div>
                  </form>
               </div>
            </div>
         </div>
         <footer><?php include "../assets/master/Footer.php";?></footer>
      </div>
      </div><script type="text/javascript" src="User.js"></script><?php include "../php/Scripts.php";?>
   </body>
   
</html>