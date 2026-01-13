<?php
	include "../assets/db/config.php";

	$aid= $_POST['attendance_id'];
	$reid=$_POST['rid'];
	$mark=$_POST['atte_mark'];
	$start=$_POST['sran'];
	$end=$_POST['eran'];

	$sql="UPDATE attendance SET attendance_mark='".$mark."', 
			start=".$start.", end=".$end. " 
			WHERE attendance_id='".$aid."'";
	if($conn->query($sql) == TRUE)
	{ 
		echo '<script type="text/javascript">
			alert("Record Updated Sucessfully");
			window.location.href = "reg_manage.php?rid='.$reid.'";
			</script>';
		
	}
	else{
		echo '<script type="text/javascript">
			alert("Unable to update record");
			window.location.href = "reg_manage.php";
			</script>';
	}
	$conn->close();
?>