<?php
	include "../assets/db/config.php";
	require_once('../TCPDF-main/tcpdf.php');  
	
	$obj_pdf = new TCPDF('l', 'mm', 'A3', true, 'UTF-8', false);
	$obj_pdf->setEqualColumns(1, 1000);
	$obj_pdf->SetCreator(PDF_CREATOR);	
	$obj_pdf->SetPrintHeader(false);	 
	$obj_pdf->SetPrintFooter(false);
	$obj_pdf->SetTitle("Transcript Preview");  
	$obj_pdf->SetFont('helvetica', 'B', 6);
	$obj_pdf->SetAutoPageBreak(TRUE, 0);
	

	$output='';
	$batch=$_POST['batch'];
	$dept=$_POST['branch'];
	//$issue_date=$_POST['issue_date'];
	//$note=$_POST['note'];
	$sno=1;
	//Eligible students registerNumber 
	$degreesql="select distinct (register_no) regno,BatchYear byear,batch,sd.branch_id,
	upper(concat(first_name,concat(' ',last_name))) fn,
	upper(concat(p.programme_name,concat(' - ',b.branch_name))) pb,
	p.programme_name pname,
	upper(sd.gender) g,sd.aadhaar_no ano,DATE_FORMAT(sd.dob,'%d-%m-%Y') dob,sd.photo,
	right(r.regulation_name,4) regul,
	r.regulation_id rid,ba.batchyear year,
	sd.status st
	from student_details sd
	join batches ba
	on ba.BatchCode=sd.batch
	join regulation r
	on r.regulation_id=sd.regulation_id
	join branch b
	on b.branch_id=sd.branch_id
	join programme p
	on p.programme_id=b.programme_id
	where sd.branch_id='$dept' and sd.batch ='$batch'
	order by register_no;";
	$degreeexe=mysqli_query($conn,$degreesql);
	while($degreeres = mysqli_fetch_array($degreeexe))
	{
		$obj_pdf->AddPage();
		$output='';
			//Check if data available in consolidated
			$conssql='select * from consolidated where register_no="'.$degreeres["regno"].'";';
			$consqlexe=mysqli_query($conn,$conssql);
			if(mysqli_num_rows($consqlexe)>0)
			{
				$output.='<table border="0" cellpadding="4" align="center"  style="color:black;">
							<tr>
								<td style="width:90%" colspan="3"></td>
								<td style="width:10%" rowspan="6"><img style="align: center;" src= "../Photos/'.$degreeres["photo"].'" width="90" height="100"/></td>
							</tr>
							<tr>
								<td style="width:60%" align="center" ></td>
								<td style="width:30%"></td>							
							</tr>';
							
				$output.='<tr>
								<td style="width:60%"></td>
								<td style="width:30%" align="center"></td>
							</tr>
							<tr>
								<td style="width:60%" align="center" ></td>
								<td style="width:30%" align="center"></td>
							</tr>
							<tr>
								<td style="width:39%" align="center" ></td>
								<td style="width:21%" align="left" ><h1>'.$degreeres["pname"].'</h1></td>
								<td style="width:30%" align="center"></td>
							</tr>';
							
						$output.='<tr>
									<td style="width:60%" align="center" ></td>
									<td style="width:17%" align="center"></td>
									<td style="width:13%" align="left"><h3></h3></td>
								</tr>';

				
				$output.='</table>';
				
				
				// To get the last appearance of the student
				$apprsql="select upper(assessment_name) aname FROM assessment 
								where assessment_order= 
								(select max(a.assessment_order) from assessment a 
								join consolidated c on c.assessment_id = a.assessment_id 
								where register_no='".$degreeres['regno']."');";
				$apprexe=mysqli_query($conn,$apprsql);
				$apprres=mysqli_fetch_row($apprexe);
				$output.='<table border="0" cellpadding="4" align="center" style="color:black;">
				<tr>
					<td style="width:15%"></td>
					<td style="width:30%" align="left"><h3>'.$degreeres["fn"].'</h3></td>
					<td style="width:15%"></td>
					<td style="width:10%" align="left"><h3>'.$degreeres["regno"].'</h3></td>
					<td style="width:20%"></td>
					<td style="width:10%" align="left"><h3>'.$degreeres["year"].'</h3></td>
				</tr>
				<tr>
					<td style="width:15%"></td>
					<td style="width:30%" align="left"><h3>'.$degreeres["pb"].'</h3></td>
					<td style="width:15%"></td>
					<td style="width:10%" align="left"><h3>'.$degreeres["dob"].'</h3></td>
					<td style="width:20%"></td>
					<td style="width:10%" align="left"><h3>'.$degreeres["regul"].'</h3></td>
				</tr>
				</table>';
				
				$output.='<table border="0" cellpadding="4" align="center" style=" color:red;">
				<tr align="center">
					<th style="width:3%"></th>
					<th style="width:8%"></th>
					<th style="width:24%"></th>
					<th style="width:3%"></th>
					<th style="width:3%"></th>
					<th style="width:3%"></th>
					<th style="width:5%"></th>
					<th style="width:2%"></th>
					<th style="width:3%"></th>
					<th style="width:8%"></th>
					<th style="width:24%"></th>
					<th style="width:3%"></th>
					<th style="width:3%"></th>
					<th style="width:3%"></th>
					<th style="width:5%"></th>
				</tr>';
				
				$output.='</table>';
				$obj_pdf->writeHTML($output);
				$output='';

				//Set EqualColumns to 3
				$obj_pdf->resetColumns();		
				$obj_pdf->setEqualColumns(3, 333);
				$regarray=array();
				$batcharray=array();
				array_push($batcharray,$batch);
				array_push($regarray,$degreeres["regno"]);
				// Get the batch and old_regNum for debarred students 
				$output.='<table border="0" cellpadding="2" style="color:black;">';
				$countEntry=0;
				$totalCredits=$earnedPoints=0;
				$debarBatchsql='SELECT batch,register_no nreg FROM student_details
								where Old_New_regno = "'.$degreeres["regno"].'" 
								and status like "%debarred%";';
				$debarBatchexe=mysqli_query($conn,$debarBatchsql);
				if(mysqli_num_rows($debarBatchexe)>0)
				{
					while($debarBatchres=mysqli_fetch_array($debarBatchexe))
					{
						array_push($regarray,$debarBatchres['nreg']);
						array_push($batcharray,$debarBatchres['batch']);
					}
				}

				//Sem-wise marks for regular and debarred students (included in selected batch)
				$subsql='SELECT upper(c.`course_id`) course_id,bc.semester_no sem,
							upper(c.course_name) course_name,
							c.credits,upper(g.grade_letter) grade_letter,g.grade_value,
							upper(a.assessment_name) assessment_name,
							upper(g.result) res
							from `consolidated` co 
							join grade g on co.grade_id=g.grade_id 
							join branch_course bc on co.course_id=bc.course_id 
							join course c on c.course_id=bc.course_id 
							join assessment a on a.assessment_id=co.assessment_id 
							WHERE bc.batch_code in ('.implode(",",$batcharray).') and 
							bc.branch_id='.$degreeres["branch_id"].' and co.register_no in ('.implode(",",$regarray).')
							order by a.assessment_order,bc.semester_no,c.course_id; ';
				$subexe=mysqli_query($conn,$subsql);
				$assname='';
				while($subres=mysqli_fetch_array($subexe))
				{
					if($assname!=$subres["assessment_name"])
					{
						$assname=$subres["assessment_name"];
						
						$output.='<tr>
										<td colspan="7" align="center">
												<u>'.$assname.' SEMESTER EXAMINATIONS</u>
										</td>
									</tr>';
					}
					$countEntry++;
					$output.='<tr>
								<td style="width:5%" align="right">'.$subres["sem"].'</td>
								<td style="width:15%" align="center">'.$subres["course_id"].'</td>
								<td style="width:50%">'.$subres["course_name"].'</td>
								<td style="width:7%" align="center">'.$subres["credits"].'</td>
								<td style="width:5%" align="center">'.$subres["grade_letter"].'</td>
								<td style="width:7%" align="center">'.$subres["grade_value"].'</td>
								<td style="width:11%">'.$subres["res"].'</td>
							</tr>';

							// Check for Maximum subjects to be printed in each column 
							if($countEntry==43 or $countEntry==86)
							{
								for($i=1;$i<=5;$i++)
								{
									$output.='<tr>
									<td style="width:5%"> </td>
									<td style="width:15%"></td>
									<td style="width:50%"></td>
									<td style="width:7%"> </td>
									<td style="width:5%" ></td>
									<td style="width:7%" ></td>
									<td style="width:11%"></td>
								</tr>';
								}
								 $output.='<tr><td align="center" colspan="2"></td></tr>';
								 //$output.='<tr><td align="center" colspan="2">'.date("d-m-Y", strtotime($issue_date)).'</td></tr>';
								for($i=1;$i<=4;$i++)
								{
									$output.='<tr>
									<td style="width:5%"> </td>
									<td style="width:15%"></td>
									<td style="width:50%"></td>
									<td style="width:7%"> </td>
									<td style="width:5%" ></td>
									<td style="width:7%" ></td>
									<td style="width:11%"></td>
								</tr>';
								}
								$output.='<br>';
							}

							//Credit Calculation
							$totalCredits+=$subres["credits"];
							$earnedPoints+=$subres["credits"]*$subres["grade_value"];
				}
				
				
					 $output.='<tr>
									<td align="center" colspan="7">***End of Statement***</td>
								</tr>';
					$checksql='select register_no from final_assessment
								where register_no="'.$degreeres["regno"].'"';
					$checkexe=mysqli_query($conn,$checksql);
					$flag=0;
					$stmt='';
					if(mysqli_num_rows($checkexe)>0)
					{
						$flag=1;
						$stmt="YET TO COMPLETE THE PROGRAMME";
					}
					else 
					{
						if(stristr($degreeres["st"],"pass")==FALSE)
						{
							$stmt="YET TO COMPLETE THE PROGRAMME";
						}
					}						
					 $output.='<tr>
									<td align="center" colspan="7">'.$stmt.'</td>
								</tr>';
					$output.='</table>';				
				
		
				$obj_pdf->writeHTML($output);
				$output='';

				$obj_pdf->resetColumns();
				
				$obj_pdf->writeHTML($output);
				$obj_pdf->resetColumns();
				
				$output='';
		}
	}
		ob_end_clean();
		$filename=$batch.'_'.$dept.'_transcript_preview.pdf';
		$obj_pdf->Output($filename, 'I');
?>