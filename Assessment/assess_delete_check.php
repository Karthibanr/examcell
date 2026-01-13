<?php
	include "../assets/db/config.php";
	$arid=trim($_POST['id']);
	$response='<p>Delete Assessment ID ';
	$response.=$arid;
	
	$confirm=0;
	$delchecksql = "select assessment_name aname, assessment_id aid
					from assessment 
					where assessment_id='".$arid."'";
	
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['aname'];
		$rid=$delcheckres['aid'];
	}
	$response.='?</p>';
	
	$response.='<input class="form-control" type="hidden" name="aid" id="aid" value="' . $arid . '">';
	echo $response;
?>
