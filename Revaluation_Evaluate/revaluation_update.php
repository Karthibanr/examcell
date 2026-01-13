<?php
include "../assets/db/config.php";
$reg=$_POST['reg'];
$ass = $_POST['ass'];
$success=0;
$failure=0;
$index=0;
if(isset($_POST['total']) and $_POST['total']!=0){
	$total=$_POST['total'];
	for($i=1;$i<=$total;$i++){
		if(isset($_POST['select_'.$i])){
			$course=$_POST['ci_'.$i];
			$internal=$_POST['in_'.$i];
			$updsql="update revaluation
						set valuation=1,n_internal=$internal 
						where register_no='$reg' and assessment_id='$ass' and course_id='$course';";
			mysqli_query($conn,$updsql);
			if(mysqli_affected_rows($conn)==1){
				$success++;
			}
			else{
				$failure++;
			}
		}
	}
		echo "<script>
				alert('Success:'+".$success."+'Failure:'+".$failure.");
				window.location.href = 'index.php';
				</script>";
}


?>
