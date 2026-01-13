<?php
	include "../assets/db/config.php";
	$total=$_POST['total'];
	$sub=$_POST['sub'];
	$ass=$_POST['ass'];
	for($i=1;$i<=$total;$i++){
		if(isset($_POST['dummy_'.$i])){
			$reg=$_POST['reg_'.$i];
			$dummy=$_POST['dummy_'.$i];
			$inssql="insert into dummy_number(register_no,dummy_no,course_id,assessment_id)
					values('$reg','$dummy','$sub','$ass');";
			mysqli_query($conn,$inssql);
			//echo $inssql;
		}
	}
	require_once('../TCPDF-main/tcpdf.php');  
	$obj_pdf = new TCPDF('p', 'mm', 'A4', true, 'UTF-8', false);
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetFont('dejavusans', '', 10);
	$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
	$obj_pdf->SetTitle("Dummy Number Sheet");  
	$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
	$obj_pdf->SetFont('times', '', 10); 
	$output='';
	$output.='<table border="1"  cellpadding="4">';
	$output.='<tr align="center">
						<td colspan="3">
							<img src="../TCPDF-main/examples/images/SIETLogo.png" height="60" width="60"/>
						</td>
						<td colspan="13">
							
							<h3>Sri Shakthi Institute of Engineering and Technology <br>
							Coimbatore-62 <br>
							[An Autonomous Institution ]
							</h3>
							</td>
						</tr>
						<tr align="left">
							<td colspan="16">Subject Code: '.$sub.'</td>
						</tr>
						<tr align="center">
							<td style="width:49%" colspan="8"><h4>BY REGISTER NUMBER</h4></td>
							<td style="width:1%"></td>
							<td style="width:50%" colspan="8"><h4>BY DUMMY NUMBER</h4></td>
							</tr>';
		$selsql1='select dummy_no dn,course_id cid,register_no reg from dummy_number where assessment_id="'.$ass.'" and course_id="'.$sub.'" order by register_no;';
		$selsql2='select dummy_no dn,course_id cid,register_no reg from dummy_number where assessment_id="'.$ass.'" and course_id="'.$sub.'" order by dummy_no ASC;';
		$selexe1=mysqli_query($conn,$selsql1);
		$selexe2=mysqli_query($conn,$selsql2);
		$output.='<tr align="center">
					<td colspan="4"><h4>Register Number</h4></td>
					<td colspan="4"><h4>Dummy Number</h4></td>
					<td style="width:1%"></td>
					<td colspan="4"><h4>Dummy Number</h4></td>
					<td colspan="4"><h4>Register Number</h4></td>
					</tr>';
		while($selres1=mysqli_fetch_array($selexe1)){
			$output.='<tr align="center">';
			$output.='<td colspan="4">'.$selres1["reg"].'</td>
					<td colspan="4">'.$selres1["dn"].'</td>';
			$check=0;
			$output.='<td style="width:1%"></td>';
			while($selres2=mysqli_fetch_array($selexe2)){
				$output.='<td colspan="4">'.$selres2["dn"].'</td>
				<td colspan="4">'.$selres2["reg"].'</td>';
				$output.='</tr>';
				$check=1;
				break;
			}
			if($check==0){
				$output.='<td></td>';
			}
		}
	$output.='</table><br><br><br>';
	$output.='<div align="right"><img src="../TCPDF-main/examples/images/CoE_Sign.png" height="50" width="70"/>';
	$output.='<p>Controller of Examinations</p></div>';
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($output);
	ob_end_clean();
    $obj_pdf->Output($sub.'_DummyNumber.pdf', 'I');
?>				