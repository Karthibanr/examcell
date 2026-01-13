<?php
	include "../assets/db/config.php";
	$sess=$_POST['sess'];
	$date=$_POST['start_date'];
	$sub=$_POST['sub'];
	$ass=$_POST['ass'];
	$sql="update exam_registration set date='$date', sess='$sess' 
			where course_id='$sub' 
			and assessment_id='$ass' and type not like 'prac%';";
	$result=mysqli_query($conn,$sql);
?>				