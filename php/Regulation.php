<?php
	include "../assets/db/config.php";
	$regulationsql="select distinct regulation_id rid,regulation_name rn from regulation;";
	$result=mysqli_query($conn,$regulationsql);
	$response='';
	if($result->num_rows!=0){
		$response.="<select class='form-control' name='rid' id='rid'>";
		$response.="<option selected disabled hidden>Select Regulation</option>";
		while($row=mysqli_fetch_array($result)){
			$response.="<option value=".$row['rid'].">".$row['rn']."</option>";
		}
		$response.="</select>";
	}
	//$conn->close();
	echo $response;
?>