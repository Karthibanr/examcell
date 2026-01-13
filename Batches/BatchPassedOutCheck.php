<?php
	include "../assets/db/config.php";
	$arid=trim($_POST['ide']);
	$response='<p>Update Status for ';
	$checksql = "SELECT `BatchYear` year 
				FROM `batches` where BatchCode=$arid";
	$checkexe =mysqli_query($conn,$checksql);
	while($checkres = mysqli_fetch_array($checkexe))
	{
		$response.=$checkres['year'];
		$response.=' Batch to Passed Out';
	}
	$response.='?</p>';
	$response.='<input class="form-control" type="hidden" name="ide" id="ide" value="' . $arid . '">';
	echo $response;
?>
