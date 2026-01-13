<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	if(isset($_GET['save']))
	{
		 $HallNumber = $_GET['hallNumber'];
		 $HallName = $_GET['hallName'];
		 $row = $_GET['rows'];
		 $col = $_GET['columns'];
		 $seatCapacity = $_GET['seatCapacity'];
		 $sql = "INSERT INTO hall (HallNumber,HallName,`row`,`col`,seatCapacity) VALUES ('$HallNumber','$HallName','$row','$col','$seatCapacity')";
		 if (mysqli_query($conn, $sql)) {
			echo "New record Inserted!";
			header("Location: ../Hall_Allocation/index.php");
		 }   
	}     
?>
