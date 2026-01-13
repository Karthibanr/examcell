<?php
	include "../assets/db/config.php";
	$bcode=trim($_POST['ide']);
	$sql="delete from batches where BatchCode=$bcode";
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