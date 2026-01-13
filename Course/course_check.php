<?php
	include "../assets/db/config.php";
	$id  = trim($_POST['id']);
	$response='<p>Delete Course ';
	$delchecksql = "SELECT course_name cn FROM course where course_id=$id;";
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['cn'];
	}
	$response.=' ?</p>';
	$response.='<input class="form-control" type="hidden" name="id" id="id" value="' . $id . '">';
	echo $response;
?>