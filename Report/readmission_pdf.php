<?php
include "../assets/db/config.php";
if(isset($_POST["create_pdf"]))  
 {  
	$ass=$_POST['ass'];
	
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
     $obj_pdf->SetTitle("READMISSION LIST");  
     $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
     $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
     $obj_pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
     $obj_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
     $obj_pdf->SetAutoPageBreak(TRUE, 10);  
     $obj_pdf->SetFont('times', '', 10);  
	 
	 $output='<br><br><br><br><br><br>';
	 $output.='<h3 align="center">Proforma 2 - Readmission Student List <br> </h3>';
	
	$output.='<table cellspacing="0" cellpadding="4" border="1">
				<tr>
					<th><b>S.No</b></th>
					<th><b>Department</b></th>
					<th><b>Register Number</b></th>
					<th><b>Name of the Student</b></th>
					<th><b>Regulation From</b></th>
					<th><b>Regulation To</b></th>
					<th><b>Semester</b></th>
					<th><b>Batch From</b></th>
					<th><b>Batch To</b></th>
					
				</tr>';
     //Readmission Student Details
	$readmsql ='select register_no regno,
					concat(first_name,concat(" ",last_name)) name,
					bat.batchyear batna,r.regulation_name regname,
					concat(p.programme_name,concat(" ",b.branch_name)) pn,
					Old_New_regno
					from student_details sd
					join branch b
					on b.branch_id=sd.branch_id
					join programme p
					on b.programme_id=p.programme_id
					join regulation r
					on r.regulation_id=sd.regulation_id
					join batches bat
					on bat.batchcode=sd.batch
					where old_new_ass_id="'.$ass.'" 
					and entry like "%read%"';
	$sno=1;
	$readmexe = mysqli_query($conn,$readmsql);
	while($readmres=mysqli_fetch_array($readmexe)){
		if($readmres>0){
			$olddatasql='select r.regulation_name rn,b.batchyear bn
							from student_details sd
							join regulation r
							on sd.regulation_id=r.regulation_id
							join batches b
							on b.batchcode=sd.batch
							where register_no="'.$readmres["Old_New_regno"].'"';
			$olddataexe=mysqli_query($conn,$olddatasql);
			$oldregu=$oldbatch='';
			while($olddatares=mysqli_fetch_array($olddataexe))
			{
				$oldregu=$olddatares["rn"];
				$oldbatch=$olddatares["bn"];
			}
			
			$output.='<tr>
							<td>'.$sno.'</td>
							<td>'.$readmres["pn"].'</td>
							<td>'.$readmres["regno"].'</td>
							<td>'.$readmres["name"].'</td>
							<td>'.$oldregu.'</td>
							<td>'.$readmres["regname"].'</td>
							<td></td>
							<td>'.$oldbatch.'</td>
							<td>'.$readmres["batna"].'</td>
							
						</tr>';
					$sno++;
		}
		else
		{
			echo "No readmission Students in the batch";
		}
	}
	
				
	
	$output.='</table>';
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($output); 
	$output='<br><br>';
	
	ob_end_clean();
	 $filename=$ass.'.pdf';
     //$obj_pdf->Output($hallTicket.$filename, 'F');
	 $obj_pdf->Output($filename, 'I');
	}
?>