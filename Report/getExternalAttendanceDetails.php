<?php
	include "../assets/db/config.php";
	$assid=$_POST['aid'];
	$output='';
	$total=$theory=$practical=$embedded=0;
	$query="select register_no,er.course_id,count(*)  
				from exam_registration er 
				join course c 
				on c.course_id=er.course_id 
				where assessment_id='$assid' and type_of_course like 'emb%' 
				group by register_no,course_id having count(*) =2 ;";
	$execute=mysqli_query($conn,$query);
	$count=mysqli_num_rows($execute);

	$query="select count(*) total_Regitered,sum(case when type_of_course like 'the%' then 1 else 0 end) theory,
	sum( case when type_of_course like 'pra%' then 1 else 0 end) Practical,
	sum(case when type_of_course like 'emb%' then 1 else 0 end) Embeded  
	from exam_registration er 
	join course c 
	on c.course_id=er.course_id 
	where assessment_id='$assid' ;";
	$execute=mysqli_query($conn,$query);
	if($execute->num_rows>0){
		while($ans=mysqli_fetch_array($execute)){
			$theory=$ans["theory"];
			$embedded=$ans["Embeded"];
		}
		
	}

	$output.='<tr>
					<td colspan="3"><h4>Total Theory Exam Registered Details</h4></td>';

			$output.='<td colspan="2"><h4>'.($theory+$embedded-$count).'</h4> </td></tr>';
	$output.='<tr>
			<td colspan="2"><h4>Attendance Marked</h4></td>
			<td colspan="2"><h4>Present</h4></td>
			<td colspan="1"><h4>Absent</h4></td>
			</tr>';
	$sql="select count(*) total, 
				sum(case when attendance=0 then 1 else 0 end) absent,
				sum(case when attendance=1 then 1 else 0 end) present 
				from external_att ea 
				where assessment_id='$assid';";
			//echo $sql;
	$exe = mysqli_query ($conn, $sql);
	if($exe->num_rows>0){
		while($res = mysqli_fetch_array($exe)){
			$output.='<tr>
						<td colspan="2">'.$res["total"].'</td>
						<td colspan="2">'.$res["present"].'</td>
						<td colspan="1">'.$res["absent"].'</td>
						</tr>';
		}
	}

	$query="select course_id from 
				(
					select er.course_id 
					from exam_registration er 
					join course c 
					on er.course_id=c.course_id 
					where assessment_id='$assid' and type_of_course not like '%pra%'
					) t1  
					except
					(
						select course_id from external_att where assessment_id='$assid'
					);";
		$execute=mysqli_query($conn,$query);
		$result='';
		$count=0;
			if($execute->num_rows>0){
				while($ans=mysqli_fetch_array($execute)){
					$result.=$ans["course_id"].',';
					$count++;
					if($count%5==0)
						$result.='<br/>';
				}
				$output.='<tr>
				<td> Subjects - Attendance Not Entered details:</td>
							<td colspan="4"><h4>'.$result.'</h4></td>
							</tr>';
				
			}
			else{
				$output.='<tr>
				<td> Subjects- Attendance Not Entered details:</td>
							<td colspan="4"><h4>Attendance Entered for all subjects</h4></td>
							</tr>';
			}
		
	
	$output.='<tr><td colspan="5"><h4>Exam Registered Details  based on Batch and Branch</h4></td></tr>';
	$output.='<tr>
					<th>Batch</th>
					<th>Department</th>
					<th>Total</th>
					<th>Present</th>
					<th>Absent</th>
				</tr>';
	$sql="select batchyear,sd.branch_id,branch_name,count(*) total, 
				sum(case when attendance=0 then 1 else 0 end) absent,
				sum(case when attendance=1 then 1 else 0 end) present 
				from external_att ea 
				join student_details sd 
				on sd.register_no= ea.register_no 
				join batches b 
				on b.batchcode=sd.batch 
				join branch 
				on branch.branch_id=sd.branch_id 
				where assessment_id='$assid' 
				group by batch,sd.branch_id 
				order by batch,sd.branch_id;";
			//echo $sql;
	$exe = mysqli_query ($conn, $sql);
	if($exe->num_rows>0){
		while($res = mysqli_fetch_array($exe)){
			$output.='<tr>
						<td>'.$res["batchyear"].'</td>
						<td style="text-align:left;">'.$res["branch_id"].'-'.$res["branch_name"].'</td>
						<td>'.$res["total"].'</td>
						<td>'.$res["present"].'</td>
						<td>'.$res["absent"].'</td>
						</tr>';
		}
	}
	echo $output;

	
?>
