<?php
include "../assets/db/config.php";// Use connection variable as $conn
$programmeId= $_POST['pid'];
$programmename=$_POST['pname'];
$numofsem=$_POST['nos'];
$sql="UPDATE programme SET programme_id=".$programmeId.", programme_name='".$programmename."', no_of_Semester=".$numofsem." WHERE programme_id=".$programmeId;
if($conn->query($sql) == TRUE)
{ ?>
	<script type="text/javascript">
	alert("Record Updated Sucessfully");
	window.location.href = "index.php";
</script>
	<?php
}
else{?>
	<script type="text/javascript">
	alert("Unable to update record");
	window.location.href = "index.php";
</script>
	<?php 
}
$conn->close();
?>