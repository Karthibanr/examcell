<?php
	include "../assets/db/config.php";
	$rid=trim($_POST['ide']);
	$courseType=trim($_POST['ct']);
	$response='<p>Delete Embedded Category ';
	$response.=$courseType;
	$response.=' for the Regulation ';
	$confirm=0;
	$delchecksql = "select distinct regulation_name rname
					from regulation
					where regulation_id=$rid";
	
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['rname'];
	}
	$response.=' ?</p>';
	$response.='<input class="form-control" type="hidden" name="ct" id="ct" value="' . $courseType . '">';
	$response.='<input class="form-control" type="hidden" name="id" id="id" value="' . $rid . '">';
	echo $response;
?>
