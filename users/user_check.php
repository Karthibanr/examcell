<?php
	include "../assets/db/config.php";
	$uid  = trim($_POST['id']);
	$response='<p>Delete User ';
	$delchecksql = "select user_name un from login where user_id=$uid;";
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['un'];
	}
	$response.=' ?</p>';
	$response.='<input class="form-control" type="hidden" name="id" id="id" value="' . $uid . '">';
	echo $response;
?>