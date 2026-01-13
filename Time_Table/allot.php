<?php
	include "../assets/db/config.php";
	$sess=$_POST['sess'];
	$date=$_POST['start_date'];
	$sub=$_POST['sub'];
	$ass=$_POST['ass'];
	$sql="select t1.register_no from 
			(SELECT register_no FROM `exam_registration` 
			where course_id='$sub' and 
			assessment_id ='$ass') t1 
			join (select register_no from exam_registration where date='$date' 
			and sess='$sess' and assessment_id ='$ass')t2 
			on t1.register_no=t2.register_no";
	$result=mysqli_query($conn,$sql);
	if($result->num_rows==0)
		echo '<p align= "center" style="color:green">Click Allot to allocate '.$sub.' on '.$date.' '.$sess.'</p>';
	else
		echo '<p align= "center" style="color:red">Conflict - Select another date or session</p>';
?>				