<?php
		
		if(!isset($_SESSION["name"]))
	{
		
			header("Location:../Login/login.html");
	}
	include "../assets/db/config.php";
	$response='';
	$response.= '<select class="form-control" name="ass" id="ass" required >
	<option selected disabled hidden>Select Assessment</option>';
	if($_SESSION["role"]=='admin'){
			$sql = "SELECT assessment_id,assessment_name FROM assessment ";
}
	else if($_SESSION["role"]=='Staff')
	{
		$sql = "SELECT assessment_id,assessment_name FROM assessment ";
	}
	else
	$sql = "SELECT assessment_id,assessment_name FROM assessment where status='Active'";
	$result = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_array($result)) {
		$response.='<option value="'.$row['assessment_id'].'">'.$row['assessment_name'].'</option>';
	}
	$response.= '</select>';
	echo $response;
?>