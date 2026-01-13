<?php
	include "../assets/db/config.php";
	$progrmmeId = $_POST['id'];
	$sql = "delete from programme where programme_id=$progrmmeId";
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