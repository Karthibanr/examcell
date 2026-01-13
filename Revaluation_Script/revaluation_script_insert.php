<?php
include "../assets/db/config.php";
$reg=$_POST['reg'];
$ass = $_POST['ass'];
$index=0;
$success=0;
$failure=0;
if(isset($_POST['total']) and $_POST['total']!=0){
	$total=$_POST['total'];
	for($i=1;$i<=$total;$i++){
		if(isset($_POST['select_'.$i])){
			$course=$_POST['ci_'.$i];
			$internal=$_POST['in_'.$i];
			$external=$_POST['out_'.$i];
			$final=$_POST['tot_'.$i];
			$grade=$_POST['gi_'.$i];
			$inssql="insert into revaluation
						(register_no,course_id,A_internal,A_external,A_total,A_grade_id,assessment_id)
							values('$reg','$course','$internal','$external','$final','$grade','$ass');";
			if(mysqli_query($conn,$inssql)){
				$success++;
			}
			else{
				$failure++;
			}
		}
	}
	if($total==$success){
		echo "<script>
				alert('Data inserted successfully');
				window.location.href = 'index.php';
				</script>";
	}
	else{
		echo "<script>
				alert('Success:'+".$success."+'Failure:'+".$failure.");
				window.location.href = 'index.php';
				</script>";
	}
		

}


?>
