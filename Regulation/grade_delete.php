<?php
	include "../assets/db/config.php";
	$grid=trim($_POST['ide']);
	$reid=$_POST['rid'];
	$sql="delete from grade where grade_id=$grid";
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