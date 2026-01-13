<?php
	include "../assets/db/config.php";// Use connection variable as $conn
	if(isset($_POST['update'])){
		$regno=$_POST['regno'];
		$batch=$_POST['batch_id'];
		$branch_id=$_POST['branch_id'];
		$fn=$_POST['fn'];
		$ln=$_POST['ln'];
		$gender=$_POST['gender'];
		$dob=$_POST['dob'];
		$entry=$_POST['entry'];
		$regulation=$_POST['reg_id'];
		$status=$_POST['status'];
		$stuupdatesql="update student_details set batch='$batch',
							branch_id='$branch_id', first_name='$fn',
							last_name='$ln', gender='$gender', dob='$dob',
							entry='$entry', regulation_id='$regulation',
							status='$status' where register_no='$regno' ;";
							//echo $stuupdatesql;
		if(mysqli_query($conn,$stuupdatesql)){
			echo '<script>
					alert("Successfully updated");
					window.location.href="index.php";
				</script>';
		}
		else{
			echo '<script>
					alert("Update Failed");
					window.location.href="index.php";
				</script>';
		}
	}
?>