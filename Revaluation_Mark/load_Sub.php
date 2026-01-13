<?php
include "../assets/db/config.php";
$ass = $_POST['ass'];
$output = '';

$sql="select distinct(course_id) c from revaluation where assessment_id='$ass' and valuation=1;";
	echo $sql;
	$res=mysqli_query($conn,$sql);
	if($res->num_rows!=0)
	{
		$output.="<option selected disabled hidden>Select the subject</option>";
		while($result=mysqli_fetch_array($res))
		{
			$output.="<option value='".$result['c']."'>".$result['c']."</option>";
		}
	}
	echo $output;
?>
