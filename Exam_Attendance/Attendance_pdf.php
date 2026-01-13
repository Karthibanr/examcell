<?php 

	include "../assets/db/config.php";// Use connection variable as $conn
	$ass=$_GET['assd'];
	$date=$_GET['start_dated'];
	$date1='';
	$sess=$_GET['sessd'];
	require_once('../TCPDF-main/tcpdf.php');  
	$output1='';
	 class PDF extends TCPDF{
        public function Header(){
			 $imageFile= K_PATH_IMAGES.'SIETLogo.png';
             $this->Image($imageFile,15,15,25,'','PNG','','T',false,300,'',false,false,0,false,false,false);
             $this->Ln(2);
             $this->SetFont('helvetica','B',12);
             $this->Cell(189,5,'SRI SHAKTHI INSTITUTE OF ENGINEERING AND TECHNOLOGY',0,1,'C');
             $this->SetFont('helvetica','',8);
             $this->Cell(189,5,'COIMBATORE - 62',0,1,'C');
             $this->Cell(189,3,'[An Autonomous Institution ]',0,1,'C');
             $this->SetFont('helvetica','B',10);
             $this->Cell(189,5,'Office of the Controller of Examinations',0,1,'C');
       }
	 }
	$obj_pdf = new PDF('p', 'mm', 'A4', true, 'UTF-8', false);
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetFont('dejavusans', '', 10);
	$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
	$obj_pdf->SetTitle("ESE-Attendance");  
	$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

	$obj_pdf->SetFont('times', '', 9); 
	$output2='';
	// $obj_pdf->AddPage();
		$selsub="select distinct(course_id) c,DATE_FORMAT(date,'%d-%m-%Y') d from exam_registration where assessment_id='$ass' and date='$date' and sess='$sess';";
			$subres=mysqli_query($conn,$selsub);

		while($sub=mysqli_fetch_array($subres)){
			$date1=$sub['d'];
			$sqldept="select semester_no s,b.branch_id bi,branch_name bn,programme_name pn,
						course_name cn from branch_course bc 
						join course c on c.course_id=bc.course_id 
						join branch b on b.branch_id=bc.branch_id
						join programme p
						on p.programme_id=b.programme_id
						where c.course_id='".$sub['c']."';";
			//echo $sqldept;
			$resdept=mysqli_query($conn,$sqldept);
			while($dept=mysqli_fetch_array($resdept)){
				$sqlstu="Select er.register_no r,concat(first_name,concat(' ',last_name)) fn,photo p,nregister_no nregNo from exam_registration er
						join student_details s
						on s.register_no=er.register_no
						where course_id='".$sub['c']."' and sd.status not like 'Dis%' and branch_id='".$dept['bi']."';";
			//echo $sqlstu;
			$resstud=mysqli_query($conn,$sqlstu);
			if($resstud->num_rows!=0)
			{
			$output1.='<br><br><br><br><br><br><br><br><br>';
			$output1.='<table border="1"  cellpadding="4">';
			$output1.='<tr align="left">
							<td colspan="7">Subject code: '.$sub['c'].'</td>
							<td colspan="8">Subject name: '.$dept['cn'].'</td>
						</tr>
						<tr align="left">
							<td colspan="7">Date: '.$sub['d'].'</td>
							<td colspan="8">Session: '.$sess.'</td>
						</tr>
						<tr>
						<td colspan="7">Degree & Branch: '.$dept["pn"].'-'.$dept["bn"].'</td>
						<td colspan="8">Semester: '.$dept["s"].'</td>
						</tr>';
			 
             
						$output1.='<tr align="center">
							<td style="width:5%">S.No</td>
							<td style="width:14%">Register Number</td>
							<td style="width:24%">Student Name</td>
							<td style="width:9%">Photo</td>
							<td style="width:32%"colspan="8">Answer book</td>
							<td style="width:7%">Absent</td>
							<td style="width:9%">Signature</td>
						</tr>';
			
			$index=0;
			while($stu=mysqli_fetch_array($resstud)){
				$index++;
				$output2.='<tr align="center">
							<td style="width:5%">'.$index.'</td>
							<td style="width:14%">'.$stu["nregNo"].'</td>
							<td style="width:24%; text-align:left">'.$stu["fn"].'</td>
							<td style="height:20px"><img src="../Photos/'.$stu["p"].'" width="20" height="20"/></td>
							<td ></td>
							<td ></td>
							<td ></td>
							<td ></td>
							<td ></td>
							<td ></td>
							<td ></td>
							<td ></td>
							<td ></td>
							<td ></td>
						</tr>';
			}
			
						
			$output2.='	<tr> 
						<td style="width:80%">Total Present:</td>
						<td style="width:20%">Total Absent:</td>
						</tr>
						
					<tr>
						<td style="width:100%"colspan="15">
Certified that the following particulars have been Verified : *Hall Superintendent should mark "AB" for Absent<br>
1. The Register No. in the attendance sheet with that in the hall ticket.<br>
2. The identification of the Candidate with the photo given in the hall ticket.<br>
3. The answer book number entered in the attendance sheet by the candidate with the Serial No. on the Answer Book.<br>
</td>
					</tr>
					<tr>
						<td style="width:50%;height:60px;text-align:center;" colspan="5"><br><br><br><br>Signature of the Hall Superintendent</td>
						<td style="width:50%;height:60px;text-align:center;" colspan="10"><br><br><br><br>Signature of the Chief Superintendent</td>
						
					</tr>
</table>';
$obj_pdf->AddPage();
		}

	$output=$output1.$output2;
	$obj_pdf->writeHTML($output);
$output1=$output2='';	
	}
		}
	
	

	ob_end_clean();
	$filename=$date1.'_'.$sess.'.pdf';
     //$obj_pdf->Output($Attendance.$filename, 'F');
	 $obj_pdf->Output($filename, 'I');
	 	 echo '<script>
						alert("Attendance Downloaded Successfully.");
						window.location.href = "index.php";
			</script>';
	 //header('Location: ' . $_SERVER['HTTP_REFERER']);
    
		
?>
