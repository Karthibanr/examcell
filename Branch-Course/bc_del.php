<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	$val  =explode(',',trim($_POST['ide']));
	$response='';
	$response.='<script>
				let isExecuted=confirm("Do you want delete the Branch-course mapping for the course id:'.$val[0].'?");
				if(isExecuted){	';
					$sql = "DELETE FROM branch_course where course_id='$val[0]' and branch_id=$val[1] and batch_code=$val[2];";
					if(mysqli_query($conn,$sql)){
						$response.='alert("Record deleted sucessfully");';
					}
					else{
						$response.='alert("Unable to delete the record");';
					}
	
				$response.='}</script>';
	echo $response;
	$conn->close();
?>