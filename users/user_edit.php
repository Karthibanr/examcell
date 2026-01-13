<?php
include "../assets/db/config.php";// Use connection variable as $conn
$uid  = trim($_POST['id']);


$sql = "select * from login where user_id='".$uid."'";
	
$result=$conn->query($sql);
if( $result== TRUE)
{ 

										$response="<table border='0' width='100%'>";
										while( $row = mysqli_fetch_array($result) ){
											//$id = $row['id'];
 $pid = $row['user_id'];
 $pname = $row['user_name'];
 $nos = $row['role'];

 
 $response .= "<tr>";
 $response .= "<label><b>User Id</b></label> <input type='text' class='form-control'  name='uid' id='uid' value=".$pid." readonly='readonly'></br>";
 $response .= "</tr>";

 $response .= "<tr>";
 $response .= "<label><b>User Name  </b></label> <input type='text' class='form-control' name='uname' id='uname' value=".$pname."></br>";
 $response .= "</tr>";

 $response .= "<tr>";
 $response .= "<label><b>Role</b></label><select class='form-control' name='nos' id='nos' required >
																<option value='admin'>Admin</option>
																<option value='Evaluator'>Evaluator</option>
																<option value='Staff'>Staff</option>
																<option value='CA'>Class Advisor</option>
																<option value='FA'>Faculty</option>
														</select></td>";
 $response .= "</tr>";
										}
										$response .= "</table>";

echo $response;
exit;
}
$conn->close();
?>