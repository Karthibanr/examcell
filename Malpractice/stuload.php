<?php
include "../assets/db/config.php";
$ass=$_POST['ass'];
$output='';
$stusql="select register_no rn,course_id cid from external_att 
			where malpractice='1' and assessment_id='$ass';";
	$stuexe=mysqli_query($conn,$stusql);
	if($stuexe->num_rows!=0)
	{

		while($stures=mysqli_fetch_array($stuexe))
		{
			$output.='<option value="'.$stures["rn"].'-'.$stures["cid"].'">'.$stures["rn"].'</option>';
		}
	}
	else
	{
		$output.='<option>No Students</option>';
	}
	echo $output;
	
?>