<?php
	include "../assets/db/config.php";
	if(isset($_POST['regid'])) 
	{   
	 $reg_id = $_POST['regid'];
	 $reg_name = $_POST['regname'];
	 $type_course = $_POST['typeCourse'];
	 $internal = $_POST['internal'];
	 $external = $_POST['external'];
	 $atte = $_POST['attendance'];
	 $assign = $_POST['assignment'];
	 $total_pass = $_POST['pass'];
	 $min_inte = $_POST['min_internal'];
	 $min_exte = $_POST['min_external'];
	 $max_attempts_int = $_POST['max_attempts_int'];
	 $total_credits = $_POST['total_credits'];
	 $sql="insert into regulation (`regulation_id`,`regulation_name`,`type_course`, 
			`internal`, `external`, `attendance`, `assignment`, `pass`, 
			`min_internal`,`min_external`, `max_attempts_int`, `total_credits`) 
			values 
			('$reg_id','$reg_name','$type_course','$internal',
			'$external','$atte','$assign','$total_pass','$min_inte','$min_exte',
			'$max_attempts_int','$total_credits')";
	if (mysqli_query($conn, $sql)) 
	{
		echo '<script type="text/javascript">';
		echo ' alert("New regulation added successfully")';  //not showing an alert box.
		echo '</script>';
		header("Refresh:0; url=index.php");
	} 
	else 
	{
		echo "Error: " . $sql . "<br>" . mysqli_error($conn);
	}
	}
?>



