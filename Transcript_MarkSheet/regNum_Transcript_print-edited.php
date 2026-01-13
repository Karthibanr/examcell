<?php
	include "../assets/db/config.php";
	require_once('../TCPDF-main/tcpdf.php');  
	
	$obj_pdf = new TCPDF('l', 'mm', 'A3', true, 'UTF-8', false);
	$obj_pdf->setEqualColumns(1, 1000);
	$obj_pdf->SetCreator(PDF_CREATOR);	
	$obj_pdf->SetPrintHeader(false);	 
	$obj_pdf->SetPrintFooter(false);
	$obj_pdf->SetTitle("Transcript Print");  
	$obj_pdf->SetFont('helvetica', 'B', 6);
	$obj_pdf->SetAutoPageBreak(TRUE, 0);	
	$output1='';
	$output2='';
	
	$regNum=$_POST['regNum'];
	$issue_date=$_POST['issue_date'];
	$note=$_POST['note'];
	$branch='';
	
	$regarray=array();
	//$batcharray=array();
	
	$batch_year=$full_name=$prog_branch=$prog_branch=$pname=$gender=$dob=$photo=$regul=$rid=$batch="";
	$degreesql='select distinct (register_no) regno,batch,sd.branch_id bid,
				upper(concat(first_name,concat(" ",last_name))) fn,
				upper(concat(p.programme_name,concat(" - ",b.branch_name))) pb,
				p.programme_name pname,
				upper(sd.gender) g,sd.aadhaar_no ano,
				DATE_FORMAT(sd.dob,"%d - %b - %Y") dob,sd.photo,
				right(r.regulation_name,4) regul,
				r.regulation_id rid,ba.batchyear year,
				sd.status st
				from student_details sd
				join batches ba
				on ba.BatchCode=sd.batch
				join regulation r
				on r.regulation_id=sd.regulation_id
				join branch b
				on b.branch_id=sd.branch_id
				join programme p
				on p.programme_id=b.programme_id
				where sd.register_no="'.$regNum.'" or old_new_regno="'.$regNum.'";';
//	echo $degreesql;
	$degreeexe=mysqli_query($conn,$degreesql);
	while($degreeres=mysqli_fetch_array($degreeexe))
	{
		array_push($regarray,$degreeres["regno"]);
		$batch_year=$degreeres["year"];
		$full_name=$degreeres["fn"];
		$prog_branch=$degreeres["pb"];
		$pname=$degreeres["pname"];
		$gender=$degreeres["g"];
		$dob=$degreeres["dob"];
		$photo=$degreeres["photo"];
		$regul=$degreeres["regul"];
		$rid=$degreeres["rid"];
		$bid=$degreeres["bid"];
		$batch=$degreeres["batch"];
		//array_push($batcharray,$degreeres["batch"]);
		$stu_status=$degreeres["st"];
		
	}
	
	//Sem-wise marks for regular and debarred students (included in selected batch)
	$subsql='select distinct c.course_id,upper(co.course_name) course_name,
			co.credits, LPAD(bc.semester_no,2,0) sem,
			upper(g.grade_letter) grade_letter ,g.grade_value,
			upper(g.result) res,
			upper(a.assessment_name) assessment_name,a.assessment_order
			from consolidated c 
			join grade g 
			on g.grade_id=c.grade_id 
			join course co 
			on co.course_id=c.course_id 
			join branch_course bc on co.course_id=bc.course_id 
			join assessment a 
			on a.assessment_id=c.assessment_id 
			where register_no in('.implode(",",$regarray).') and bc.branch_id="'.$bid.'"
			order by a.assessment_order,c.course_id;';
	//echo $subsql;
	$subexe=mysqli_query($conn,$subsql);
	$assname='';
	$period=array();
	if(mysqli_num_rows($subexe)>0)
	{
	$output2.='<table border="0" cellpadding="2" style="color:black;">';
	$countEntry=0;
	$flagEnd=0;
	$row=mysqli_num_rows($subexe);
	$checkrow=12;
	while($subres=mysqli_fetch_array($subexe))
	{
		if($assname!=$subres["assessment_name"])
		{
			array_push($period,$subres["assessment_name"]);
			$assname=$subres["assessment_name"];
			
			$output2.='<tr>
							<td colspan="7" align="center">
									<u>'.$assname.' SEMESTER EXAMINATIONS</u>
							</td>
						</tr>';
		}
		
		$countEntry++;
		$output2.='<tr>
					<td style="width:10%" align="center">'.$subres["sem"].'</td>
					<td style="width:15%" align="center">'.$subres["course_id"].'</td>
					<td style="width:45%">'.$subres["course_name"].'</td>
					<td style="width:7%" align="left">'.$subres["credits"].'</td>
					<td style="width:5%" align="center">'.$subres["grade_letter"].'</td>
					<td style="width:7%" align="center">'.$subres["grade_value"].'</td>
					<td style="width:11%">'.$subres["res"].'</td>
				</tr>';
		$checksql='select register_no from final_assessment
						where register_no="'.$regNum.'"';
		$checkexe=mysqli_query($conn,$checksql);
		$flag=0;
		$stmt='';
		if(mysqli_num_rows($checkexe)>0)
		{
			$flag=1;
			$stmt="YET TO COMPLETE THE PROGRAMME";
		}
		else 
		{
			if(stristr($stu_status,"pass")==FALSE)
			{
				$flag=1;
				$stmt="YET TO COMPLETE THE PROGRAMME";
			}
		}	

			   // Check for Maximum subjects to be printed in each column 
			   if($countEntry%32==0 or ($countEntry<32 and $row==$countEntry))
			   {
					   if($countEntry<32 and $row==$countEntry)
					   {
							   $output2.='<tr>
											   <td></td>
											   <td></td>
											   <td colspan="5" align="left"><b>'.strtoupper($note).'</b></td>
									   </tr>';
							   $output2.='<tr>
											   <td align="center" colspan="7">***End of Statement***</td>
									   </tr>';
							   $output2.='<tr>
											   <td align="center" colspan="7">'.$stmt.'</td>
									   </tr>';
							   $flagEnd=1;
							   $checkrow=32-$row+3;
					   }
					   // Only add empty rows and <br> if NOT at the start of the second column
					   if($countEntry != 32) {
							   for($i=1;$i<=$checkrow;$i++)
							   {
									   $output2.='<tr>
									   <td style="width:5%"> </td>
									   <td style="width:15%"></td>
									   <td style="width:50%"></td>
									   <td style="width:7%"> </td>
									   <td style="width:5%" ></td>
									   <td style="width:7%" ></td>
									   <td style="width:11%"></td>
							   </tr>';
							   }
							   if($countEntry==32 or ($countEntry<32 and $row==$countEntry))
									   $output2.='<tr>
									   <td align="right" colspan="2">'.date("d-m-Y", strtotime($issue_date)).'</td>
											   </tr>';
							   else
									   $output2.='<tr height="40"><td align="center" colspan="2"></td></tr>';
							   // Empty rows
							   for($i=1;$i<=6;$i++)
							   {
									   $output2.='<tr>
									   <td style="width:5%"></td>
									   <td style="width:15%"></td>
									   <td style="width:50%"></td>
									   <td style="width:7%"> </td>
									   <td style="width:5%" ></td>
									   <td style="width:7%" ></td>
									   <td style="width:11%"></td>
							   </tr>';
							   }
							   $output2.='<br>';
					   }
			   }
				
	}
	if($flagEnd==0){
	$output2.='<tr>
					<td></td>
					<td></td>
					<td colspan="5" align="left"><b>'.strtoupper($note).'</b></td>
				</tr>';
					
	$output2.='<tr>
					<td align="center" colspan="7">***End of Statement***</td>
				</tr>';
	$output2.='<tr>
				<td align="center" colspan="7">'.$stmt.'</td>
			</tr>';
	}
	// Empty rows
	for($i=1;$i<=(98 - $countEntry);$i++) // For higher it should be 115 , Normal value - 130
	{
		$output2.='<tr>
					<td style="width:5%"><input type=text> </td>
					<td style="width:15%"></td>
					<td style="width:35%"></td>
					<td style="width:35%"></td>
					<td style="width:5%"></td>
					<td style="width:5%"></td>
					</tr>';
	}
	
	$output2.='<tr>
	 		<td style="width:5%"></td>
			<td style="width:15%"></td>
	 		<td style="width:35%"></td>
			<td colspan="2" style="width:35%" align="left"><img src= "../TCPDF-main/examples/images/CoE_Sign.png" /></td>
			<td style="width:5%"></td>
			<td style="width:5%"></td>
			</tr>';		
					
			
	$output2.='</table>';
	

	$output1.='<table border="0" cellpadding="4" align="center" style="color:black;">
					<tr>
						<td style="width:90%" colspan="3"></td>
						<td style="width:10%" rowspan="6"><img style="align: center;" src= "../Photos/'.$photo.'" width="90" height="100"/></td>
					</tr>
					<tr>
						<td style="width:60%" align="center" ></td>
						<td style="width:30%"></td>							
					</tr>';
							
	$output1.='<tr>
				<td style="width:60%"></td>
				<td style="width:30%" align="center"></td>
			</tr>
			<br>
			<tr>
				<td style="width:60%" align="center" ></td>
				<td style="width:30%" align="center"></td>
			</tr>
			<tr>
				<td style="width:39%" align="center" ></td>
				<td style="width:21%" align="left" ><h1>'.$pname.'</h1></td>
				<td style="width:30%" align="center"></td>
			</tr>';
		
		$folio_num="";
		//Folio Number - Generation - need to include
		$checkfoliosql='select trans_folio from transcript_folio
							where register_no='.$regNum;
		$checkfolioexe=mysqli_query($conn,$checkfoliosql);
		if(mysqli_num_rows($checkfolioexe)>0)
		{
			$folio_num=mysqli_fetch_row($checkfolioexe)[0];
		}
		else{
			$tempFolio_num=$folioLetter='';
			//$generatefolio="select left(trans_folio,2) leter,max(right(trans_folio,4)+0) as num from transcript_folio;";
$generatefolio="SELECT 
  LEFT(trans_folio, 2) AS leter,
  MAX(CAST(RIGHT(trans_folio, 4) AS UNSIGNED)) AS num
FROM 
  transcript_folio
GROUP BY 
  LEFT(trans_folio, 2);
 ";
echo $generatefolio;
			$generatefolioexe=mysqli_query($conn,$generatefolio);
			if(mysqli_num_rows($generatefolioexe)>0){
				while($res=mysqli_fetch_array($generatefolioexe)){
					$tempFolio_num=$res["num"]+1;
					$folioLetter=$res["leter"];
				}
				$num=(string)$tempFolio_num;
				$slen=strlen($num);
				if($slen!=5)
				for($i=0;$i<5-$slen;$i++)
				{
					$num="0".$num;
					//$output.=$num;
				}
				$folio_num=$folioLetter.$num;
			}
			$inssql="insert into transcript_folio (register_no,trans_folio) values ('$regNum','$folio_num');";
			mysqli_query($conn,$inssql);
		}
		
		// $output1.='<tr>
		// 			<td style="width:60%" align="center" ></td>
		// 			<td style="width:17%" align="center"></td>
		// 			<td style="width:13%" align="left"><h3>'.$folio_num.'</h3></td>
		// 		</tr>';
		// $output1.='</table>
		// 			<br>';
	
		// $output1.='<table border="0" cellpadding="7" align="center" style="color:black;">
		// 		<tr>
		// 			<td style="width:15%"></td>
		// 			<td style="width:30%" align="left"><h3>'.$full_name.'</h3></td>
		// 			<td style="width:15%"></td>
		// 			<td style="width:10%" align="left"><h3>'.$regNum.'</h3></td>
		// 			<td style="width:20%"></td>';
		// if($flag==0)
		// {			
		// 	$output1.='<td style="width:10%" align="left"><h3>'.$period[0].' - '.end($period).'</h3></td>';
		// }
		// else{
		// 	$output1.='<td style="width:10%" align="left"><h3>'.$period[0].' - </h3></td>';
		// }
		// $output1.='</tr>
		// 		<tr>
		// 			<td style="width:15%"></td>
		// 			<td style="width:30%" align="left"><h3>'.$prog_branch.'</h3></td>
		// 			<td style="width:15%"></td>
		// 			<td style="width:10%" align="left"><h3>'.$dob.'</h3></td>
		// 			<td style="width:20%"></td>
		// 			<td style="width:10%" align="left"><h3>'.$regul.'</h3></td>
		// 		</tr>
		// 		</table>';
				
		// 		$output1.='<table border="0" cellpadding="4" align="center" style="color:black;">
		// 		<tr align="center">
		// 			<th style="width:3%"></th>
		// 			<th style="width:8%"></th>
		// 			<th style="width:24%"></th>
		// 			<th style="width:3%"></th>
		// 			<th style="width:3%"></th>
		// 			<th style="width:3%"></th>
		// 			<th style="width:5%"></th>
		// 			<th style="width:2%"></th>
		// 			<th style="width:3%"></th>
		// 			<th style="width:8%"></th>
		// 			<th style="width:24%"></th>
		// 			<th style="width:3%"></th>
		// 			<th style="width:3%"></th>
		// 			<th style="width:3%"></th>
		// 			<th style="width:5%"></th>
		// 		</tr>';
				
		// 	$output1.='</table>';

	}
	
	$obj_pdf->AddPage();
	$obj_pdf->writeHTML($output1);
	//Set EqualColumns to 3
	$obj_pdf->resetColumns();		
	$obj_pdf->setEqualColumns(3, 333);
				
	$obj_pdf->writeHTML($output2);
	ob_end_clean();
	$filename=$regNum.'_transcript.pdf';
	$obj_pdf->Output($filename, 'I');
	
	


?>
