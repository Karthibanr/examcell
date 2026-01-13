<?php
	include "../assets/db/config.php";
	if(isset($_POST['update'])){
		$ass=$_POST['ass'];
		$total=$_POST['total'];
		for($i=1;$i<=$total;$i++){
			if(isset($_POST['s_'.$i])){
			$sql="update condonation set status=1 where register_no =".$_POST['reg_'.$i]." and assessment_id=$ass;";
			mysqli_query($conn,$sql);
			}
			else{
				$sql="update condonation set status=0 where register_no =".$_POST['reg_'.$i]." and assessment_id=$ass;";
				mysqli_query($conn,$sql);
			}
		}
	}
?>				