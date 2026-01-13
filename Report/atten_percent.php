<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$dept=$_POST['branch'];
	if (isset($_POST['save']))
	{
		
		require_once('../TCPDF-main/tcpdf.php'); 
		$obj_pdf = new TCPDF('l', 'mm', 'A3', true, 'UTF-8', false);
		$obj_pdf->SetCreator(PDF_CREATOR);  
		$obj_pdf->SetFont('dejavusans', '', 10);
		$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		$obj_pdf->SetTitle("Overall Attendance Percentage");  
		$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		$obj_pdf->SetFont('times', '', 8); 
		$output='';
		$obj_pdf->AddPage();
		$output.='<table border="1" cellpadding="3" >
					<tr>
						<td rowspan="2" align="center" style="width:4%">S.No</td>
						<td rowspan="2" align="center" style="width:100px">Register Number</td>';
		$subsql='SELECT distinct bc.course_id cid, c.course_name cname,
					trim(upper(type_of_course)) toc
					FROM batches b
					join branch_course bc
					on bc.batch_code=b.BatchCode
					join course c
					on c.course_id= bc.course_id
					WHERE bc.branch_id='.$dept.' and b.BatchCode='.$batch.' and 
					bc.semester_no=b.current_sem 
					order by bc.course_id';
		$subexe=mysqli_query($conn,$subsql);
		$subject=array();
		$toc=array();
		$sno=1;
		if(mysqli_num_rows($subexe)>0)
		{
			while($subres=mysqli_fetch_array($subexe))
			{
				array_push($subject,$subres['cid']);
				array_push($toc,$subres['toc']);
				
					$output.='<td align="center" style="width:7%">'.$subres["cid"].' - '.$subres["cname"].'</td>';
						//$outputT.='<td colspan="3" align="center" style="width:9%">'.$subres["cid"].'</td>';

			}
			
			$output.='</tr>
								<tr>';
					
			
			}
			
			$output.='</tr>';

			$regsql='select sd.register_no reg from student_details sd
						where batch="'.$batch.'" and branch_id='.$dept.' 
						and status like "%active%";';
			$regexe=mysqli_query($conn,$regsql);
			if(mysqli_num_rows($regexe)>0){
				while($regres=mysqli_fetch_array($regexe)){
					
					$output.='<tr>
								<td  align="center">'.$sno.'</td>
								<td align="center" style="width:100px">
									'.$regres["reg"].'
								</td>';
					$sno++;
					foreach ($subject as $sub){
						$marksql='Select Overall_Percentage op
									from internal_assessment ia
									join course c
									on c.course_id=ia.course_id
									where register_no ='.$regres["reg"].'
									and ia.course_id="'.$sub.'" and assessment_id='.$ass.';';
						$markexe=mysqli_query($conn,$marksql);
						if(mysqli_num_rows($markexe)>0){
							while($markres=mysqli_fetch_array($markexe)){
								
									
								$output.='<td align="center">'.$markres["op"].'</td>';
								}
						}
						else{
							//echo 'No subject found';
						}
					}
						/*$output.='<td align="center"></td>
									<td align="center"></td>
									<td align="center"></td>';					*/
					
					$output.='</tr>';
				}
			}
			else{
				//echo 'No student Found';
			}
			$output.='</table>';
		}
		else
		{
			echo 'No subjects';
		}
	
	
	//echo $output;
	$obj_pdf->writeHTML($output);
	ob_end_clean();
	$obj_pdf->Output('Consolidated_Attendance_'.$ass.'.pdf', 'I'); 

?>