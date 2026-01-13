<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$total=$_POST['total'];
	$success=0;
	for($i=1;$i<=$total;$i++){
		if(isset($_POST['act_'.$i])){
			$reg=$_POST['reg_'.$i];
			$ci=$_POST['cid_'.$i];
			$sql="insert into exam_registration(register_no,course_id,
					assessment_id) values('$reg','$ci','$ass')";
			if(mysqli_query($conn,$sql))
				$success++;
			}
	}
	if($total == $success){
			 	 echo '<script>
						alert("Registrations completed Successfully");
						window.location.href = "index.php";
			</script>';
	}
	else{
		 	 echo '<script>
						alert("Registration completed partially Success: '.$success.'Fail: '.$total-$success.'");
						window.location.href = "index.php";
			</script>';
	}
?>		
