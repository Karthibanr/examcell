<?php
	include "../assets/db/config.php";
	$ass=$_GET['ass'];
	$exist_date=$_GET['exist_date'];
	$exist_sess=$_GET['exist_sess'];
	$response='';
	$check_exam="SELECT distinct(course_id) cid FROM `exam_registration` 
			where date='$exist_date' and sess='$exist_sess' and assessment_id='$ass'";
		
	$checkexamexe=mysqli_query($conn,$check_exam);
	if($checkexamexe->num_rows==0){
		$response='<input class="form-control" align= "center" style="color:red" value="No exams scheduled" width="100%" disabled/>';
	}
	else
	{
		$response.='<select id="sub" name="sub" class="form-control">
						<option selected disabled hidden value="1">All Subjects</option>';
		while($checkexamresult=mysqli_fetch_array($checkexamexe))
		{
			$response.='<option value="'.$checkexamresult["cid"].'">'.$checkexamresult["cid"].'</option>';
		}
		$response.='</select>';
	}
	echo $response;
?>				
