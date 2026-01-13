<?php
	include "../assets/db/config.php";
	$sess=$_GET['sess'];
	$date=$_GET['start_date'];
	$sub=$_GET['sub'];
	$sql="update exam_registration set date='$date', sess='$sess' where course_id='$sub';";
	$result=mysqli_query($conn,$sql);
?>				