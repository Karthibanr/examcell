<?php
	include "../assets/db/config.php";
	$assid=$_POST['aid'];
	$output='';
	$total=$theory=$practical=$embedded=0;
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
			$total=$ans["total_Regitered"];
			$theory=$ans["theory"];
			$practical=$ans["Practical"];
			$embedded=$ans["Embeded"];
		}
		
	}
	$output.='<tr><td colspan="5"><h4>Exam Registered Details</h4></td></tr>';
	$query="select register_no,er.course_id,count(*)  
				from exam_registration er 
				join course c 
				on c.course_id=er.course_id 
				where assessment_id='$assid' and type_of_course like 'emb%' 
				group by register_no,course_id having count(*) <2 ;";
	$execute=mysqli_query($conn,$query);
	$count=mysqli_num_rows($execute);
	$output.='<tr>
					<th>Total Registered</th>
					<th>Theory</th>
					<th>Practical</th>
					<th>Embedded-Regular</th>
					<th>Embedded-Arrear</th>
				</tr>';

			$output.='<tr>
							<td>'.($total+$count).'</td>
							<td>'.$theory.'</td>
							<td>'.$practical.'</td>
							<td>'.($embedded-$count).'</td>
							<td>'.($count*2).'</td>
						</tr>';
	


	$output.='<tr><td colspan="5"><h4>Exam Registered Details without duplication of arrear embedded</h4></td></tr>';
	
	$output.='<tr>
					<th colspan="2">Total Registered</th>
					<th>Theory</th>
					<th>Practical</th>
					<th>Embedded</th>
				</tr>';
	$output.='<tr>
				<td colspan="2">'.$total.'</td>
				<td>'.$theory.'</td>
				<td>'.$practical.'</td>
				<td>'.$embedded.'</td>
			</tr>';
	$output.='<tr><td colspan="5"><h4>Exam Registered Details  based on Batch and Branch</h4></td></tr>';
	$output.='<tr>
					<th>Batch</th>
					<th colspan="3">Department</th>
					<th>Exam Registered Count</th>
				</tr>';
	$sql="select batchyear batch,concat(sd.branch_id,concat('-',branch_name)) Department,count(*) Registered 
			from exam_registration er 
			join student_details sd 
			on sd.register_no = er.register_no 
			join batches b 
			on b.batchcode=sd.batch 
			join branch 
			on branch.branch_id=sd.branch_id  
			where assessment_id='".$assid."'
			group by batch,branch.branch_id 
			order by batch,branch.branch_id;";
			//echo $sql;
	$exe = mysqli_query ($conn, $sql);
	if($exe->num_rows>0){
		while($res = mysqli_fetch_array($exe)){
			$output.='<tr>
						<td>'.$res["batch"].'</td>
						<td colspan="3" style="text-align:left;">'.$res["Department"].'</td>
						<td>'.$res["Registered"].'</td>
						</tr>';
		}
	}
	echo $output;

	
?>