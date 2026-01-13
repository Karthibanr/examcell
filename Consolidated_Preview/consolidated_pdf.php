<?php
	include "../assets/db/config.php";
	require_once('../TCPDF-main/tcpdf.php');  
	$obj_pdf = new TCPDF('p', 'mm', 'A4', true, 'UTF-8', false);
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetFont('dejavusans', '', 10);
	$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
	$obj_pdf->SetTitle("Consolidated List");  
	$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
	$obj_pdf->SetFont('times', '', 10); 
	$output='';
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	//Eligible List
	$output='';
	$sno=1;
	//Eligible students registerNumber by comparing final_assessment table against passedout from student details to award degree
	/*$degreesql="select distinct (register_no) regno,BatchYear byear,batch,sd.branch_id,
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
			order by register_no;";*/
	$degreesql = "select distinct (register_no) regno,BatchYear byear,batch,sd.branch_id,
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
             where batch = '$batch'
             except(
                 select distinct(register_no) 
                 from final_assessment where register_no in 
                 (SELECT register_no FROM `student_details` where batch='$batch') 
                 and result='fail')
             )
        ) and batch ='$batch';";
	//$output.=$degreesql;
	$degreeexe=mysqli_query($conn,$degreesql);
	while($degreeres = mysqli_fetch_array($degreeexe))
		{
			$conssql='select * from consolidated where register_no="'.$degreeres["regno"].'";';
			//echo $conssql;
			$consqlexe=mysqli_query($conn,$conssql);
			if(mysqli_num_rows($consqlexe)>0)
			{
				$output.='<table border="1" cellpadding="4" align="center">
				<tr>
					<th><b>Register Number</b></th>
					<th><b>Full Name</b></th>
					<th><b>Degree & Branch</b></th>
					<th><b>Regulation</b></th>
					<th><b>Batch</b></th>
					<th><b>Gender</b></th>
					<th><b>Date of Birth</b></th>
					<th><b>Photo</b></th>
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
				</table>
				<table cellpadding="4">
				<tr align="center">
					<th><b>Sem</b></th>
					<th><b>Course Code</b></th>
					<th colspan="2"><b>Course Name</b></th>
					<th><b>Credit</b></th>
					<th><b>Grade</b></th>
					<th><b>Grade Value</b></th>
					<th><b>Year of Passing</b></th>
				</tr>';
				$totalCredits=$earnedPoints=0;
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
				
				while($subres=mysqli_fetch_array($subexe)){
					$output.='<tr>
								<td align="center">'.$subres["sem"].'</td>
								<td align="center">'.$subres["course_id"].'</td>
								<td colspan="2">'.$subres["course_name"].'</td>
								<td align="center">'.$subres["credits"].'</td>
								<td align="center">'.$subres["grade_letter"].'</td>
								<td align="center">'.$subres["grade_value"].'</td>
								<td align="center">'.$subres["assessment_name"].'</td>
							</tr>';
							$totalCredits+=$subres["credits"];
							$earnedPoints+=$subres["credits"]*$subres["grade_value"];
				}
				$output.='<tr>
							<br><br>
							<td colspan="3"><b> Total Credit Points Earned: '.$totalCredits.'</b></td>
							<td colspan="3"><b> Total Grade Points Earned: '.$earnedPoints.'</b></td>
							<td align="right"><b> CGPA '.round(($earnedPoints/$totalCredits),2).'</b></td>
						</tr>
						<tr>
							<br><br>
							<td colspan="7" align="center"><b> ** End of Statement**</b></td>
						</tr>';
				$output.='</table>';
		$obj_pdf->AddPage();
        $obj_pdf->writeHTML($output);
		$output='';
		}
		}
		ob_end_clean();
		$filename='_consolidated.pdf';
		$obj_pdf->Output($filename, 'I');
?>
