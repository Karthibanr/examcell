<?php
	include "../assets/db/config.php";
	$arid=trim($_POST['ide']);
	$response='<p>Delete Batch ';
	$delchecksql = "SELECT `BatchYear` year FROM `batches` where BatchCode=$arid";
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['year'];
	}
	$response.='?</p>';
	$response.='<input class="form-control" type="hidden" name="ide" id="ide" value="' . $arid . '">';
	echo $response;
?>
