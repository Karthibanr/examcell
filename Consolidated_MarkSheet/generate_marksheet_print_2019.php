<?php
	include "../assets/db/config.php";
	require_once('../TCPDF-main/tcpdf.php');  
	
	$obj_pdf = new TCPDF('l', 'mm', 'A3', true, 'UTF-8', false);
	$obj_pdf->setEqualColumns(1, 1000);
	$obj_pdf->SetCreator(PDF_CREATOR);	
	$obj_pdf->SetPrintHeader(false);	 
	$obj_pdf->SetPrintFooter(false);
	$obj_pdf->SetTitle("Consolidated List");  
	$obj_pdf->SetFont('helvetica', 'B', 6);
	$obj_pdf->SetAutoPageBreak(TRUE, 0);	
	$output='';
	$batch=$_POST['batch'];
	$dept=$_POST['branch'];
	$issue_date=$_POST['issue_date'];
	$note=$_POST['note'];
	$sno=1;
	//Eligible students registerNumber by comparing final_assessment table against passedout from student details to award degree
	$degreesql="select distinct (register_no) regno,BatchYear byear,batch,sd.branch_id,
	upper(concat(first_name,concat(' ',last_name))) fn,
	upper(concat(p.programme_name,concat(' - ',b.branch_name))) pb,
	p.programme_name pname,
	upper(sd.gender) g,sd.aadhaar_no ano,DATE_FORMAT(sd.dob,'%d-%m-%Y') dob,sd.photo,
	right(r.regulation_name,4) regul,
	r.regulation_id rid
	from student_details sd
	join batches ba
	on ba.BatchCode=sd.batch
	join regulation r
	on r.regulation_id=sd.regulation_id
	join branch b
	on b.branch_id=sd.branch_id
	join programme p
	on p.programme_id=b.programme_id
	where register_no in (
		SELECT register_no FROM `student_details` 
			where status like '%passed%' and branch_id='$dept' and batch ='$batch'
         and register_no NOT IN(select distinct(register_no) 
			from final_assessment where register_no in 
				(SELECT register_no FROM `student_details` where status like '%passed%' and branch_id='$dept' and batch ='$batch')
		  )
	)
	and status like '%passed%' and sd.branch_id='$dept' and sd.batch ='$batch'
	order by register_no;";
	$degreeexe=mysqli_query($conn,$degreesql);
	while($degreeres = mysqli_fetch_array($degreeexe))
	{
		$obj_pdf->AddPage();
		$output='';
			//Check if data available in consolidated
			$conssql='select * from consolidated where register_no="'.$degreeres["regno"].'";';
			$consqlexe=mysqli_query($conn,$conssql);
			if(mysqli_num_rows($consqlexe)>0)
			{
				$output.='<table border="0" cellpadding="3" align="center" style="color:black;">\
							<tr>
								<td></td>
							</tr>
							<tr>
								<td style="width:90%" colspan="3"></td>
								<td style="width:10%" rowspan="6"><img style="align: center;" src= "../Photos/'.$degreeres["photo"].'" width="90" height="90"/></td>
							</tr>
							<tr>
								<td style="width:60%" align="center" ></td>
								<td style="width:30%"></td>							
							</tr>';
							
				$output.='<tr>
								<td style="width:60%"></td>
								<td style="width:30%" align="center"></td>
							</tr>
							<tr>
								<td style="width:60%" align="center" ></td>
								<td style="width:30%" align="center"></td>
							</tr>
							<tr>
								<td style="width:39%" align="center" ></td>
								<td style="width:21%" align="left" ><h1>'.$degreeres["pname"].'</h1></td>
								<td style="width:30%" align="center"></td>
							</tr>';

				//Folio Number - Generation
				$checkfoliosql="select register_no,con_folio cfn from consolidated_folio
								where register_no = '".$degreeres["regno"]."'";
				$checkfolioexe=mysqli_query($conn,$checkfoliosql);
				if(mysqli_num_rows($checkfolioexe)!=0)
				{
					while($checkfoliores=mysqli_fetch_array($checkfolioexe))
					{
						$folio_num=$checkfoliores["cfn"];			
						$output.='<tr>
									<td style="width:60%" align="center" ></td>
									<td style="width:17%" align="center"></td>
									<td style="width:13%" align="left"><h3>'.$folio_num.'</h3></td>
								</tr>';
					}
				}
				else
				{
					$foliosql="select cast(right(con_folio_start,4) as int) cfno, 
								left(con_folio_start,4) serias,
								right(left(con_folio_start,5),1) salpha 
								from folio_number
								where branch_id=$dept";
					$folioexe=mysqli_query($conn,$foliosql);
					while($foliores=mysqli_fetch_array($folioexe))
					{
						$fstart=$foliores['serias'];
						$salpha=$foliores['salpha'];
						$temp=$foliores['cfno']+1;
						if($temp>9999){
							$temp=1;
							$salpha++;
						}
						$num=(string)$temp;
						$slen=strlen($num);
						if($slen!=4)
							for($i=0;$i<4-$slen;$i++)
							{
								$num="0".$num;
								//$output.=$num;
							}
						$folio_num=$fstart.$salpha.$num;

						$output.='<tr>
									<td style="width:60%" align="center" ></td>
									<td style="width:17%" align="center"></td>
									<td style="width:13%" align="left"><h3>'.$folio_num.'</h3></td>
								</tr>';
						$insfoliosql="insert into consolidated_folio(register_no,
									con_folio) values('".$degreeres["regno"]."',
									'$folio_num');";
						
						//$output.=$insfoliosql;				
						$insfolioexe=mysqli_query($conn,$insfoliosql);
						//need to include code for Check insert
						$updfoliosql="update folio_number set con_folio_start = '$folio_num'
									where branch_id='$dept'";
						$updfolioexe=mysqli_query($conn,$updfoliosql);
						//need to include code for Check update
					}
				}


							
				/*$output.='<tr>
								<td style="width:60%" align="center" ></td>
								<td style="width:17%" align="center"></td>
								<td style="width:13%" align="left"><h3>'.$folio_num.'</h3></td>
							</tr>';*/
				$output.='</table>';
				
				
				// To get the last appearance of the student
				$apprsql="select upper(assessment_name) aname FROM assessment 
								where assessment_order= 
								(select max(a.assessment_order) from assessment a 
								join consolidated c on c.assessment_id = a.assessment_id 
								where register_no='".$degreeres['regno']."');";
				$apprexe=mysqli_query($conn,$apprsql);
				$apprres=mysqli_fetch_row($apprexe);
				$output.='<table border="0" cellpadding="5" align="center" style="color:black;">
				<tr>
					<td style="width:15%"></td>
					<td style="width:30%" align="left"><h3>'.$degreeres["fn"].'</h3></td>
					<td style="width:15%"></td>
					<td style="width:10%" align="left"><h3>'.$degreeres["regno"].'</h3></td>
					<td style="width:20%"></td>
					<td style="width:10%" align="left"><h3>'.$degreeres["regul"].'</h3></td>
				</tr>
				<tr>
					<td style="width:15%"></td>
					<td style="width:30%" align="left"><h3>'.$degreeres["dob"].'</h3></td>
					<td style="width:15%"></td>
					<td style="width:10%" align="left"><h3>'.$degreeres["g"].'</h3></td>
					<td style="width:20%"></td>
					<td style="width:10%" align="left"><h3>'.$apprres[0].'</h3></td>
				</tr>
				<tr>
					<td style="width:15%"></td>
					<td colspan=3 style="width:55%" align="left"><h3>'.$degreeres["pb"].'</h3></td>
					<td style="width:20%"></td>
					<td style="width:10%"></td>
				</tr>
				</table>';
				
				$output.='<table border="0" cellpadding="4" align="center" style="color:black;">
				<tr align="center">
					<th style="width:3%"></th>
					<th style="width:8%"></th>
					<th style="width:24%"></th>
					<th style="width:3%"></th>
					<th style="width:3%"></th>
					<th style="width:3%"></th>
					<th style="width:5%"></th>
					<th style="width:2%"></th>
					<th style="width:3%"></th>
					<th style="width:8%"></th>
					<th style="width:24%"></th>
					<th style="width:3%"></th>
					<th style="width:3%"></th>
					<th style="width:3%"></th>
					<th style="width:5%"></th>
				</tr>';
				
				$output.='</table>';
				$obj_pdf->writeHTML($output);
				$output='';

				//Set EqualColumns to 2
				$obj_pdf->resetColumns();		
				$obj_pdf->setEqualColumns(2, 500);
				$regarray=array();
				$batcharray=array();
				array_push($batcharray,$batch);
				array_push($regarray,$degreeres["regno"]);
				// Get the batch and old_regNum for debarred students 
				$output.='<table border="0" cellpadding="1" style="color:black;">';
				$countEntry=0;
				$totalCredits=$earnedPoints=0;
				$debarBatchsql='SELECT batch,register_no nreg FROM student_details
								where Old_New_regno = "'.$degreeres["regno"].'" 
								and status like "%debarred%";';
				$debarBatchexe=mysqli_query($conn,$debarBatchsql);
				if(mysqli_num_rows($debarBatchexe)>0)
				{
					while($debarBatchres=mysqli_fetch_array($debarBatchexe))
					{
						array_push($regarray,$debarBatchres['nreg']);
						array_push($batcharray,$debarBatchres['batch']);
						/*// Semwise marks of debarred students against old Register Number
						$debarredsql='SELECT distinct upper(c.`course_id`) course_id,bc.semester_no sem,
								upper(c.course_name) course_name,
								c.credits,upper(g.grade_letter) grade_letter,g.grade_value,
								upper(a.assessment_name) assessment_name from `consolidated` co 
								join grade g on co.grade_id=g.grade_id 
								join branch_course bc on co.course_id=bc.course_id 
								join course c on c.course_id=bc.course_id 
								join assessment a on a.assessment_id=co.assessment_id 
								WHERE bc.batch_code='.$debarBatchres["batch"].' and 
								bc.branch_id='.$degreeres["branch_id"].' and 
								g.grade_value!=0 and co.register_no='.$debarBatchres["nreg"].'
								order by bc.semester_no,c.course_id;';
						$debarredexe=mysqli_query($conn,$debarredsql);
						while($debarredres=mysqli_fetch_array($debarredexe))
						{
							$countEntry++;
							$output.='<tr>
								<td style="width:5%" align="right">'.$debarredres["sem"].'</td>
								<td style="width:15%" align="center">'.$debarredres["course_id"].'</td>
								<td style="width:50%">'.$debarredres["course_name"].'</td>
								<td style="width:7%" align="center">'.$debarredres["credits"].'</td>
								<td style="width:5%" align="center">'.$debarredres["grade_letter"].'</td>
								<td style="width:7%" align="center">'.$debarredres["grade_value"].'</td>
								<td style="width:11%">'.$debarredres["assessment_name"].'</td>
							</tr>';
							
							// Check for Maximum subjects to be printed in each column 
							if($countEntry==39)
							{
								for($i=1;$i<=5;$i++)
								{
									$output.='<tr>
									<td style="width:5%"> </td>
									<td style="width:15%"></td>
									<td style="width:50%"></td>
									<td style="width:7%"> </td>
									<td style="width:5%" ></td>
									<td style="width:7%" ></td>
									<td style="width:11%"></td>
								</tr>';
								}
								$output.='<tr><td align="center" colspan="2">'.date("d-m-Y", strtotime($issue_date)).'</td></tr>';
								for($i=1;$i<=3;$i++)
								{
									$output.='<tr>
									<td style="width:5%"> </td>
									<td style="width:15%"></td>
									<td style="width:50%"></td>
									<td style="width:7%"> </td>
									<td style="width:5%" ></td>
									<td style="width:7%" ></td>
									<td style="width:11%"></td>
								</tr>';
								}
								$output.='<br>';
							}

							//Credit Calculation
							$totalCredits+=$debarredres["credits"];
							$earnedPoints+=$debarredres["credits"]*$debarredres["grade_value"];
						}*/
					}
				}

				//Sem-wise marks for regular and debarred students (included in selected batch)
				$subsql='SELECT distinct upper(c.`course_id`) course_id,bc.semester_no sem,
							upper(c.course_name) course_name,
							c.credits,upper(g.grade_letter) grade_letter,g.grade_value,
							upper(a.assessment_name) assessment_name from `consolidated` co 
							join grade g on co.grade_id=g.grade_id 
							join branch_course bc on co.course_id=bc.course_id 
							join course c on c.course_id=bc.course_id 
							join assessment a on a.assessment_id=co.assessment_id 
							WHERE bc.batch_code in ('.implode(",",$batcharray).') and 
							bc.branch_id='.$degreeres["branch_id"].' and 
							g.grade_value!=0 and co.register_no in ('.implode(",",$regarray).')
							order by bc.semester_no,c.course_id; ';
				$subexe=mysqli_query($conn,$subsql);
				
				while($subres=mysqli_fetch_array($subexe))
				{
					$countEntry++;
					$output.='<tr>
								<td style="width:5%" align="right">'.$subres["sem"].'</td>
								<td style="width:15%" align="center">'.$subres["course_id"].'</td>
								<td style="width:50%">'.$subres["course_name"].'</td>
								<td style="width:7%" align="center">'.$subres["credits"].'</td>
								<td style="width:5%" align="center">'.$subres["grade_letter"].'</td>
								<td style="width:7%" align="center">'.$subres["grade_value"].'</td>
								<td style="width:11%">'.$subres["assessment_name"].'</td>
							</tr>';

							// Check for Maximum subjects to be printed in each column 
							//if($countEntry==38)
							if($countEntry==51)
							{
								for($i=1;$i<=7;$i++)
								{
									$output.='<tr>
									<td style="width:5%"> </td>
									<td style="width:15%"></td>
									<td style="width:50%"></td>
									<td style="width:7%"> </td>
									<td style="width:5%" ></td>
									<td style="width:7%" ></td>
									<td style="width:11%"></td>
								</tr>';
								}
								$output.='<tr><td align="center" colspan="2">'.date("d-m-Y", strtotime($issue_date)).'</td></tr>';
								for($i=1;$i<=4;$i++)
								{
									$output.='<tr>
									<td style="width:5%"> </td>
									<td style="width:15%"></td>
									<td style="width:50%"></td>
									<td style="width:7%"> </td>
									<td style="width:5%" ></td>
									<td style="width:7%" ></td>
									<td style="width:11%"></td>
								</tr>';
								}
								$output.='<br>';
							}
							

							//Credit Calculation
							$totalCredits+=$subres["credits"];
							$earnedPoints+=$subres["credits"]*$subres["grade_value"];
				}
				
				// CGPA and Attempt Calculation
				
				$cgpasql="select round(sum(co.credits*g.grade_value)/sum(co.credits),2) cgpa 
						from consolidated c 
						join course co 
						on co.course_id=c.course_id 
						join grade g 
						on g.grade_id=c.grade_id
						where g.grade_value !=0 and c.register_no ='".$degreeres["regno"]."'";
				$cgpaexe=mysqli_query($conn,$cgpasql);
				$cgpa=0;
				if(mysqli_num_rows($cgpaexe)>0)
					while($cgpares=mysqli_fetch_array($cgpaexe))
						$cgpa=$cgpares['cgpa'];
				$rid=$degreeres["rid"];
				$atptsql="SELECT c.course_id,count(c.register_no)
						FROM consolidated c 
						where c.register_no ='".$degreeres["regno"]."'
						group by course_id
						having count(register_no)>1;";
				$atptexe=mysqli_query($conn,$atptsql);
				
				if(mysqli_num_rows($atptexe)>0)
				{
					$atpt="YES";
				}
				else{
						$atpt="NO";
					}
					
					//$cgpa=round(($earnedPoints/$totalCredits),2);
					
					
					$output.='<br>
							<tr>
								<td colspan="7" align="center"><b> ** End of Statement**</b></td>
							</tr>';
					if($countEntry < 51){
						for($i=1;$i<=(51-$countEntry-6);$i++)  //Initially - for($i=1;$i<=(76-$countEntry-6);$i++)
							$output.='<tr><td><pre>    </pre></td></tr>';
						for($i=1;$i<=4;$i++)
								{
									$output.='<tr>
									<td style="width:5%"> </td>
									<td style="width:15%"></td>
									<td style="width:50%"></td>
									<td style="width:7%"> </td>
									<td style="width:5%" ></td>
									<td style="width:7%" ></td>
									<td style="width:11%"></td>
								</tr>';
								}
								$output.='<tr><td align="center" colspan="2">'.date("d-m-Y", strtotime($issue_date)).'</td></tr>';
								for($i=1;$i<=3;$i++)
								{
									$output.='<tr>
									<td style="width:5%"> </td>
									<td style="width:15%"></td>
									<td style="width:50%"></td>
									<td style="width:7%"> </td>
									<td style="width:5%" ></td>
									<td style="width:7%" ></td>
									<td style="width:11%"></td>
								</tr>';
								}
								// $output.='<br>';
						for($i=1;$i<=(54-$countEntry);$i++)  
								$output.='<tr><td><pre>    </pre></td></tr>';
					}
					if($countEntry >= 48) //Initially - if($countEntry >= 38) 
					{
						for($i=1;$i<=(106-$countEntry-15);$i++)  //Initially - for($i=1;$i<=(76-$countEntry-6);$i++)
							$output.='<tr><td><pre>    </pre></td></tr>';
					}
					
					$output.='<tr>
								<td></td>
								<td></td>
								<td style="width:20%"><b>TOTAL CREDITS EARNED</b></td>
								<td colspan="3" align="left"><b>: '.$totalCredits.'</b></td>
							</tr>
							<tr>
								<td></td>
								<td></td>
								<td style="width:20%"><b>CGPA</b></td>
								<td colspan="3" align="left"><b>: '.$cgpa.'</b></td>
							</tr>';
					$asscount="select count(distinct assessment_id) caid
									from consolidated
									where register_no='".$degreeres['regno']."'
									group by register_no";
					$assexe=mysqli_query($conn,$asscount);
					$assres=mysqli_fetch_row($assexe);
					
					// Degree Classification
					$degclasssql="select upper(deg_classification) from degree_classification
									where regulation_id=$rid and attempts='$atpt' 
									and no_of_assId >=$assres[0]   
									and min_cgpa <= '$cgpa' and max_cgpa >'$cgpa'";
									

					$degclassexe=mysqli_query($conn,$degclasssql);
					if(mysqli_num_rows($degclassexe)>0)
					{
						$degclassrestemp=mysqli_fetch_row($degclassexe);
						$degclassres=$degclassrestemp[0];
					}
					else{
						$degclassres='SECOND CLASS';
					}
					
					$output.='<tr>
								<td></td>
								<td></td>
								<td style="width:20%"><b>CLASSIFICATION</b></td>
								<td colspan="4" align="left"><b>: '.$degclassres.'</b></td>
							</tr>';
					$output.='<tr>
								<td></td>
								<td></td>
								<td colspan="5" align="left"><b>'.strtoupper($note).'</b></td>
							</tr>';
					for($i=1;$i<=11;$i++)
						{
							$output.='<tr><td></td></tr>';
						}	
					$output.='<tr>
								<td></td>
								<td></td>
								<td style="width:15%"></td>
								<td style="width:20%"></td>
								<td colspan="2" align="right"><img src= "../TCPDF-main/examples/images/CoE_Sign.png" /></td>
								</tr>';		
					$output.='</table>';				
				
		
				$obj_pdf->writeHTML($output);
				// echo $output;
				$output='';
				$obj_pdf->resetColumns();
				
				$obj_pdf->writeHTML($output);
				// echo $output;
				$obj_pdf->resetColumns();
				
				$output='';
		}
	}
		ob_end_clean();
		$filename=$batch.'_'.$dept.'_consolidated.pdf';
		$obj_pdf->Output($filename, 'I');
?>
