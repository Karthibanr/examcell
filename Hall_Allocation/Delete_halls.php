<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	$sql = "DELETE FROM hall WHERE HallNumber='" . $_GET["HallNumber"] . "'";
	if (mysqli_query($conn, $sql)) {
		echo "Record deleted successfully";
		header("Location: ../Hall_Allocation/index.php");
		
	} else {
		echo "Error deleting record: " . mysqli_error($conn);
	}
    
?>