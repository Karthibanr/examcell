<?php
	include "../assets/db/config.php";
	if(isset($_POST['regid'])) 
	{   
	 $reg_id = $_POST['regid'];
	 $reg_name = $_POST['regname'];
	 
	 $sql="insert into regulation (regulation_id,regulation_name,type_course) values 
			('$reg_id','$reg_name','Theory')";
	if (mysqli_query($conn, $sql)) 
	{
		echo '<script type="text/javascript">';
		echo ' alert("New regulation added successfully")';  //not showing an alert box.
		echo '</script>';
		header("Refresh:0; url=index.php");
	} 
	else 
	{
		echo "Error: " . $sql . "<br>" . mysqli_error($conn);
	}
	}
?>



