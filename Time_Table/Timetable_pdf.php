<?php 
include "../assets/db/config.php";
if(isset($_GET["create_pdf"]))  
 {  
	$deptarr=array();
	$ass=$_GET['ass'];
	if ($_GET['branch']==1){
		$deptsql = 'SELECT branch_id bid FROM branch';
		$deptexe=mysqli_query($conn,$deptsql);
		while($deptres=mysqli_fetch_array($deptexe)){
			array_push($deptarr,$deptres['bid']);
		}
	}
	else{
	array_push($deptarr,$_GET['branch']);
	}
	
    require_once('../TCPDF-main/tcpdf.php'); 
	class PDF extends TCPDF{/*
        public function Header(){
			 $imageFile= K_PATH_IMAGES.'SIETLogo.png';
             $this->Image($imageFile,15,15,25,'','PNG','','T',false,300,'',false,false,0,false,false,false);
             $this->Ln(2);
             $this->SetFont('helvetica','B',12);
             $this->Cell(189,5,'SRI SHAKTHI INSTITUTE OF ENGINEERING AND TECHNOLOGY',0,1,'C');
             $this->SetFont('helvetica','',8);
             $this->Cell(189,5,'COIMBATORE - 62',0,1,'C');
             $this->Cell(189,3,'[An Autonomous Institution ]',0,1,'C');
			 $this->SetFont('helvetica','B',11);
			 $this->Cell(189,3,'Office of the Controller of Examinations',0,1,'C');
             $this->SetFont('helvetica','B',10);
             $this->Cell(189,5,'End Semester Theory Examinations - Time table',0,1,'C');
       }*/
	   public function Footer(){
             $this->SetY(-148);
             $this->Ln(105);
             $this->SetFont('times','B',10);			 
             $this->Cell(180,1,'Controller of Examinations',0,0,'R');
			 $coe= K_PATH_IMAGES.'CoE_Sign.png';
			 $this->Image($coe,150,240,25,'','PNG','','T',false,300,'',false,false,0,false,false,false);
        }
	 }
	$obj_pdf = new PDF('p', 'mm', 'A4', true, 'UTF-8', false);
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetFont('dejavusans', '', 10);
	$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
	$obj_pdf->SetTitle("End Semester Theory Examinations - Time table");  
	$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
	$obj_pdf->SetFont('times', '', 10); 
    $output='';
    //$obj_pdf->AddPage();
	foreach($deptarr as $dept){
     $selsql="select right(r.regulation_name,4) rn,concat(programme_name,
				concat('-',branch_name)) pb,er.course_id cid,course_name cn,
				DATE_FORMAT(er.date,'%d-%m-%Y')	date,er.sess,bc.semester_no sn 
				from branch_course bc 
				join exam_registration er 
				on er.course_id=bc.course_id 
				join course c 
				on c.course_id=er.course_id 
				join regulation r 
				on r.regulation_id=c.regulation_id 
				join branch b 
				on b.branch_id=bc.branch_id 
				join programme p 
				on p.programme_id=b.programme_id 
				WHERE assessment_id='".$ass."' and bc.branch_id='".$dept."' 
				and er.date is not null
				group by bc.branch_id,er.course_id,c.regulation_id 
				order by rn,pb,sn,date,sess desc ";
//	echo $selsql;			
                $sqlexe=mysqli_query($conn,$selsql);
                if($sqlexe->num_rows!=0)
                {
                    $sample=0;
                    while($sqlres=mysqli_fetch_array($sqlexe)){
						if($sample==0){
							$output.='<table cellpadding="4" border="0" align="center">
										<tr align="center">
										<td colspan="2">
											<img src="../TCPDF-main/examples/images/SIETLogo.png" height="80" width="80"/>
										</td>
										<td colspan="16">
											<h3>Sri Shakthi Institute of Engineering and Technology <br>
											Coimbatore-62 <br>
											[An Autonomous Institution ]<br>
											Office of the Controller of Examinations<br>
											End Semester Theory Examinations - Time table</h3>
										</td></tr></table>';
							//$output.='<br><br><br><br><br><br><br><br>';
							$output.='<table cellpadding="4" border="1" align="center"><tr >
									<td colspan="18" align="center"><h3>'.$sqlres['pb'].'</h3></td>
								</tr>
                                <tr>
									<td colspan="2">Regulation</td>
									<td colspan="2">Semester</td>
                                    <td colspan="2">Date</td>
									<td colspan="2">Session</td>
                                    <td colspan="2">Subject code</td>
                                    <td colspan="8">Subject Name</td>
                                    </tr>';
									$sample++;
						}
                        $output.='<tr>
									<td colspan="2">'.$sqlres['rn'].'</td>
									<td colspan="2">'.$sqlres['sn'].'</td>
                                    <td colspan="2">'.$sqlres['date'].'</td>
									<td colspan="2">'.$sqlres['sess'].'</td>
                                    <td colspan="2">'.$sqlres['cid'].'</td>
                                    <td align="left" colspan="8">'.$sqlres['cn'].'</td>
                                    </tr>';
						
                    }
                    $output.='</table>';
					$obj_pdf->AddPage();
					$obj_pdf->writeHTML($output);
					$output='';
                }
			//$output.=$dept;
			
	}
     
  ob_end_clean();
		 $filename=$ass.'.pdf';
    // $obj_pdf->Output($Time_Table.$filename, 'F');
	 	 	 /*echo '<script>
						alert("TimeTable Downloaded Successfully");
						window.location.href = "index.php";
			</script>';*/
$obj_pdf->Output('ESE_TimeTable_'.$ass.'.pdf', 'I');  
} 
?>
