<?php
	include "../assets/db/config.php";
	$uid  = trim($_POST['id']);
	$sql="delete from login where user_id=$uid";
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
