<?php 
include "../assets/db/config.php";
if(isset($_POST["create_pdf"]))  
 {  
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$dept=$_POST['branch'];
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
             $this->Cell(189,5,'HALL TICKET',0,1,'C');
			// $this->Cell(189,5,$assName,0,1,'C');
        }
		public function Footer(){
             $this->SetY(-148);
             $this->Ln(105);
             $this->SetFont('times','B',10);			 
             $this->Cell(50,1,'Candidate Signature',0,0,'L');
			 $this->Cell(50,1,'Controller of Examinations',0,0,'C');
			 $this->Cell(50,1,'Principal',0,0,'C');
			 $this->Cell(30,1,'Seal',0,0,'R');
			 $coe= K_PATH_IMAGES.'CoE_Sign.png';
             $this->Image($coe,80,245,18,8,'PNG','','T',false,300,'',false,false,0,false,false,false);
			 $principal= K_PATH_IMAGES.'Principal_Sign.png';
			 $this->Image($principal,130,238,25,'','PNG','','T',false,300,'',false,false,0,false,false,false);
        }
     } 
     $obj_pdf = new PDF('p', 'mm', 'A4', true, 'UTF-8', false);
     $obj_pdf->SetCreator(PDF_CREATOR);  
     $obj_pdf->SetTitle("Hall Ticket");  
     $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
     $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
     $obj_pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
     $obj_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
     $obj_pdf->SetAutoPageBreak(TRUE, 10);  
     $obj_pdf->SetFont('times', '', 10);  
	 
	 $assNameSql='select assessment_name an from assessment 
					where assessment_id='.$_POST["ass"].';';
  	 $assNameExe=mysqli_query($conn,$assNameSql);
	 while($assNameRes=mysqli_fetch_array($assNameExe)){
		 $assessName=$assNameRes['an'];
	 }
	 $output1='<br><br><br><br>';
	 $assName='END SEMESTER EXAMINATIONS - '.$assessName;
	 $output1.='<table border="0">
					<tr><td style="width:5%;"></td>
						<td style="width:95%;" align="center"><b>'.$assName.'</b></td>
					</tr>
				</table>';
     $selsql="select distinct(er.register_no) reg,upper(concat(sd.first_name,concat(' ',sd.last_name))) fn,
	 			upper(b.branch_name) branch,sd.nregister_no nregNo,
				CASE
					WHEN sd.status not like 'passed out' THEN ba.current_sem
					ELSE 'AR'
				END as sem,
                p.programme_name degree,
				DATE_FORMAT(sd.dob,'%d-%m-%Y') dob,
				right(r.regulation_name,4) rname,upper(sd.gender) gender,sd.photo photo 
				from exam_registration er 
				join student_details sd 
				on sd.register_no=er.register_no 
				join branch b 
				on sd.branch_id=b.branch_id
				join batches ba
				on sd.batch=ba.BatchCode
				JOIN programme p
				on p.programme_id=b.programme_id
				join regulation r
				on r.regulation_id=sd.regulation_id
				where sd.branch_id='$dept' and er.assessment_id='$ass' and sd.batch='$batch'";
	 	$selexe=mysqli_query($conn,$selsql);
		while($selres=mysqli_fetch_array($selexe))
		{			
			$output1.='<table cellspacing="0" cellpadding="4" border="1">
						<tr style="text-transform:uppercase">
							<td style="width:60%;" colspan="2"><b>Name: </b>'.$selres["fn"].'</td>
							<td style="width:30%;" colspan="2"><b>Register Number:</b> '.$selres["nregNo"].'</td>
							
							<td style="width:10%;" rowspan="3"><img style="text-align: center;" src= "../Photos/'.$selres["photo"].'" width="50" height="60"/></td>
							
						</tr>
						<tr style="text-transform:uppercase;">
							<td colspan="4"><b>Degree & Branch:</b> '.$selres["degree"].' - '.$selres["branch"].'</td>
						</tr>
						<tr style="text-transform:uppercase;">
							<td style="width:30%;" colspan="1"><b>Date of Birth:</b> '.$selres["dob"].'</td>
							<td style="width:20%;" colspan="1"><b>Semester: </b>'.$selres["sem"].'</td>	
							<td style="width:20%;" colspan="1"><b>Gender:</b> '.$selres["gender"].'</td>						
							<td style="width:20%;" colspan="1"><b>Regulation:</b> '.$selres["rname"].'</td>
						</tr>
						</table>';
				$sqlticket='select distinct upper(er.course_id) cid,bc.semester_no sem,
						c.course_name cn,DATE_FORMAT(er.date,"%d-%m-%Y") d, er.sess s 
						from exam_registration er
						join branch_course bc on er.course_id=bc.course_id
						join course c
						on c.course_id=er.course_id
						where register_no="'.$selres["reg"].'" and bc.branch_id="'.$dept.'"
						and bc.batch_code="'.$batch.'" and er.assessment_id="'.$ass.'" and er.type not like "%p%"
						order by d desc,s desc;';
//echo $sqlticket;
						$output1.='<table cellspacing="0" cellpadding="2" border="0">
									<tr>
										<td style="text-align: center; width:5%;"><b>Sem</b></td>
										<td style="text-align: center; width:10%;"><b>Date</b></td>
										<td style="text-align: center; width:8%;"><b>Session</b></td>
										<td style="text-align: center; width:15%;"><b>Subject Code</b></td>
										<td style="text-align: left; width:62%;" colspan="2"><b>Subject Name</b></td>
									</tr>';
			$selticket=mysqli_query($conn,$sqlticket);
			$subcount=0;
			while($res=mysqli_fetch_array($selticket)){
				$subcount++;
				if($subcount%25==0)
				{
					$output1.='</table>';
					$obj_pdf->AddPage();
					$obj_pdf->writeHTML($output1); 
					$output1='<br><br><br><br><br><br>';
					$output1.='<table cellspacing="0" cellpadding="4" border="1">
						<tr style="text-transform:uppercase">
							<td style="width:60%;" colspan="2"><b>Name: </b>'.$selres["fn"].'</td>
							<td style="width:30%;" colspan="2"><b>Register Number:</b> '.$selres["reg"].'</td>
							
							<td style="width:10%;" rowspan="3"><img style="text-align: center;" src= "../Photos/'.$selres["photo"].'" width="50" height="60"/></td>
							
						</tr>
						<tr style="text-transform:uppercase;">
							<td colspan="4"><b>Degree & Branch:</b> '.$selres["degree"].' - '.$selres["branch"].'</td>
						</tr>
						<tr style="text-transform:uppercase;">
							<td style="width:30%;" colspan="1"><b>Date of Birth:</b> '.$selres["dob"].'</td>
							<td style="width:20%;" colspan="1"><b>Semester: </b>'.$selres["sem"].'</td>	
							<td style="width:20%;" colspan="1"><b>Gender:</b> '.$selres["gender"].'</td>						
							<td style="width:20%;" colspan="1"><b>Regulation:</b> '.$selres["rname"].'</td>
						</tr>
						</table>';
					$output1.='<table cellspacing="0" cellpadding="2" border="0">
									<tr>
										<td style="text-align: center; width:5%;"><b>Sem</b></td>
										<td style="text-align: center; width:10%;"><b>Date</b></td>
										<td style="text-align: center; width:8%;"><b>Session</b></td>
										<td style="text-align: center; width:15%;"><b>Subject Code</b></td>
										<td style="text-align: left; width:62%;" colspan="2"><b>Subject Name</b></td>
									</tr>';
					$output1.='<tr>
							<td style="text-align: center;">'.$res["sem"].'</td>
							<td style="text-align: center;">'.$res["d"].'</td>
							<td style="text-align: center;">'.$res["s"].'</td>
							<td style="text-align: left;">'.$res["cid"].'</td>
							<td style="text-align: left;" colspan="2">'.$res["cn"].'</td>
						</tr>';
				}
				else
				{
				$output1.='<tr>
							<td style="text-align: center;">'.$res["sem"].'</td>
							<td style="text-align: center;">'.$res["d"].'</td>
							<td style="text-align: center;">'.$res["s"].'</td>
							<td style="text-align: left;">'.$res["cid"].'</td>
							<td style="text-align: left;" colspan="2">'.$res["cn"].'</td>
						</tr>';
				}
			}
		
			$output1.='</table>';
			$output1.='<p><b>Total Number of Subjects Registered: </b>'.$subcount.'</p>';
			$obj_pdf->AddPage();
			$obj_pdf->writeHTML($output1); 
			$output1='<br><br><br><br>';
			 $assName='END SEMESTER EXAMINATIONS - '.$assessName;
			 $output1.='<table border="0">
							<tr><td style="width:5%;"></td>
								<td style="width:95%;" align="center"><b>'.$assName.'</b></td>
							</tr>
						</table>';
		}
     ob_end_clean();
	 $filename=$dept.'_'.$batch.'_'.$ass.'.pdf';
     //$obj_pdf->Output($hallTicket.$filename, 'F');
	 $obj_pdf->Output($filename, 'I');
	 	 echo '<script>
						alert("Hallticket Downloaded Successfully");
						window.location.href = "index.php";
			</script>';
	// header('Location: ' . $_SERVER['HTTP_REFERER']);
}  
?>
