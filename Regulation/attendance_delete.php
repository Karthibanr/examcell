<?php
	include "../assets/db/config.php";
	$arid=trim($_POST['ide']);
	$reid=$_POST['rid'];
	$sql="delete from attendance where attendance_id=$arid";
			if(mysqli_query($conn,$sql))
			{
			echo '<script type="text/javascript">
				alert("Record Deleted Sucessfully");
				window.location.href = "reg_manage.php?rid='.$reid.'";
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