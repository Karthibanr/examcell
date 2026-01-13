<?php
	include "../assets/db/config.php";

	if(isset($_POST['rid'])) 
	{   
		$regulation_id=trim($_POST['rid']);
		$course_type = trim($_POST['ct']);
		$lab_int = trim($_POST['labint']);
		$theo_int = trim($_POST['theint']);
		$lab_ext = trim($_POST['labext']);
		$theo_ext = trim($_POST['theext']);
		$pass = trim($_POST['pass']);
		 $sql="insert into embedded_split (`regulation_id`, `course_type`, `internal_lab`, 
				`internal_theory`, `external_lab`, `external_theory`,`pass`)  values 
				('$regulation_id','$course_type','$lab_int','$theo_int',
				'$lab_ext','$theo_ext','$pass')";
		if (mysqli_query($conn, $sql)) 
		{
			echo '<script type="text/javascript">';
			echo ' alert("Details for Embeddeded subject added for Regulation successfully")';  //not showing an alert box.
			echo '</script>';
			header("Refresh:0; url=reg_manage.php?rid=".$regulation_id);
		} 
		else 
		{
			echo "Error: " . $sql . "<br>" . mysqli_error($conn);
		}
	}
?>



