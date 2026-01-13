<?php
	include "../assets/db/config.php";
	$rid=$_POST['rid'];
	$sql = "delete from regulation where regulation_id='$rid';";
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