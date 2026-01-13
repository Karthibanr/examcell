<?php 
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$output="";
	$sql="select distinct(course_id) c from dummy_number where assessment_id='$ass';";
	$result=mysqli_query($conn,$sql);
	while($ans=mysqli_fetch_array($result)){
		$output.="<option value=".$ans['c'].">";
	}
	echo $output;
?>