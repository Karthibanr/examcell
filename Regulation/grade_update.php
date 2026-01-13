<?php
	include "../assets/db/config.php";
	$grid= $_POST['gradeid'];
	$grid=trim($grid);
	$reid=$_POST['rid'];
	$reid=trim($reid);
	$grl=$_POST['glet'];
	$grl=trim($grl);
	$grv=$_POST['gval'];
	$grv=trim($grv);
	$start=$_POST['sran'];
	$start=trim($start);
	$end=$_POST['eran'];
	$end=trim($end);
	$sql="UPDATE grade SET grade_letter='".$grl."', 
			grade_value=".$grv.", start=".$start.", end=".$end. " 
			WHERE grade_id='".$grid."'";
	if($conn->query($sql) == TRUE)
	{ 
		echo '<script type="text/javascript">
			alert("Record Updated Sucessfully");
			window.location.href = "reg_manage.php?rid='.$reid.'";
			</script>';
	}
	else
	{
		echo '<script type="text/javascript">
			alert("Unable to update record");
			window.location.href = "reg_manage.php";
			</script>';
	}
	$conn->close();
?>