<?php 
	//Attendance - Hall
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
		 $selsub="select distinct(course_id) c,DATE_FORMAT(date,'%d-%m-%Y') d from exam_registration where assessment_id='$ass' and date='$date' and sess='$sess';";
			$subres=mysqli_query($conn,$selsub);

		while($sub=mysqli_fetch_array($subres))
        {
			$date1=$sub['d'];
			$sqldept="select distinct semester_no s,b.branch_id bi,
						upper(branch_name) bn,
						programme_name pn,
						upper(course_name) cn from branch_course bc 
						join course c on c.course_id=bc.course_id 
						join branch b on b.branch_id=bc.branch_id
						join programme p
						on p.programme_id=b.programme_id
						where c.course_id='".$sub['c']."';";
			//echo $sqldept;
			$resdept=mysqli_query($conn,$sqldept);
			while($dept=mysqli_fetch_array($resdept))
            {
                        $sqlhall="select distinct(hall_no) hall from exam_registration 
                                    where date ='$date' and sess='$sess';";
                        $hallexe=mysqli_query($conn,$sqlhall);
                        $index=0;
                        if($hallexe->num_rows!=0)
                        {
                            while($hallres=mysqli_fetch_array($hallexe))
                            {
                                $hall=$hallres['hall'];
                                $sqlstu="Select distinct er.register_no r,
                                upper(concat(first_name,concat(' ',last_name))) fn,
				nregister_no nregNo,
				photo p from exam_registration er
				join student_details s
				on s.register_no=er.register_no
				join branch_course bc
				on bc.batch_code=s.batch
                                where bc.semester_no='".$dept['s']."' and er.course_id='".$sub['c']."' 
                                and s.branch_id='".$dept['bi']."' and hall_no='$hall' 
                                and s.status not like 'Dis%' and assessment_id='$ass' and sess='$sess';";
                                //echo $sqlstu;
                                $flag=0;
                                $resstud=mysqli_query($conn,$sqlstu);
				$numOfRows=mysqli_num_rows($resstud);
                                if($resstud->num_rows!=0)
                                {
                                        $output1.='<br><br><br><br><br><br><br><br>';
                                        $output1.='<table border="1"  cellpadding="4">';
                                        $output1.='<tr align="left">
                                                        <td colspan="5"><b>Subject Code:</b> '.$sub['c'].'</td>
                                                        <td colspan="8"><b>Subject Name:</b> '.$dept['cn'].'</td>
                                                        <td colspan="2"><b>Hall:</b> '.$hall.'</td>
                                                    </tr>
                                                    <tr align="left">
                                                        <td colspan="7"><b>Date:</b> '.$sub['d'].'</td>
                                                        <td colspan="8"><b>Session:</b> '.$sess.'</td>
                                                    </tr>
                                                    <tr>
                                                    <td colspan="11"><b>Degree & Branch:</b> '.$dept["pn"].'-'.$dept["bn"].'</td>
                                                    <td colspan="4"><b>Semester:</b> '.$dept["s"].'</td>
                                                    </tr>';
                                        
                                        
                                                    $output1.='<tr align="center">
                                                        <td style="width:5%"><b>S.No</b></td>
                                                        <td style="width:14%"><b>Register Number</b></td>
                                                        <td style="width:24%"><b>Student Name</b></td>
                                                        <td style="width:9%"><b>Photo</b></td>
                                                        <td style="width:32%"colspan="8"><b>Answer Book</b></td>
                                                        <td style="width:7%"><b>Absent</b></td>
                                                        <td style="width:9%"><b>Signature</b></td>
                                                    </tr>';
                                        
                                        $index=0;
                                        while($stu=mysqli_fetch_array($resstud))
                                        {
                                            $index++;
                                            $output2.='<tr align="center">
                                                        <td style="width:5%">'.$index.'</td>
                                                        <td style="width:14%">'.$stu["nregNo"].'</td>
                                                        <td style="width:24%; text-align:left">'.$stu["fn"].'</td>
                                                        <td style="height:25px"><img src="../Photos/'.$stu["p"].'" width="25" height="25"/></td>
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
                                            if($index%15==0 || $numOfRows== $index)
                                            {
                                                $flag=1;
                                                $output2.='	<tr> 
                                                    <td style="width:80%"><b>Total Present:</b></td>
                                                    <td style="width:20%"><b>Total Absent:</b></td>
                                                    </tr>
                                                    
                                                <tr>
                                                    <td style="width:100%"colspan="15">
                                                        <center>*Hall Superintendent should mark "AB" for Absent</center><br>
                                                        Certified that the following particulars have been Verified : <br>
                                                        1. The Register No. in the attendance sheet with that in the hall ticket.<br>
                                                        2. The identification of the Candidate with the photo given in the hall ticket.<br>
                                                        3. The answer book number entered in the attendance sheet by the candidate with the Serial No. on the Answer Book.<br>
                                                        </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width:50%;height:60px;text-align:center;" colspan="5"><br><br><br><br><b>Name and Signature of the Hall Superintendent</b></td>
                                                                                <td style="width:50%;height:60px;text-align:center;" colspan="10"><br><br><br><br><b>Signature of the Chief Superintendent</b></td>
                                                                                
                                                                            </tr>
                                                        </table>';
                                                        $obj_pdf->AddPage();
                                                        $output=$output1.$output2;
                                                        $obj_pdf->writeHTML($output);
                                                        $output2='';
                                            }
                                        } 
                                        if($flag==0)
                                        {
                                            $output2.='	<tr> 
                                                            <td style="width:80%"><b>Total Present:</b></td>
                                                            <td style="width:20%"><b>Total Absent:</b></td>
                                                            </tr>
                                                            
                                                        <tr>
                                                            <td style="width:100%"colspan="15">
                                                                <center>*Hall Superintendent should mark "AB" for Absent</center><br>
                                                                Certified that the following particulars have been Verified : <br>
                                                                1. The Register No. in the attendance sheet with that in the hall ticket.<br>
                                                                2. The identification of the Candidate with the photo given in the hall ticket.<br>
                                                                3. The answer book number entered in the attendance sheet by the candidate with the Serial No. on the Answer Book.<br>
                                                                </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td style="width:50%;height:60px;text-align:center;" colspan="5"><br><br><br><br><b>Name and Signature of the Hall Superintendent</b></td>
                                                                                        <td style="width:50%;height:60px;text-align:center;" colspan="10"><br><br><br><br><b>Signature of the Chief Superintendent</b></td>
                                                                                        
                                                                                    </tr>
                                                                </table>';
                                                                $obj_pdf->AddPage();
                                                                            $output=$output1.$output2;
                                                                    $obj_pdf->writeHTML($output);
                                                                $output1=$output2='';
                                                            }    
                                                        }
							$output1='';
                                                    }
                        }
                        else
                        {
                            $output1.='No Halls mapped.';
                        }
			    }
	
		    }
	
	// To GET QP cover Hallwise
			$sqlhall="select distinct(hall_no) hall from exam_registration 
							where date ='$date' and sess='$sess' and assessment_id='$ass';";
				$hallexe=mysqli_query($conn,$sqlhall);
				$index=0;
				while($hallres=mysqli_fetch_array($hallexe)){
					$hall=$hallres["hall"];
					if($index%3==0){
					$output3='<br><br><br><br><br><br><br><br><br><br>';
					$obj_pdf->AddPage();
					}
					$index++;
					$output3.='<table border="1"  cellpadding="4">';
					$output3.='<tr align="center">
						<td colspan="10">
							<h3>Sri Shakthi Institute of Engineering and Technology <br>
							Coimbatore-62 <br>
							[An Autonomous Institution ]
							<br>Lecture Hall : '.$hall.'</h3>
							</td>
						</tr>
						
						<tr align="center">
						<td colspan="5"><b>Date: </b> '.$date1.'</td>
						<td colspan="5"><b>Session: </b>'.$sess.'</td>
						</tr>';
					$output3.='	<tr align="center">
									<th colspan="3"><b>Subject code</b></th>
									<th colspan="6"><b>Subject Name</b></th>
									<th colspan="1"><b>Count</b></th>
								</tr>';
					
				$hallqpsql="SELECT distinct er.course_id cid, course_name cn,
							count(er.course_id) cnt FROM `exam_registration` er 
							join course b 
							on b.course_id=er.course_id 
							WHERE date='$date' and sess='$sess' and 
							hall_no='$hall' and assessment_id='$ass' 
							group by er.course_id;";
			$hallqpexe=mysqli_query($conn,$hallqpsql);

			while($hallqpres=mysqli_fetch_array($hallqpexe)){
				$output3.='<tr>
							<td colspan="3" align="center">'.$hallqpres["cid"].'</td>'.
							'<td colspan="6" align="left">'.$hallqpres["cn"].'</td>'.
							'<td colspan="1" align="center">'.$hallqpres["cnt"].'</td></tr>';
			}
			$output3.='</table><br><br>';
			$obj_pdf->writeHTML($output3);
			$output3='';
			}
			
			//To get Answer cover Subject code-Wise
			$sqlsub="select distinct(er.course_id) cid, 
							concat(er.course_id,concat('-',course_name)) cn 
							from exam_registration er
							join course c
							on c.course_id=er.course_id
							where date ='$date' and sess='$sess' 
							and assessment_id='$ass'
							order by er.course_id;";
				$subexe=mysqli_query($conn,$sqlsub);
				$index=0;
				$output3='<br><br><br><br><br><br><br><br>';
					$obj_pdf->AddPage();
					
				while($subres=mysqli_fetch_array($subexe)){
					$cid=$subres["cid"]; 
					$cn=$subres["cn"]; 
					$regsql="SELECT register_no reg FROM `exam_registration` er 
							WHERE date='$date' and sess='$sess' and 
							assessment_id='$ass' and course_id='$cid' 
							order by register_no;";
					
			$regexe=mysqli_query($conn,$regsql);
			$subindex=0;
			while($regres=mysqli_fetch_array($regexe)){
				$nregNoSQL='select nregister_no from student_details where register_no="'.$regres["reg"].'";';
				$nregNoEXE=mysqli_query($conn,$nregNoSQL);
				$nregRes=mysqli_fetch_row($nregNoEXE);
				if($subindex==50)
				{
					$output3.='</tr><tr><td align="right" colspan="12"><h5>Total: '.$subindex.'</h5></td></tr></table><br><br>';
					$subindex=0;
					$index++;
					if($index%3==0){
					$obj_pdf->writeHTML($output3);
					$output3='<br><br><br><br><br><br><br><br>';
					$obj_pdf->AddPage();	
					}
				}
				if($subindex==0){
					$output3.='<table border="1"  cellpadding="4">';
					$output3.='<tr align="left">
									<td colspan="12">
										<h4 >Institution: 7140 - Sri Shakthi Institute of Engineering and Technology</h4>
									</td>
								</tr>
						<tr align="center">
							<td colspan="2"><b>Date: </b> '.$date1.'</td>
							<td colspan="2"><b>Session: </b>'.$sess.'</td>
							<td colspan="8"><b>Subject: </b>'.$cn.'</td>';
				}
				if($subindex%6==0)
				{
					$output3.='</tr><tr align="center">';
				}
				
				$output3.='<td colspan="2"><h4>'.$nregRes[0].'</h4></td>';
				$subindex++;
			}
			// $output3.="hello".$subindex;
			if($subindex<50){
				$output3.='</tr><tr><td align="right" colspan="12"><h5>Total: '.$subindex.'</h5></td></tr></table><br><br>';
			$subindex=0;
			$index++;
			if($index%3==0){
					$obj_pdf->writeHTML($output3);
					$output3='<br><br><br><br><br><br><br><br>';
					$obj_pdf->AddPage();
					}
			}
			else if($subindex==50){ //Updated code part
				$output3.='</tr><tr><td align="right" colspan="12"><h5>Total: '.$subindex.'</h5></td></tr></table><br><br>';
				$subindex=0;
				$index++;
				if($index%3==0){
						$obj_pdf->writeHTML($output3);
						$output3='<br><br><br><br><br><br><br><br>';
						$obj_pdf->AddPage();
						}
			}
			}
			$obj_pdf->writeHTML($output3);
	ob_end_clean();
	$filename=$date1.'_'.$sess.'_Hall.pdf';
     //$obj_pdf->Output($Attendance.$filename, 'F');
	  
	 $obj_pdf->Output($filename, 'I');
	 echo '<script>
						alert("Attendance Downloaded Successfully.");
						window.location.href = "index.php";
			</script>';
	 //header('Location: ' . $_SERVER['HTTP_REFERER']);
    
		
?>
