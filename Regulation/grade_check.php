<?php
	include "../assets/db/config.php";
	$arid=trim($_POST['ide']);
	$response='<p>Delete Grade ID ';
	$response.=$arid;
	$response.=' for the Regulation ';
	$confirm=0;
	$delchecksql = "select regulation_name rname, g.regulation_id rid 
					from grade g
					join regulation r
					on g.regulation_id= r.regulation_id
					where grade_id=$arid";
	
	$delcheckexe =mysqli_query($conn,$delchecksql);
	while($delcheckres = mysqli_fetch_array($delcheckexe))
	{
		$response.=$delcheckres['rname'];
		$rid=$delcheckres['rid'];
	}
	$response.='?</p>';
	$response.='<input class="form-control" type="hidden" name="ide" id="ide" value="' . $arid . '">';
	$response.='<input class="form-control" type="hidden" name="rid" id="rid" value="' . $rid . '">';
	echo $response;
?>
