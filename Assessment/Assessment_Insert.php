<?php
	include "../assets/db/config.php";
	if(isset($_POST['assname'])){   
		$assname = $_POST['assname'];
		$assid = $_POST['assid'];
		$status = $_POST['status'];
		$sql="insert into `assessment`(assessment_id,assessment_name,status) 
				values ('$assid','$assname','$status')";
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
	}
	$conn->close();
?>