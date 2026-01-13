<?php
	include "../assets/db/config.php";								
	$response= '<select class="form-control" name="branch" id="branch" required >
	<option selected disabled hidden>Select Department</option>												 
	<option value="1">All Departments</option>';												 
	$sql = "SELECT concat(p.programme_name,concat('-',b.branch_name)) as prog,branch_id FROM branch b join programme p on p.programme_id=b.programme_id;";
	$result = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_array($result)) {
		$response.='<option value="'.$row['branch_id'].'">'.$row['prog'].'</option>';
	}
	$response.='</select>';
	echo $response;
?>