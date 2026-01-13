<?php
	include "../assets/db/config.php";
	$rid=trim($_POST['id']);
	$courseType=trim($_POST['ct']);
	$sql="delete from embedded_split where regulation_id=$rid and course_type='".$courseType."';";
			if(mysqli_query($conn,$sql))
			{
			echo '<script type="text/javascript">
				alert("Record Deleted Sucessfully");
				window.location.href = "reg_manage.php?rid='.$rid.'";
				</script>';
			}
			else{
				echo '<script type="text/javascript">
					alert("Unable to delete record");
					window.location.href = "reg_manage.php";
					</script>';
			}
	$conn->close();
?>