<?php
	include "../assets/db/config.php";// Use connection variable as $conn
	$regno= trim($_POST['regno']);
	$status=['Active','Debarred','Passedout','Discontinued'];
	$entry=['Regular','Lateral','Transfered'];
	$gender=['Male','Female'];
	$stueditsql = "SELECT distinct register_no,p.programme_name p,b.branch_name b,b.branch_id bid,
						first_name fn,last_name ln,dob,gender,ba.BatchYear batch,
						entry,r.regulation_name rn,r.regulation_id rid,
						status,ba.BatchCode batch_id 
						FROM student_details s
						join branch b
						on b.branch_id=s.branch_id
						join batches ba
						on ba.BatchCode=s.batch
						join regulation r
						on r.regulation_id=s.regulation_id
						join programme p
						on p.programme_id=b.programme_id
						where register_no='".$regno."'";
	$result=mysqli_query($conn,$stueditsql);
	if( $result== TRUE){ 
		$response="<table border='0' width='100%'>";
		while( $row = mysqli_fetch_array($result) ){
			$response .= "<tr>
							<td>
								<label><b>Register Number</b></label>
								<input class='form-control' value=" . $row['register_no']. " name='regno' id='regno' readonly>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>First Name</b></label>
								<input class='form-control' value='" . $row['fn']. "' name='fn' id='fn'>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Last Name</b></label>
								<input class='form-control' value='" . $row['ln']. "' name='ln' id='ln'>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Gender</b></label>
								<select class='form-control' name='gender' id='gender' >
								<option value='" . $row['gender']. "'>" . $row['gender']. "</option>";
								foreach ($gender as $temp){
									if($temp != $row['gender']){
										$response.="<option value='$temp'>$temp</option>";
									}
								}
								$response.="</select>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Date of Birth</b></label>
								<input type='date' class='form-control' value=" . $row['dob']. " name='dob' id='dob'>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Degree</b></label>
								<input class='form-control' value='" . $row['p']. "' name='degree' id='degree'>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Branch</b></label>
								<input class='form-control' value='" . $row['b']. "' name='branch' id='branch'>
								<input class='form-control' type='hidden' value='" . $row['bid']. "' name='branch_id' id='branch_id'>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Batch</b></label>
								<input class='form-control' value=" . $row['batch']. " name='batch' id='batch'>
								<input class='form-control' type='hidden' value=" . $row['batch_id']. " name='batch_id' id='batch_id'>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Entry</b></label>
								<select class='form-control' name='entry' id='entry'>
								<option value='" . $row['entry']. "'>" . $row['entry']. "</option>";
								foreach ($entry as $temp){
									if($temp != $row['entry']){
										$response.="<option value='$temp'>$temp</option>";
									}
								}
								$response.="</select>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Regulation</b></label>
								<input class='form-control' value=" . $row['rn']. " name='regulation' id='regulation'>
								<input class='form-control' type='hidden' value='" . $row['rid']. "' name='reg_id' id='reg_id'>
							</td>
						</tr>
						<tr>
							<td>
								<label><b>Status</b></label>
								<select class='form-control' name='status' id='status'>
								<option value='" . $row['status']. "'>" . $row['status']. "</option>";
								foreach ($status as $temp){
									if($temp != $row['status']){
										$response.="<option value='$temp'>$temp</option>";
									}
								}
								$response.="</select>
							</td>
						</tr>";

			
		}
		$response .= "</table>";
		echo $response;
	}
	$conn->close();
?>
