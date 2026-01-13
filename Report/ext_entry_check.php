<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$dept=$_POST['branch'];
	
	$output='';
	$output.='<table border="1" class="table table-hover progress-table text-center">
				<tr>
				<th>S.No</th>
				<th>Course Code</th>
				<th>Number of Students Registered</th>
				<th>Number of Students - Present</th>
				<th>Number of Students - Absent</th>
				<th>Count of Theory Entered</th>
				<th>Count of Lab  Entered</th>
				<th>Presentees mark Entered</th>
				<th>Total match (Yes/No)</th>
				<th>Missing Register Numbers</th>
				</tr>';
				
	$subsql='select distinct er.course_id cid,
			count(er.register_no) creg,
			upper(type_of_course) toc
			from exam_registration er  
			join course c
			on c.course_id=er.course_id
			where assessment_id= '.$ass.'
			group by er.course_id';
	$sno=0;	
	$subexe=mysqli_query($conn,$subsql);
	while($subres=mysqli_fetch_array($subexe)){
		$cid = $subres['cid'];
		$creg= $subres['creg'];
		$toc=  trim($subres['toc']);
		
			
		$countPresent=0;
		$countAbsent=0;
		$markCount=0;
		$labCount=0;
		$missingRegNum=array();
		$attsql ='select attendance att, count(attendance) c
					from external_att
					where course_id = "'.$cid.'" 
					and assessment_id ='.$ass.'
					group by attendance
					order by attendance';
		//echo $attsql;			
		$attexe= mysqli_query($conn,$attsql);
		while($attres=mysqli_fetch_array($attexe))
		{
			$att=$attres['att'];
			if($att == 1)
				$countPresent=$attres['c'] ;
			else if($att==0)
				$countAbsent=$attres['c'] ;
		}
		$markCountsql='select register_no reg, mark from dummy_number
						where course_id = "'.$cid.'" and
						assessment_id = '.$ass.';';
		$markexe= mysqli_query($conn,$markCountsql);
		while($markres=mysqli_fetch_array($markexe))
		{
			$mark=$markres['mark'];
			$regno =$markres['reg'];
			if($mark !=Null)
				$markCount++;
			else
				array_push($missingRegNum,$regno);
		}
		$sno++;
		
		$labsql='select register_no reg from exam_registration  er
					join course c
					on c.course_id=er.course_id
									where er.course_id = "'.$cid.'" and
									assessment_id = '.$ass.' and
									(type_of_course like "%pract%" or 
									type_of_course like "%proj%")
					except 
					(select register_no from final_lab_marks fa
					join course c
					on c.course_id=fa.course_id
									where fa.course_id = "'.$cid.'" and
									assessment_id = '.$ass.' and
									(type_of_course like "%pract%" or 
									type_of_course like "%proj%"));';
		$labexe=mysqli_query($conn,$labsql);
		$labMiss=0;
		while($labres=mysqli_fetch_array($labexe))
		{
			$regno =$labres['reg'];
			array_push($missingRegNum,$regno);
			$labMiss++;
		}
		if($toc!= "THEORY")
		{
		$labCount=$creg-$labMiss;
		}
		$output.= '<tr>
					<td>'.$sno.'</td>
					<td>'.$cid.'</td>
					<td>'.$creg.'</td>
					<td>'.$countPresent.'</td>
					<td>'.$countAbsent.'</td>
					<td>'.$markCount.'</td>
					<td>'.$labCount.'</td>';
				
				if($countPresent == $markCount)
				{
					$output.='<td>Yes</td>';
				}
				else
				{
					$output.='<td style="background-color:red;">No</td>';
				}
				if($creg == ($countPresent + $countAbsent +$labCount))
				{
					$output.='<td>Yes</td>';
				}
				else
				{
					$output.='<td style="background-color:red;">No</td>';
				}
				$val='';
				if(count($missingRegNum) == 0)
					$val='-';
				else{
				//$output1='<table border="1">';
				foreach($missingRegNum as $value)
				{
					
					$val.=$value.'<br>';
				}
				}
		$output.='<td>'.$val.'</td></tr>';
	//print_r (implode(",",$missingRegNum));	
	}
	$output.='</table>';
	echo $output;
	

 ?>