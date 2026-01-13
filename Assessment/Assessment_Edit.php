<?php
	include "../assets/db/config.php";
	$assid  = trim($_POST['id']);
	$sql = "select * from assessment where assessment_id='".$assid."'";
	$result=$conn->query($sql);
	if( $result== TRUE)
	{ 
		$response="<table border='0' width='100%'>";
		while( $row = mysqli_fetch_array($result) ){
			$assid = $row['assessment_id'];
			$assname = $row['assessment_name'];
			$status = $row['status'];
			$response .= "<tr>";
			$response .= "<label><b>Assessment Id</b></label> <input type='text' class='form-control'  name='aid' id='aid' value=".$assid." readonly='readonly'></br>";
			$response .= "</tr>";
			$response .= "<tr>";
			$response .= "<label><b>Assessment Name  </b></label> <input type='text' class='form-control' name='aname' id='aname' value='".$assname."'></br>";
			$response .= "</tr>";
			$response .= "<tr>";
			$response .= '<label>
							<b>Status  </b>
							</label>
							<select class="form-control" name="status" id="status" required >
								<option value="Active">Active</option>
								<option value="Expired">Expired</option>
							</select>
							</br>';
			$response .= "</tr>";
			$response .= "<tr>";
			$response .= "</tr>";
		}
		$response .= "</table>";
		echo $response;
	}
	$conn->close();
?>