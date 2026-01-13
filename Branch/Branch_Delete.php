<?php
	include "../assets/db/config.php";
	$branchId  =$_POST['id'];
	$sql = "delete from branch where branch_id=".$branchId;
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
