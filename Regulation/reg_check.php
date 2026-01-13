<?php
	include "../assets/db/config.php";
	$rid=trim($_POST['ide']);
	$response='<p>Delete Regulation - ';
	$confirm=0;
	$delchecksql = "select regulation_name rname
					from regulation r
					where regulation_id=$rid";
	
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['rname'];
	}
	$response.='?</p>';
	$response.='<input class="form-control" type="hidden" name="rid" id="rid" value="' . $rid . '">';
	echo $response;
?>
