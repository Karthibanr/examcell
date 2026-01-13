<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$total=$_POST['total'];
	$success=$failure=0;
	for($i=1;$i<=$total;$i++)
	{
		$sub_tot=$_POST['tot_'.$i];
		for($j=0;$j<$sub_tot;$j++)
		{
			if(isset($_POST['act_'.$i.'_'.$j]))
			{
				$reg=$_POST['reg_'.$i];
				$ci=$_POST['cid_'.$i.'_'.$j];
				$tc=$_POST['ctype_'.$i.'_'.$j];
				$sql="insert into exam_registration(register_no,course_id,
						type,assessment_id) values('$reg','$ci','$tc','$ass')";
				//echo $sql;
				if(mysqli_query($conn,$sql))
					$success++;
				else
					$failure++;
			}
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
						alert("Registration completed partially Success: '.$success.'Fail: '.$failure.'");
						window.location.href = "index.php";
			</script>';
	}
?>		
