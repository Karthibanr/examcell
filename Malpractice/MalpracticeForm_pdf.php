<?php 
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$date=$_POST['start_date'];
	$sess=$_POST['sess'];
	
	require_once('../TCPDF-main/tcpdf.php');
	$obj_pdf = new TCPDF('p', 'mm', 'A4', true, 'UTF-8', false);
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetFont('dejavusans', '', 10);
	$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
	$obj_pdf->SetTitle("Malpractice Form");  
	$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
	$obj_pdf->SetFont('times', '', 10); 
	$output='';

	
	$selsql="select ea.register_no reg,ea.course_id cid,concat(first_name,upper(concat(' ',last_name))) fn,
			current_sem sem,upper(course_name) cn,semester_no subsem,
			DATE_FORMAT(ea.date_of_exam,'%m-%d-%Y') d
			from external_att ea
			join student_details sd
			on sd.register_no=ea.register_no
			join batches b
			on b.batchcode=sd.batch
			join course c
			on c.course_id=ea.course_id
			join branch_course bc
			on bc.course_id=ea.course_id
			where assessment_id='$ass' and Date_of_exam='$date' and sess='$sess' 
			and malpractice='1';";
	$selexe=mysqli_query($conn,$selsql);	
	while($selres=mysqli_fetch_array($selexe)){
		//echo $selres['reg'].'<br> ';
		//echo $selres['cid'].' <br>';
		$output.='<table border="1" cellpadding="4">
				<tr align="center">
					<td colspan="2">
						<br><br>
						<img src="../TCPDF-main/examples/images/SIETLogo.png" height="60" width="60"/>
					</td>
					<td colspan="14">
						<br>
						<h3>Sri Shakthi Institute of Engineering and Technology <br>
							Coimbatore-62 <br>
							[An Autonomous Institution ]
						</h3>
						<h4>
						Report on Malpractice University Practical/Theory Examinations
						</h4>
					</td>
				</tr>';
		$output.='<tr><td colspan="4">1.Name of the Candidate:</td><td colspan="12">'.$selres["fn"].'</td></tr>
					<tr><td colspan="4">2.Register Number:</td><td colspan="12">'.$selres["reg"].'</td></tr>
					<tr><td colspan="4">3.Semester of the Candidate:</td><td colspan="12">'.$selres["sem"].'</td></tr>
					<tr><td colspan="4">4.Semester of the Subject:</td><td colspan="12">'.$selres["subsem"].'</td></tr>
					<tr><td colspan="4">5.Subject Code & Title:</td><td colspan="12">'.$selres["cid"].' - '.$selres["cn"].'</td></tr>
					<tr><td colspan="4">6.Date and Session of Exam:</td><td colspan="12">'.$selres["d"].' & '.$sess.'</td></tr>
					<tr><td colspan="16">7.Statement of the Candidate<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><p align="right">Signature of the Candidate</p></td></tr>
					<tr><td colspan="16">8.Report of the Hall Superintendent<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><p align="right">Signature of the Hall Superintendent</p><p align="left">Name of the Hall Superintendent:</p><p align="left">College Code & Name :</p></td></tr>
					<tr><td colspan="16">9.Report of the Squad Member / AUR<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><p align="right">Signature of the Squad member / AUR</p><p align="left">Name of the Squad member / AUR:</p><p align="left">College Code & Name :</p></td></tr>
					<tr><td colspan="16">10.Report of the Principal / Chief Superintendent<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><p align="right">Signature of the Principal / Chief Superintendent with Seal<br></p></td></tr>';
		$output.='</table>';
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($output);
	$output='';
	}	
	ob_end_clean();
	$filename=$date."_".$sess."_".$ass."_"."Malpractice.pdf";
	//$obj_pdf->Output($Malpractice.$filename, 'F');	
	$obj_pdf->Output($filename, 'I');
	
?>
