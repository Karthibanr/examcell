<?php
	include "../assets/db/config.php";

	if(isset($_POST['grade_id'])) 
	{   
		 $grade_id = $_POST['grade_id'];
		 $regulation_id=$_POST['rid'];
		 $grade_letter = $_POST['grade_letter'];
		 $grade_value = $_POST['grade_val'];
		 $start_range = $_POST['start'];
		 $end_range = $_POST['end'];
		 $sql="insert into grade (`grade_id`, `regulation_id`, `grade_letter`, 
				`grade_value`, `start`, `end`)  values 
				('$grade_id','$regulation_id','$grade_letter','$grade_value',
				'$start_range','$end_range')";
		if (mysqli_query($conn, $sql)) 
		{
			echo '<script type="text/javascript">';
			echo ' alert("Grade added for Regulation successfully")';  //not showing an alert box.
			echo '</script>';
			header("Refresh:0; url=reg_manage.php?rid=".$regulation_id);
		} 
		else 
		{
			echo "Error: " . $sql . "<br>" . mysqli_error($conn);
		}
	}
?>



