<?php
	include "../assets/db/config.php";
	$assid=trim($_POST['aid']);
	$sql="delete from assessment where assessment_id=$assid";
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