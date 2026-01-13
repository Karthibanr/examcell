<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$min=$_POST['min'];
	$max=$_POST['max'];
	$reg=array();
	if(isset($_POST['submit'])){
		$sql="select register_no,round(avg(Overall_Percentage)) op,assessment_id from internal_assessment  where assessment_id=$ass group by register_no,assessment_id
				having round(avg(Overall_Percentage)) between $min and $max;";
		$result=mysqli_query($conn,$sql);
		if($result->num_rows!=0){
			while($row=mysqli_fetch_array($result)){
				$sql1='select * from condonation where register_no='.$row["register_no"].' and assessment_id='.$row["assessment_id"].';' ;
				$result1=mysqli_query($conn,$sql1);		
				if($result1->num_rows !=0){
					while($row1=mysqli_fetch_array($result1)){
					if($row1['Overall_Percentage']!=$row['op']){
					$sqlUpdate='update condonation set Overall_Percentage ='.$row["op"].' where register_no='.$row["register_no"].' and assessment_id='.$row["assessment_id"].';' ;
					if(mysqli_query($conn,$sqlUpdate)){
							echo 'success';
						}
						else{
							echo 'update failed';
						}
					}
					}
				}	
				else{
					$sqlIns='insert into condonation (register_no,Overall_Percentage,assessment_id,status) values ('.$row["register_no"].','.$row["op"].','.$row["assessment_id"].',0);';
					//echo $sqlIns;
					if(mysqli_query($conn,$sqlIns)){
							echo 'success';
						}
						else{
							echo 'Insert failed';
						}
				}
				array_push($reg,$row["register_no"]);
				}
			$sqldel="delete from condonation where register_no not in (".implode(",",$reg).") and assessment_id=$ass";
			if(mysqli_query($conn,$sqldel)){
							echo 'success';
						}
						else{
							echo 'Insert failed';
						}
		}
		else{
			$sqldel="delete from condonation where assessment_id=$ass";
			if(mysqli_query($conn,$sqldel)){
							echo 'success';
						}
						else{
							echo 'Insert failed';
						}
				
		}

	}
?>				
