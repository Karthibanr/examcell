<?php
	include "../assets/db/config.php";
	$response='<select class="form-control" name="batch" id="batch" required >
	<option selected disabled hidden>Select Batches</option>';
	$sql = "SELECT BatchCode,BatchYear FROM batches";
	$result = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_array($result)) {
		$response.='<option value="'.$row['BatchCode'].'">'.$row['BatchYear'].'</option>';
	}
	$response.='</select>';									
	echo $response;
?>