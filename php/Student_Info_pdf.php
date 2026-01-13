<?php
	include "../assets/db/config.php"; // Use connection variable as $conn
	session_start();
    if(!isset($_SESSION["name"])){
   	header("Location:../Login/login.html");
    }
	$check="";
	$where="";
	$batch=$_POST['batch'];
	$rid=$_POST['rid'];
	$branch=$_POST['branch'];
	$status=$_POST['status'];
	
	$dataPerPage=8;

    require_once('../TCPDF-main/tcpdf.php');  
    class PDF extends TCPDF{
        public function Header(){
			 $imageFile= K_PATH_IMAGES.'SIETLogo.png';
             $this->Image($imageFile,15,15,25,'','PNG','','T',false,200,'',false,false,0,false,false,false);
             $this->Ln(2);
             $this->SetFont('helvetica','B',13);
             $this->Cell(289,5,'SRI SHAKTHI INSTITUTE OF ENGINEERING AND TECHNOLOGY',0,1,'C');
             $this->SetFont('helvetica','',8);
             $this->Cell(289,5,'COIMBATORE - 62',0,1,'C');
             $this->Cell(289,3,'[An Autonomous Institution ]',0,1,'C');
             $this->SetFont('helvetica','B',10);
             $this->Cell(289,5,'OFFICE OF THE CONTROLLER OF EXAMINATIONS',0,1,'C');
             $this->Cell(289,5,'STUDENT DETAILS',0,1,'C');
        }
		public function Footer(){
             }
     } 
     $obj_pdf = new PDF('L', 'mm', 'A4', true, 'UTF-8', false);
     $obj_pdf->SetCreator(PDF_CREATOR);  
     $obj_pdf->SetTitle("STUDENT DETAILS");  
     $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
     $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
     $obj_pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
     $obj_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
     $obj_pdf->SetAutoPageBreak(TRUE, 10);  
     $obj_pdf->SetFont('times', '', 8);  
	 
	 

		if (stripos($status, 'select')===false) {
		if($check==""){
			$check.=" s.status='".$status."'";
		}
		else
		{
			$check.=" and s.status='".$status."'";
		}
	}
	if (stripos($batch, 'select')===false) {
		if($check==""){
			$check.=" s.batch=".$batch;
		}
		else
		{
			$check.=" and s.batch=".$batch;
		}
	}
	if (stripos($rid, 'select')===false) {
		if($check==""){
			$check.=" s.regulation_id=".$rid;
		}
		else
		{
			$check.=" and s.regulation_id=".$rid;
		}
	}
	if (stripos($branch, 'select')===false) {
		if($check==""){
			$check.=" s.branch_id=".$branch;
		}
		else
		{
			$check.=" and s.branch_id=".$branch;
		}
	}
	if($check==""){
		$where.=" where 1";
	}
	else{
		$where.=" where".$check;
	}
	$stuinfosql = "SELECT distinct photo,register_no,
						concat(p.programme_name,concat(' ',b.branch_name)) as dept,
					upper(concat(first_name,concat(' ',last_name))) fn,
					DATE_FORMAT(s.dob,'%d - %b - %Y') dob,gender,ba.BatchYear batch,s.batch b,
					entry,right(r.regulation_name,4) rn,s.regulation_id rid,
					status,aadhaar_no  ano
					FROM student_details s
					join branch b
					on b.branch_id=s.branch_id
					join batches ba
					on ba.BatchCode=s.batch
					join regulation r
					on r.regulation_id=s.regulation_id
					join programme p
					on p.programme_id=b.programme_id".$where."
					order by register_no;";
	//echo $stuinfosql;
	$result = mysqli_query($conn, $stuinfosql);
	$index = 1;
	$response='<br><br><br><br><br><br>';
			
						$response.='<table border="1" cellpadding="3">
									  <thead>
										 <tr align="center">
											
											<th style="width:3%">S.no</th>
											<th style="width:8%">Register no</th>
											<th style="width:12%">Name</th>
											<th style="width:6%">Gender</th>
											<th style="width:10%">Date of Birth</th>
											<th style="width:11%">Degree/Branch</th>
											<th style="width:5%">Regulation</th>
											<th style="width:8%">Batch</th>
											<th style="width:10%">L / R</th>
											<th style="width:7%">Status</th>
											<th style="width:8%">Aadhar No</th>
											<th style="width:5%">Email ID</th>
											<th style="width:7%">Photo</th>	
										
										 </tr>
									  </thead>
									  <tbody>';
										 
									  
	if ($result->num_rows > 0)
	{
		while ($row = $result->fetch_assoc())
		{
			if($index%$dataPerPage==0){
				$response.='</tbody></table>';
				$obj_pdf->AddPage();
				$obj_pdf->writeHTML($response); 
				$response='<br><br><br><br><br><br>';
				$response.='<table border="1" cellpadding="3">';
			}
			
			$response.= '<tr> <td style="width:3%" align="center">'.$index .'</td>
					<td  style="width:8%" align="center" id=reg_'.$index.'>'
							.$row["register_no"].'</td>
					<td  style="width:12%" align="left">'.$row["fn"].'</td> 
					<td  style="width:6%" align="center">'.$row["gender"].'</td>
					<td  style="width:10%" align="center">'.$row["dob"].'</td>
					<td  style="width:11%" align="center">'.$row["dept"].'</td> 
					<td  style="width:5%" align="center">
						<input id="regulation_'.$index.'" value="'.$row["rid"].'" hidden/> 
						'.$row["rn"].'</td> 
					<td  style="width:8%" align="center">
						<input id="batch_'.$index.'" value="'.$row["b"].'" hidden/> 
						'.$row["batch"].'
					</td>
					<td style="width:10%" align="center">'.$row["entry"].'</td> 
					<td style="width:7%" align="center">'.$row["status"].'</td>
					<td style="width:8%" align="center">'.$row["ano"].'</td>
					<td style="width:5%" align="center"></td>';
			$response.='<td  style="width:7%">
						<img src= "../Photos/'.$row["photo"].'" alt="PHOTO"
						width="50" height="50"> 
						</td>
						</tr>';
			
			$index++;
		}
	}
	$conn->close();
	$response.='</tbody>
				</table>';
	//echo $response;

			
			$obj_pdf->AddPage();
			$obj_pdf->writeHTML($response); 
			$response='<br><br><br><br><br><br>';
			ob_end_clean();
	 $filename=$check.'_Student_profile.pdf';
     //$obj_pdf->Output($filename, 'F');
	 $obj_pdf->Output($filename, 'I');

     
	 	
	
?>
