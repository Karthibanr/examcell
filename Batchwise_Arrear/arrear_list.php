<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	//Overall arrear list (course wise as well as department wise)
	$output='';
	$output.='<h3 align="center">OVERALL ARREAR LIST</h3>';
	$output.='<table id="subCount" class="table table-hover progress-table text-center">
				<tr><th>S.No</th>
				<th>Course ID</th>
				<th>Course Name</th>
				<th>Total count</th>
				<th>Department Name</th>
				<th>Register Number</th>
				<th>Student Name</th></tr>';
	$sno=1;
	$overallsql="SELECT fa.course_id cid,c.course_name cname,count(*) as c, 
					br.branch_id bid
					FROM `final_assessment` fa 
					join course c 
					on fa.course_id=c.course_id 
					join student_details sd 
					on fa.register_no=sd.register_no 
					join batches b 
					on sd.batch=b.BatchCode 
					join branch br 
					on sd.branch_id = br.branch_id 
					where assessment_id=$ass and result!='pass' and sd.batch=$batch
					group by fa.course_id 
					order by sd.branch_id";
	$overallexe=mysqli_query($conn,$overallsql);
	while($overallres = mysqli_fetch_array($overallexe))
	{
		$course_id=$overallres["cid"];
		$output.='<tr><td>'.$sno++.'</td>
					<td rowspan='.$overallres["c"].'>'.$course_id.'</td>
					<td rowspan='.$overallres["c"].'>'.$overallres["cname"].'</td>
					<td rowspan='.$overallres["c"].'>'.$overallres["c"].'</td>';
		$studsql="SELECT b.branch_name bn,b.branch_id bid,fa.register_no reg, 
					concat(sd.first_name,concat(' ',sd.last_name)) as fn
					FROM `final_assessment` fa 
					JOIN student_details sd 
					on sd.register_no=fa.register_no 
					join branch b 
					on b.branch_id=sd.branch_id 
					WHERE assessment_id='$ass' and result!='pass'
					and fa.course_id='$course_id'";
		$studexe=mysqli_query($conn,$studsql);
		$index=1;
		while($studres = mysqli_fetch_array($studexe))
		{
			if($index==1)
			{
					$output.='<td>'.$studres["bn"].'</td>
						<td>'.$studres["reg"].'</td>
						<td>'.$studres["fn"].'</td>';
			}
			else
			{
			$output.='<tr>';
			$output.='<td>'.$sno++.'</td>
					<td>'.$studres["bn"].'</td>
					<td>'.$studres["reg"].'</td>
					<td>'.$studres["fn"].'</td>';
			$output.='</tr>';
			}
			$index++;
		}
		$output.='</tr>';
	}
	$output.='</table>';
	
	echo $output;
?>