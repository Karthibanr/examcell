<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	$ass=$_GET['ass'];
	$date=$_GET['start_date'];
	$sess=$_GET['sess'];
	$output="<option> Select Subject</option>";
	$sql="select distinct(course_id) c from exam_registration where assessment_id='$ass' and date='$date' and sess='$sess';";
	$result=mysqli_query($conn,$sql);
	while($ans=mysqli_fetch_array($result)){
		$output.="<option>".$ans['c']."</option>";
	}
	echo $output;
	//echo $sql;
?>