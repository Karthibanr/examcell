<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	//$batch=$_POST['batch'];
	$sub=$_POST['sub'];
	$total=$_POST['total'];
	$query="insert into final_lab_marks values";
	$values="";
	$success=0;
	for($i=1;$i<=$total;$i++){
		$mark=trim($_POST['mark_'.$i]);
		$reg=trim($_POST['rego_'.$i]);
		if($mark!=null){
		if(empty($values))
			$values.='("'.$reg.'","'.$sub.'","'.$mark.'","'.$ass.'")';
		else
			$values.=',("'.$reg.'","'.$sub.'","'.$mark.'","'.$ass.'")';
		$success++;
	}
	}
	$sql=$query.$values;
	//echo $sql;
	mysqli_query($conn,$sql);
	//$success=mysqli_affected_rows($conn);
	//$fail=$total-$success;	
	
	echo "<script>
				alert('Success: ".$success."');
				window.location.href = 'index.php';
			</script>";
?>