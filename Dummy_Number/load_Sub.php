<?php 
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$date=$_POST['start_date'];
	$sess=$_POST['sess'];
	$output="<option value='0'> Select Subject</option>";
	$sql="select distinct(course_id) c from exam_registration 
			where assessment_id='$ass' and date='$date' and sess='$sess';";
	$result=mysqli_query($conn,$sql);
	while($ans=mysqli_fetch_array($result)){
		$output.="<option>".$ans['c']."</option>";
	}
	echo $output;
?>