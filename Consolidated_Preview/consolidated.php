<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	//Degree Eligible List
	$output='';
	$output.='<h3 align="center">Consolidated List</h3>';
	
	$sno=1;
	//Eligible students registerNumber by comparing final_assessment table against passedout from student details to award degree
	$degreesql="select distinct (register_no) regno,BatchYear byear,batch,sd.branch_id,
		upper(concat(first_name,concat(' ',last_name))) fn,
		concat(p.programme_name,concat('-',b.branch_name)) pb,
		sd.gender g,sd.aadhaar_no ano,DATE_FORMAT(sd.dob,'%d-%m-%Y') dob,sd.photo,
		right(r.regulation_name,4) regul,
		r.regulation_id rid
		from student_details sd
		join batches ba
		on ba.BatchCode=sd.batch
		join regulation r
		on r.regulation_id=sd.regulation_id
		join branch b
		on b.branch_id=sd.branch_id
		join programme p
		on p.programme_id=b.programme_id
		where register_no in ((SELECT register_no FROM `student_details` 
		where status like '%passed%')
		except(select distinct(register_no) 
		from final_assessment where register_no in 
			(SELECT register_no FROM `student_details` where status like '%passed%')))
			and status like '%passed%' 
			order by register_no;";
	/*$degreesql = "select distinct (register_no) regno,BatchYear byear,batch,sd.branch_id,
		upper(concat(first_name,concat(' ',last_name))) fn,
		concat(p.programme_name,concat('-',b.branch_name)) pb,
		sd.gender g,sd.aadhaar_no ano,DATE_FORMAT(sd.dob,'%d-%m-%Y') dob,sd.photo,
		right(r.regulation_name,4) regul,
		r.regulation_id rid
		from student_details sd
		join batches ba
		on ba.BatchCode=sd.batch
		join regulation r
		on r.regulation_id=sd.regulation_id
		join branch b
		on b.branch_id=sd.branch_id
		join programme p
		on p.programme_id=b.programme_id
		where register_no in 
        (
            (SELECT register_no FROM `student_details` 
             where batch = 5
             except(
                 select distinct(register_no) 
                 from final_assessment where register_no in 
                 (SELECT register_no FROM `student_details` where batch=5) 
                 and result='fail')
             )
        ) and batch =5;";*/
	//$output.=$degreesql;
	$degreeexe=mysqli_query($conn,$degreesql);
	while($degreeres = mysqli_fetch_array($degreeexe))
		{
			$conssql='select * from consolidated where register_no="'.$degreeres["regno"].'";';
			//echo $conssql;
			$consqlexe=mysqli_query($conn,$conssql);
			if(mysqli_num_rows($consqlexe)>0)
			{
				$output.='<table id="subCount" class="table table-hover progress-table text-center">
				<tr>
					<th>Register Number</th>
					<th>Full Name</th>
					<th>Degree & Branch</th>
					<th>Regulation</th>
					<th>Batch</th>
					<th>Gender</th>
					<th>Date of Birth</th>
					<th>Photo</th>
				</tr>
				<tr>
					<td>'.$degreeres["regno"].'</td>
					<td>'.$degreeres["fn"].'</td>
					<td>'.$degreeres["pb"].'</td>
					<td>'.$degreeres["regul"].'</td>
					<td>'.$degreeres["byear"].'</td>
					<td>'.$degreeres["g"].'</td>
					<td>'.$degreeres["dob"].'</td>
					<td><img style="text-align: center;" src= "../Photos/'.$degreeres["photo"].'" width="50" height="60"/></td>
				</tr>
				<tr>
					<th>Sem</th>
					<th>Course Code</th>
					<th>Course Name</th>
					<th>Credit</th>
					<th>Grade</th>
					<th>Grade Value</th>
					<th>Year of Passing</th>
				</tr>';
				$totalCredits=$earnedPoints=0;
				// To get the details of debarred
				$debarBatchsql='SELECT batch,Old_New_regno nreg FROM student_details
								where register_no = "'.$degreeres["regno"].'" 
								and right(register_no,3) like "5__" and status like "%debarred%";';
				$debarBatchexe=mysqli_query($conn,$debarBatchsql);
				if(mysqli_num_rows($debarBatchexe)>0)
				{
					while($debarBatchres=mysqli_fetch_array($debarBatchexe))
					{
						$debarredsql='SELECT distinct c.`course_id`,bc.semester_no sem,c.course_name,
								c.credits,g.grade_letter,g.grade_value,
								a.assessment_name from `consolidated` co 
								join grade g on co.grade_id=g.grade_id 
								join branch_course bc on co.course_id=bc.course_id 
								join course c on c.course_id=bc.course_id 
								join assessment a on a.assessment_id=co.assessment_id 
								WHERE bc.batch_code='.$debarBatchres["batch"].' and 
								bc.branch_id='.$degreeres["branch_id"].' and 
								g.grade_value!=0 and co.register_no='.$debarBatchres["nreg"].'
								order by bc.semester_no,c.course_id;';
						$debarredexe=mysqli_query($conn,$debarredsql);
						while($debarredres=mysqli_fetch_array($debarredexe))
						{
							$output.='<tr>
								<td align="center">'.$debarredres["sem"].'</td>
								<td align="center">'.$debarredres["course_id"].'</td>
								<td colspan="2">'.$debarredres["course_name"].'</td>
								<td align="center">'.$debarredres["credits"].'</td>
								<td align="center">'.$debarredres["grade_letter"].'</td>
								<td align="center">'.$debarredres["grade_value"].'</td>
								<td align="center">'.$debarredres["assessment_name"].'</td>
							</tr>';
							$totalCredits+=$debarredres["credits"];
							$earnedPoints+=$debarredres["credits"]*$debarredres["grade_value"];
						}
					}
				}
				$subsql='SELECT distinct c.`course_id`,bc.semester_no sem,c.course_name,
							c.credits,g.grade_letter,g.grade_value,
							a.assessment_name from `consolidated` co 
							join grade g on co.grade_id=g.grade_id 
							join branch_course bc on co.course_id=bc.course_id 
							join course c on c.course_id=bc.course_id 
							join assessment a on a.assessment_id=co.assessment_id 
							WHERE bc.batch_code='.$degreeres["batch"].' and 
							bc.branch_id='.$degreeres["branch_id"].' and 
							g.grade_value!=0 and co.register_no='.$degreeres["regno"].'
							order by bc.semester_no,c.course_id; ';
				$subexe=mysqli_query($conn,$subsql);
				//$totalCredits=$earnedPoints=0;
				while($subres=mysqli_fetch_array($subexe)){
					$output.='<tr>
								<td>'.$subres["sem"].'</td>
								<td>'.$subres["course_id"].'</td>
								<td>'.$subres["course_name"].'</td>
								<td>'.$subres["credits"].'</td>
								<td>'.$subres["grade_letter"].'</td>
								<td>'.$subres["grade_value"].'</td>
								<td>'.$subres["assessment_name"].'</td>
							</tr>';
							$totalCredits+=$subres["credits"];
							$earnedPoints+=$subres["credits"]*$subres["grade_value"];
				}
				$output.='<tr>
							<td> Total Credit Points Earned: '.$totalCredits.'</td>
							<td> Total Grade Points Earned: '.$earnedPoints.'</td>
							<td> CGPA '.round(($earnedPoints/$totalCredits),2).'</td>
						</tr>
						<tr>
							<td> ** End of Statement**</td>
						</tr>';
				$output.='</table>';
			/*	
		//Calculating CGPA and attempt(No history or Not)
			$atptcgpasql="SELECT distinct c.register_no, 
						(CASE 
						when 
						(c.register_no,c.course_id) in 
							(SELECT c.register_no,c.course_id 
							FROM `consolidated` 
							group by c.register_no,c.course_id 
							having count(*)>1) 
							then 'YES'
							else 'NO' 
						END) attempt , 
						sum(g.grade_value),sum(co.credits),
						sum(co.credits* g.grade_value)/sum(co.credits) cgpa
						FROM `consolidated` c 
						join course co 
						on co.course_id=c.course_id 
						join grade g 
						on g.grade_id=c.grade_id
						where c.register_no ='$regnum'
						and g.grade_value!=0;";
			//$output.= $atptcgpasql;
			$atptcgpaexe=mysqli_query($conn,$atptcgpasql);
			while($atptcgpares=mysqli_fetch_array($atptcgpaexe))
			{
				$cgpa=round($atptcgpares["cgpa"],2);
				$atpt=$atptcgpares["attempt"];
				// Classification of CGPA
				if($cgpa!='')
				{
					// Class Classification based on regulation,attempt and CGPA
				$cgpasql="select deg_classification from degree_classification
							where regulation_id=$rid and attempts='$atpt' 
							and min_cgpa<=$cgpa and max_cgpa>$cgpa";
						//echo $cgpasql;
				$cgpaexe=mysqli_query($conn,$cgpasql);
				$cgpares=mysqli_fetch_row($cgpaexe);
				
				$output.='<td>'.$cgpa.'</td>';
				$output.='<td>'.$atpt.'</td>';
				$output.='<td>'.$cgpares[0].'</td>';
				
				}
				else{
				$output.='<td></td>';
				$output.='<td></td>';
				$output.='<td></td>';
			}
			}
			
			
			$output.='<td>'.$degreeres["g"].'</td>';
			$output.='<td>'.$degreeres["ano"].'</td>';
			$output.='<td>'.$degreeres["regul"].'</td></tr>';
			$sno++; */
		}
		}
	//$output.='</table>'; 
	echo $output;
?>