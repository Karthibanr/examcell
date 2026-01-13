<?php
include "../assets/db/config.php";// Use connection variable as $conn
$uid= $_POST['uid'];
$uname=$_POST['uname'];
$role=$_POST['nos'];

	
		
	$sql="UPDATE login SET role='".$role."' WHERE user_id='".$uid."'";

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