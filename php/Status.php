<?php
	include "../assets/db/config.php";
	$response='<select class="form-control" name="status" id="status">
	<option selected disabled hidden>Select Status</option>';
	$sql = "SELECT distinct status from student_details;";
	$result = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_array($result)) {
		$response.='<option value="'.$row['status'].'">'.$row['status'].'</option>';
	}
	$response.='</select>';									
	echo $response;
?>