<?php
include "../assets/db/config.php";

if(isset($_POST['attendance_id'])) 
{   
 $attendance_id = $_POST['attendance_id'];
 $regulation_id=$_POST['rid'];
 $mark = $_POST['atte_mark'];
 $start_range = $_POST['start'];
 $end_range = $_POST['end'];
 $sql="insert into attendance (`attendance_id`, `regulation_id`, 
		`attendance_mark`, `start`, `end`)  values 
		('$attendance_id','$regulation_id','$mark',
		'$start_range','$end_range')";
 if (mysqli_query($conn, $sql)) {
	echo '<script type="text/javascript">';
	echo ' alert("Attendance Details added for Regulation successfully")';  
	echo '</script>';
	header("Refresh:0; url=reg_manage.php?rid=".$regulation_id);
 } 
 else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}
?>



