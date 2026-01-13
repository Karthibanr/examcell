<?php
	include "../assets/db/config.php";
	$id  = trim($_POST['id']);
	$response='<p>Delete Branch ';
	$delchecksql = "select branch_name bn from branch where branch_id=$id;";
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['bn'];
	}
	$response.=' ?</p>';
	$response.='<input class="form-control" type="hidden" name="id" id="id" value="' . $id . '">';
	echo $response;
?>