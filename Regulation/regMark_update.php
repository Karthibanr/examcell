<?php
	include "../assets/db/config.php";	

	$regid= $_POST['rid'];
	$regname=$_POST['rname'];
	$tc=$_POST['typeCourse'];
	$inte=$_POST['inte'];
	$exte=$_POST['exte'];
	$att = $_POST['att'];
	$assign = $_POST['assign'];
	$pass = $_POST['pass'];
	$min_inte = $_POST['min_inte'];
	$min_exte = $_POST['min_exte'];
	$max_att = $_POST['max_att'];
	$tot_credits = $_POST['tot_credits'];	
	$sql="UPDATE regulation SET regulation_id=".$regid.",
			 regulation_name='".$regname."', 
			 type_course='".$tc."',
			 internal='".$inte."',
			 external='".$exte."',
			 attendance='".$att."',
			 assignment='".$assign."',
			 pass='".$pass."',
			 min_internal='".$min_inte."',
			 min_external='".$min_exte."',
			 max_attempts_int='".$max_att."',
			 total_credits='".$tot_credits."'
			 WHERE regulation_id=".$regid." and 
			 type_course='".$tc."'";
	//echo $sql;
	
	if($conn->query($sql) == TRUE)
	{ 
	?>
	<script type="text/javascript">
	alert("Record Updated Sucessfully");
	window.location.href = "index.php";
	</script>
	<?php
	}
	else
	{
	?>
	<script type="text/javascript">
	alert("Unable to update record");
	window.location.href = "index.php";
	</script>
	<?php 
	}
	$conn->close();
?>