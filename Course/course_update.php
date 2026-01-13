<?php 
	include "../assets/db/config.php";// Use connection variable as $conn

$scode= $_POST['scode'];
$sn= $_POST['sn'];
$sc= $_POST['sc'];
$cp= $_POST['cp'];
$ct= $_POST['ct'];
$cm= $_POST['cm'];
$re= $_POST['re'];
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}		
$sql="UPDATE course SET course_name='".$sn."', credits='".$cp."', regulation_id='".$re."', type_of_course='".$ct."', mode_of_course='".$cm."', category='".$sc."' WHERE course_id='".$scode."'";
//echo $sql;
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
