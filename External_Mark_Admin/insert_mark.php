<?php
	include "../assets/db/config.php";
	require_once('../TCPDF-main/tcpdf.php');  
	$total=$_POST['total'];
	$sub=$_POST['sub'];
	$ass=$_POST['ass'];
	$index=1;
	$obj_pdf = new TCPDF('p', 'mm', 'A4', true, 'UTF-8', false);
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetFont('dejavusans', '', 10);
	$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
	$obj_pdf->SetTitle("External Mark Entry Sheet");  
	$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
	$obj_pdf->SetFont('times', '', 10); 
	$output='';
	$output.='<table>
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
					</td>
				</tr>
			</table>
			<br><br>
			<table border="1"  cellpadding="4">
				<tr align="left">
					<td colspan="8"><b>Subject Code:</b>'.$sub.'</td>
					<td colspan="8" align="right"><b>Date:</b>'.date("d-m-Y").'</td>
				</tr>
				<tr align="center">
					<td colspan="1"><h4>S.NO</h4></td>
					<td colspan="7"><h4>DUMMY NUMBER</h4></td>
					<td colspan="8"><h4>MARKS</h4></td>
				</tr>';
	for($i=1;$i<=$total;$i++){
		if(isset($_POST['dummy_'.$i])){
			$mark=$_POST['mark_'.$i];
			if($mark!=''){
				$dummy=$_POST['dummy_'.$i];
				$output.='<tr align="center">';
				$output.='<td colspan="1">'.$index++.'</td>
						<td colspan="7">'.$dummy.'</td>
						<td colspan="8">'.$mark.'</td>';
				$output.='</tr>';
				$updsql="UPDATE `dummy_number` SET `mark`='$mark' 
						WHERE dummy_no='$dummy' and 
						assessment_id='$ass' and course_id='$sub'";
				mysqli_query($conn,$updsql);
			}
		}
	}
	$output.='</table>
				<table>
				<tr>
				<td colspan="8">
					<br><br><br><br><h4 align ="center">Name and Signature of the Examiner<br> with college code and Date</h4>
				</td>
				<td colspan="8">
					<br><br><br><br><h4 align ="center">Signature of the Cheif Superintendent <br>with Name and Date</h4>
				</td>
				</tr>';
	$output.='</table>';
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($output);

	ob_end_clean();
	$filename=$sub.'_'.$ass.'.pdf';
    //$obj_pdf->Output($External_Mark.$filename, 'F');
	echo '
	   <div id="preloader">
        <div class="loader"></div>
    </div>
		<script>
			alert("Mark Saved and Downloaded Successfully");
			window.location.href = "index.php";
		</script>';
    $obj_pdf->Output($filename, 'I');
?>				