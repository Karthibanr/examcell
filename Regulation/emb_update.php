<?php
	include "../assets/db/config.php";
	$regulation_id=trim($_POST['rid']);
	$course_type = trim($_POST['ct']);
	$lab_int = trim($_POST['labint']);
	$theo_int = trim($_POST['theint']);
	$lab_ext = trim($_POST['labext']);
	$theo_ext = trim($_POST['theext']);
	$pass = trim($_POST['pass']);
	
	$sql="UPDATE embedded_split SET internal_lab='".$lab_int."', 
		internal_theory=".$theo_int.", external_lab=".$lab_ext.", 
		external_theory=".$theo_ext. ", pass=".$pass."
		WHERE regulation_id='".$regulation_id."' and course_type='".$course_type."'";

	if($conn->query($sql) == TRUE)
	{ 
		echo '<script type="text/javascript">
			alert("Record Updated Sucessfully");
			window.location.href = "reg_manage.php?rid='.$regulation_id.'";
			</script>';
	}
	else
	{
		echo '<script type="text/javascript">
			alert("Unable to update record");
			window.location.href = "reg_manage.php";
			</script>';
	}
	$conn->close();
?>