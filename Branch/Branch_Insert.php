<?php
	include "../assets/db/config.php";
	$courseid = $_POST['branchid'];
	$prgid = $_POST['prgid'];
	$coursename = $_POST['branchname'];
	$sql="insert into `branch` values ('$courseid','$prgid','$coursename')";
	if (mysqli_query($conn, $sql)) {
?>
<script type="text/javascript">
   alert("Record Inserted Sucessfully");
   window.location.href = "index.php";
</script>
<?php
	} 
	else {
		echo "Error: " . $sql . "<br>" . mysqli_error($conn);
	}
	$conn->close();
?>