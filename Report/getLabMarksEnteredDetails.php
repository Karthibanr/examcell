<?php
	include "../assets/db/config.php";
	$assid=$_POST['aid'];
	$total=$present=$absent=0;
	$output='';
	// $output.='<table class="table table-hover progress-table text-center" border="1">';
	$query="select count(*) total, 
		sum(case when mark = -1 then 1 else 0 end) Absent,
		sum(case when mark > -1 then 1 else 0 end) Present
		from final_lab_marks 
		where assessment_id='$assid' ;";
	$execute=mysqli_query($conn,$query);
	if($execute->num_rows>0){
		while($ans=mysqli_fetch_array($execute)){
			$total=$ans["total"];
			$absent=$ans["Absent"];
			$present=$ans["Present"];
		}
		
	}
	
	$query="select * from 
				(
					select er.course_id, register_no 
					from exam_registration er 
					join course c 
					on er.course_id=c.course_id 
					where assessment_id='$assid' and type_of_course not like '%the%'
					) t1  
					except
					(
						select course_id,register_no from final_lab_marks where assessment_id='$assid'
					);";
	$execute=mysqli_query($conn,$query);
	$count=0;
	if($execute->num_rows>0){
		$count=$execute->num_rows;
	}

	$output.='<tr><td colspan="5"><h4>Lab Marks Entered Details</h4></td></tr>';
	$output.='<tr>
				<td colspan="2">Total Entries</td>
				<td colspan="1">Present</td>
				<td colspan="1">Absent</td>
				<td colspan="1">Marks not entered</td>
				</tr>';
	$output.='<tr>
				<td colspan="2">'.$total.'</td>
				<td colspan="1">'.$present.'</td>
				<td colspan="1">'.$absent.'</td>
				<td colspan="1">'.$count.'</td>
				</tr>';
	$query="select course_id from 
				(
					select er.course_id 
					from exam_registration er 
					join course c 
					on er.course_id=c.course_id 
					where assessment_id='$assid' and type_of_course not like '%the%'
					) t1  
					except
					(
						select course_id from final_lab_marks where assessment_id='$assid'
					);";
		$execute=mysqli_query($conn,$query);
		$result='';
		$count=0;
			if($execute->num_rows>0){
				while($ans=mysqli_fetch_array($execute)){
					$result.=$ans["course_id"].', ';
					$count++;
					if($count%5==0)
						$result.='<br/>';
				}
				$output.='<tr>
				<td> Subjects marks Not Entered details:</td>
							<td colspan="4"><h4>'.$result.'</h4></td>
							</tr>';
				
			}
	$output.='</table>';
	echo $output;

	
?>