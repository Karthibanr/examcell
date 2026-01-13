<?php
	include "../assets/db/config.php";	

	$regid= $_POST['pid'];
	$regname=$_POST['pname'];
		
	$sql="UPDATE regulation SET regulation_id=".$regid.",
			 regulation_name='".$regname."' 
			  WHERE regulation_id=".$regid;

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