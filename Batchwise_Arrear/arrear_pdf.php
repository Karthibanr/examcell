<?php
include "../assets/db/config.php";
if(isset($_POST["create_pdf"]))  
 {  
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	require_once('../TCPDF-main/tcpdf.php');  
    class PDF extends TCPDF{
        public function Header(){
			 $imageFile= K_PATH_IMAGES.'SIETLogo.png';
             $this->Image($imageFile,15,15,25,'','PNG','','T',false,300,'',false,false,0,false,false,false);
             $this->Ln(2);
             $this->SetFont('helvetica','B',13);
             $this->Cell(189,5,'SRI SHAKTHI INSTITUTE OF ENGINEERING AND TECHNOLOGY',0,1,'C');
             $this->SetFont('helvetica','',8);
             $this->Cell(189,5,'COIMBATORE - 62',0,1,'C');
             $this->Cell(189,3,'[An Autonomous Institution ]',0,1,'C');
             $this->SetFont('helvetica','B',10);
             $this->Cell(189,5,'OFFICE OF THE CONTROLLER OF EXAMINATIONS',0,1,'C');
        }
     } 
     $obj_pdf = new PDF('p', 'mm', 'A4', true, 'UTF-8', false);
     $obj_pdf->SetCreator(PDF_CREATOR);  
     $obj_pdf->SetTitle("ARREAR LIST");  
     $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
     $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
     $obj_pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
     $obj_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
     $obj_pdf->SetAutoPageBreak(TRUE, 10);  
     $obj_pdf->SetFont('times', '', 10);  
	 
	 $output='<br><br>';
	 //Course-wise Arrear Count
	$subcountsql="SELECT fa.course_id cid,c.course_name cname,count(*) as c 
				FROM `final_assessment` fa 
				join course c 
				on fa.course_id=c.course_id 
				join student_details sd
				on fa.register_no=sd.register_no
				join batches b
				on sd.batch=b.BatchCode
				where assessment_id=$ass and result!='pass' and sd.batch=$batch
				group by fa.course_id";
	$subcountexe=mysqli_query($conn,$subcountsql);
	$output.='<h3 align="center">Proforma 27 - Arrear List <br>(Course-wise)</h3>';
	$output.='<table cellspacing="0" cellpadding="4" border="1">
				<tr><th style="width:7%;" align="center"><b>S.No</b></th>
				<th style="width:16%;" align="center"><b>Course ID</b></th>
				<th style="width:66%;" align="center"><b>Course Name</b></th>
				<th style="width:15%;" align="center"><b>Count of Students</b></th></tr>';
	$sno=1;
	while($subcountres = mysqli_fetch_array($subcountexe))
	{
		if($sno%23==0){
			$output.='</table>';
			$obj_pdf->AddPage();
			$obj_pdf->writeHTML($output); 
			$output='<br><br>';
			$output.='<h3 align="center">Proforma 27 - Arrear List <br>(Course-wise)</h3>';
			$output.='<table cellspacing="0" cellpadding="4" border="1">
				<tr><th style="width:7%;" align="center"><b>S.No</b></th>
				<th style="width:16%;" align="center"><b>Course ID</b></th>
				<th style="width:66%;" align="center"><b>Course Name</b></th>
				<th style="width:15%;" align="center"><b>Count of Students</b></th></tr>';
				$output.='<tr>';
				$output.='<td align="center">'.$sno++.'</td>
					<td align="center">'.$subcountres["cid"].'</td>
					<td>'.$subcountres["cname"].'</td>
					<td align="center">'.$subcountres["c"].'</td>';
		$output.='</tr>';
		}
		else
		{
		$output.='<tr>';
		$output.='<td align="center">'.$sno++.'</td>
					<td align="center">'.$subcountres["cid"].'</td>
					<td>'.$subcountres["cname"].'</td>
					<td align="center">'.$subcountres["c"].'</td>';
		$output.='</tr>';
		}
		
	}
	$output.='</table>';
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($output); 
	$output='<br><br>';
	
     //Department-wise Arrear Count
	$output.='<h3 align="center">Proforma 28 - Arrear List <br>(Department-wise)</h3>';
	$deptcountsql ="select b.branch_name bname,c.course_name cname,fa.course_id cid, 
				count(*) as c
				from final_assessment fa join student_details sd 
				on sd.register_no=fa.register_no 
				join branch b 
				on b.branch_id=sd.branch_id 
				join course c 
				on c.course_id=fa.course_id 
				where assessment_id=$ass and result!='pass' 
				and sd.batch=$batch
				group by b.branch_id,fa.course_id order by sd.branch_id; ";
	$sno=1;
	$deptcountexe = mysqli_query($conn,$deptcountsql);
	$output.='<table cellspacing="0" cellpadding="4" border="1">
				<tr><th style="width:7%;" align="center"><b>S.No</b></th>
				<th style="width:32%;" align="center"><b>Department</b></th>
				<th style="width:51%;" align="center"><b>Course ID/Course Name</b></th>
				<th style="width:10%;" align="center"><b>Count of Students</b></th></tr>';
				
	while($deptcountres = mysqli_fetch_array($deptcountexe))
	{
		if($sno%23==0){
			$output.='</table>';
			$obj_pdf->AddPage();
			$obj_pdf->writeHTML($output); 
			$output='<br><br>';
			$output.='<h3 align="center">Proforma 28 - Arrear List <br>(Department-wise)</h3>';
			$output.='<table cellspacing="0" cellpadding="4" border="1">
				<tr><th style="width:7%;" align="center"><b>S.No</b></th>
				<th style="width:32%;" align="center"><b>Department</b></th>
				<th style="width:51%;" align="center"><b>Course ID/Course Name</b></th>
				<th style="width:10%;" align="center"><b>Count of Students</b></th></tr>';
			$deptc=$deptcountres["c"];
			$output.='<tr>';
			$output.='<td align="center">'.$sno++.'</td>
					<td>'.$deptcountres["bname"].'</td>
					<td>'.$deptcountres["cid"].'/'.$deptcountres["cname"].'</td>
					<td align="center">'.$deptc.'</td>';
			$output.='</tr>';
		}
		else
		{
		$deptc=$deptcountres["c"];
		$output.='<tr>';
		$output.='<td align="center">'.$sno++.'</td>
					<td>'.$deptcountres["bname"].'</td>
					<td>'.$deptcountres["cid"].'/'.$deptcountres["cname"].'</td>
					<td align="center">'.$deptc.'</td>';
		$output.='</tr>';
		}
	}
	$output.='</table>';
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($output); 
	$output='<br><br>';
	
	//Arrear - Student Details
	$output.='<h3 align="center">Proforma 29 - Arrear List <br>(Candidate-wise)</h3>';
	$sno=1;
		/*$arrsql="select fa.register_no reg, 
				upper(concat(sd.first_name,concat(' ',sd.last_name))) as fn,
				concat(fa.course_id,concat('-', c.course_name)) cour 
				from final_assessment fa
				join student_details sd
				on fa.register_no=sd.register_no
				join course c 
				on fa.course_id=c.course_id 
				where sd.batch='$batch' and assessment_id=$ass
				and fa.result!='pass'
				group by fa.register_no,fa.course_id";*/
		$arrsql="SELECT 
			    fa.register_no AS reg,
			    UPPER(CONCAT(sd.first_name, ' ', sd.last_name)) AS fn,
			    CONCAT(fa.course_id, '-', c.course_name) AS cour
			FROM 
			    final_assessment fa
			JOIN 
			    student_details sd ON fa.register_no = sd.register_no
			JOIN 
			    course c ON fa.course_id = c.course_id
			WHERE 
			    sd.batch = '$batch'
			    AND fa.assessment_id = $ass
			    AND fa.result != 'pass'
			GROUP BY 
			    fa.register_no, fa.course_id, sd.first_name, sd.last_name, c.course_name;";
	$output.='<table cellspacing="0" cellpadding="4" border="1">
				<tr>
				<th style="width:6%;" align="center"><b>S.No</b></th>
				<th style="width:14%;" align="center"><b>Register Number</b></th>
				<th style="width:35%;" align="center"><b>Name</b></th>
				<th style="width:45%;" align="center"><b>Course ID/Course Name</b></th>
				</tr>';
	$arrexe=mysqli_query($conn,$arrsql);
	while($arrres = mysqli_fetch_array($arrexe))
	{
		if($sno%23==0){
			$output.='</table>';
			$obj_pdf->AddPage();
			$obj_pdf->writeHTML($output);
			$output='<br><br>';
			$output.='<h3 align="center">Proforma 29 - Arrear List <br>(Candidate-wise)</h3>';
			$output.='<table cellspacing="0" cellpadding="4" border="1">
						<tr>
							<th style="width:6%;" align="center"><b>S.No</b></th>
							<th style="width:14%;" align="center"><b>Register Number</b></th>
							<th style="width:35%;" align="center"><b>Name</b></th>
							<th style="width:45%;" align="center"><b>Course ID/Course Name</b></th>
						</tr>';
		$output.='<tr>';
		$output.='<td align="center" style="width:6%;">'.$sno++.'</td>
					<td  style="width:14%;" align="center">'.$arrres["reg"].'</td>
					<td style="width:35%;" >'.$arrres["fn"].'</td>
					<td style="width:45%;" >'.$arrres["cour"].'</td>';
		$output.='</tr>';
		}
		else
		{
			$output.='<tr>';
			$output.='<td align="center" style="width:6%;">'.$sno++.'</td>
					<td  style="width:14%;" align="center">'.$arrres["reg"].'</td>
					<td style="width:35%;" >'.$arrres["fn"].'</td>
					<td style="width:45%;" >'.$arrres["cour"].'</td>';
		$output.='</tr>';
		}
	}
	$output.='</table>';
	 
	 
	 
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($output); 
	ob_end_clean();
	 $filename=$batch.'_'.$ass.'.pdf';
     //$obj_pdf->Output($hallTicket.$filename, 'F');
	 $obj_pdf->Output($filename, 'I');
	}
?>
