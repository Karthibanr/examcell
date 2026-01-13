<?php
	include "../assets/db/config.php";
	$deg_id=trim($_POST['id']);
	$response='<p>Delete Degree ';
	$delchecksql = "SELECT programme_name pn FROM programme where programme_id=$deg_id;";
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['pn'];
	}
	$response.=' ?</p>';
	$response.='<input class="form-control" type="hidden" name="id" id="id" value="' . $deg_id . '">';
	echo $response;
?>
