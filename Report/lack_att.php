<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$min=$_POST['min'];
	
	if (isset($_POST['save']))
	{
		
		require_once('../TCPDF-main/tcpdf.php'); 
		$obj_pdf = new TCPDF('l', 'mm', 'A3', true, 'UTF-8', false);
		$obj_pdf->SetCreator(PDF_CREATOR);  
		$obj_pdf->SetFont('dejavusans', '', 10);
		$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		$obj_pdf->SetTitle("Lack of Attendance");  
		$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		$obj_pdf->SetFont('times', '', 12); 
		$output='';
		$obj_pdf->AddPage();
		$sno=1;
		$output='<table>
					<tr>
						<td>S.No</td>
						<td>Register Number</td>
						<td>Name of the Student</td>
						<td>Attendance Percent</td>
					</tr>';
		$sql='select ia.register_no rn,
						concat(sd.first_name,concat(" ",sd.last_name)) as name,
						round(avg(Overall_Percentage),2) attp 
						from internal_assessment ia 
						join student_details sd 
						on sd.register_no=ia.register_no 
						join batches b 
						on b.BatchCode=sd.batch 
						where assessment_id='.$ass.' and b.BatchCode='.$batch.' 
						group by ia.register_no 
						having attp <='.$min.'
						order by ia.register_no;';
		//$output.=$sql;
		$sqlexe=mysqli_query($conn,$sql);
		
		if(mysqli_num_rows($sqlexe)>0){
		while($sqlres=mysqli_fetch_array($sqlexe))
		
		{
			$output.='<tr>
						<td>'.$sno.'</td>
						<td>'.$sqlres["rn"].'</td>
						<td>'.$sqlres["name"].'</td>
						<td>'.$sqlres["attp"].'</td>
						</tr>';
				$sno++;
		}
		}
		else
		{
			echo "No students in Lack of attendance list";
		}
		
		
	}
	
	//echo $output;
	$obj_pdf->writeHTML($output);
	ob_end_clean();
	$obj_pdf->Output('Lack of Attendance_'.$ass.'.pdf', 'I'); 

?>