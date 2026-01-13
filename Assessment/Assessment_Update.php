<?php
	include "../assets/db/config.php";
	$aId= $_POST['aid'];
	$aname=$_POST['aname'];
	$status=$_POST['status'];
	$sql="UPDATE assessment SET Assessment_name='".$aname."', status='$status' WHERE assessment_id='".$aId."'";
	if($conn->query($sql) == TRUE){
?>
<script type="text/javascript">
	alert("Record Updated Sucessfully");
	window.location.href = "index.php";
</script>
<?php
	}
	else{
?>
<script type="text/javascript">
	alert("Unable to update record");
	window.location.href = "index.php";
</script>
<?php 
	}
	$conn->close();
?>