<?php
	include "../assets/db/config.php";
	$arid=trim($_POST['ide']);
	$response='<p>Update Current Sem for ';
	$checksql = "SELECT `BatchYear` year,current_sem cs 
				FROM `batches` where BatchCode=$arid";
	$checkexe =mysqli_query($conn,$checksql);
	while($checkres = mysqli_fetch_array($checkexe))
	{
		$response.=$checkres['year'];
		$response.=' '.$checkres['cs'];
		$response.=' to '.($checkres['cs']+1);
	}
	$response.='?</p>';
	$response.='<input class="form-control" type="hidden" name="ide" id="ide" value="' . $arid . '">';
	echo $response;
?>
