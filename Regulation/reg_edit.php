<?php
	include "../assets/db/config.php";
	$reguid  = $_POST['id'];
	$sql = "select * from regulation where regulation_id=".$reguid;
	$result=$conn->query($sql);
	if($result== TRUE)
	{ 
		$response="<table border='0' width='100%'>";
		while( $row = mysqli_fetch_array($result) ){											
			 $ri = $row['regulation_id'];
			 $rn = $row['regulation_name'];
			 
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Regulation id</b></label> <input type='text' class='form-control'  name='pid' id='pid' value=".$ri." readonly></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Regulation name  </b></label> <input type='text' class='form-control' name='pname' id='pname' value=".$rn." ></br>";
			 $response .= "</tr>";

			 
		}
		$response .= "</table>";
		echo $response;
		exit;
	}
	$conn->close();
?>