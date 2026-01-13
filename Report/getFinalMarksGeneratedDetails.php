<?php
	include "../assets/db/config.php";
	$assid=$_POST['aid'];
	$output='';
	$output1='';
	$batch=array();
	$output.='<tr><td colspan="5"><h4>Final Mark Generated Details</h4></td></tr>
				<tr><th></th>';
				$output1='<tr>
				<th> Registered</th>';
	$query="select batchyear,count(*) total from 
			(
				select distinct register_no,course_id,assessment_id 
				from exam_registration 
				where assessment_id='$assid') er 
				join student_details sd 
				on sd.register_no=er.register_no 
				join batches b 
				on b.batchcode=sd.batch 
				where assessment_id='$assid' 
				group by batch 
				order by batchyear;";
	$execute=mysqli_query($conn,$query);
	if($execute->num_rows>0){
		while($ans=mysqli_fetch_array($execute)){
			array_push($batch,$ans['batchyear']);
			$output.="<th>".$ans['batchyear']."</th>";
			$output1.="<td>".$ans['total']."</td>";
		}
		$output.="</tr>";
		$output1.="</tr>";
	}
	$output.=$output1;
	$output.="<tr><th> Generated</th>";
	$query="select batchyear,count(*) total 
			from final_assessment fa 
			join student_details sd 
			on sd.register_no=fa.register_no 
			join batches b 
			on b.batchcode=sd.batch 
			where assessment_id='$assid' 
			group by batch 
			order by batchyear;";
	$execute=mysqli_query($conn,$query);
	if($execute->num_rows>0){
		$index=0;
	while($ans=mysqli_fetch_array($execute)){
		while($batch[$index]!=$ans['batchyear']){
			$output.="<td>0</td>";
			$index++;
		}
		$output.="<td>".$ans['total']."</td>";
		$index++;
	}
	for($i=$index;$i<count($batch);$i++)
	$output.="<td>0</td>";
	$output.="</tr>";
	}

	echo $output;

	
?>