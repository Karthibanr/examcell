<?php
	include "../assets/db/config.php";
	$course_id=trim($_POST['id']);
	$sql = "DELETE FROM course where course_id='$course_id';";
	if(mysqli_query($conn,$sql))
	{
		echo '<script type="text/javascript">
			alert("Record Deleted Sucessfully");
			window.location.href = "index.php";
			</script>';
	}
	else{
		echo '<script type="text/javascript">
			alert("Unable to delete record");
			window.location.href = "index.php";
			</script>';
	}
	$conn->close();
?>