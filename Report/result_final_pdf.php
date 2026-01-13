<?php
	include "../assets/db/config.php";
	require_once('../TCPDF-main/tcpdf.php');  


	$clickCheck=$_POST['clickCheck'];
	
	$obj_pdf = new TCPDF('l', 'mm', 'A3', true, 'UTF-8', false);
	$obj_pdf->setEqualColumns(1, 1000);
	$obj_pdf->SetCreator(PDF_CREATOR);	
	$obj_pdf->SetPrintHeader(false);	 
	$obj_pdf->SetPrintFooter(false);
	$tableName='';
	if($clickCheck ==1)
	{
		$obj_pdf->SetTitle("Overall Result - Before Revaluation"); 
		$tableName="final_assessment";
		$colName="grade_id";
		$title="Overall Result - Before Revaluation";
	}		
	else if ($clickCheck ==2)
	{
		$obj_pdf->SetTitle("Revaluation Result");  
		$tableName="revaluation";
		$colName="N_grade_id";
		$title="Revaluation Result";
	}
	else 
	{
		$obj_pdf->SetTitle("Overall Result - After Revalution");
		$tableName="final_assessment";
		$colName="grade_id";
		$title="Overall Result - After Revalution";
	}
	
	$obj_pdf->SetAutoPageBreak(TRUE, 0);	 
    $obj_pdf->SetFont('times', '', 10); 		
	$batch=$_POST['batch'];
	$branch=$_POST['branch'];
	$ass=$_POST['ass'];
	
	
	$subarray='';
	$count=$row=0;
	$output='<br><br><br><br><br>';
	$asssql='select assessment_name from assessment 
				where assessment_id='.$ass;
	$assexe=mysqli_query($conn,$asssql);
	$assres=mysqli_fetch_row($assexe);
	$assname=$assres[0];
	$dept='';
	$batch_file='';
	$subsql='select distinct bc.course_id cid,bc.semester_no sem,
			concat(p.programme_name,concat(" ",b.branch_name)) pname,
			ba.batchyear batchy,right(r.regulation_name,4) rn 
			from branch_course bc
			join branch b
			on b.branch_id=bc.branch_id
			join programme p
			on p.programme_id=b.programme_id
			join batches ba
			on ba.batchcode=bc.batch_code
			join regulation r
			on r.regulation_id=ba.regulationid
			where bc.branch_id="'.$branch.'" and bc.batch_code="'.$batch.'"
			order by bc.semester_no,bc.course_id';
	//echo $subsql;
	$subexe=mysqli_query($conn,$subsql);
	if(mysqli_num_rows($subexe)>0){
		$row=mysqli_num_rows($subexe);
		$sem=0;
		while($subres=mysqli_fetch_array($subexe) or $count==$row)
		{
			if($subres["sem"]!=$sem or $count==$row)
			{
				if($subres["sem"]!=1)
				{
					$output.='</tr>';
					$stusql='select register_no reg, nregister_no nreg_Num
							from student_details
							where branch_id="'.$branch.'" 
							and batch="'.$batch.'"';
					$stuexe=mysqli_query($conn,$stusql);
					if(mysqli_num_rows($stuexe)>0)
					{
						// List of student branch and batch wise
						while($stures=mysqli_fetch_array($stuexe))
						{
							$sublistsql='select *,
										(CASE
											when g.start=-1
												then concat(g.grade_letter,concat("-",g.result))
											else g.grade_letter
										END) gl
										from '.$tableName.' fa
										join grade g
										on g.grade_id=fa.'.$colName.'
										where register_no="'.$stures["reg"].'" 
										and assessment_id="'.$ass.'" 
										and fa.course_id in('.substr($subarray,0,-1).')
										order by course_id';
						
							//echo $sublistsql;
							$sublistexe=mysqli_query($conn,$sublistsql);
							if(mysqli_num_rows($sublistexe)>0)
							{
								$output.='<tr>
											<td>'.$stures["nreg_Num"].'</td>';
								$subresult=array();
								$graderesult=array();
								while($sublistres=mysqli_fetch_array($sublistexe))
								{
									array_push($subresult,$sublistres["course_id"]);
									array_push($graderesult,$sublistres["gl"]);
								}
								$subarraytemp=explode(",",substr($subarray,0,-1));
								$index=$compindex=0;
								for(;$index<count($subresult);$index++)
								{
									while(($compindex<count($subarraytemp)) and (substr($subarraytemp[$compindex],1,-1) != $subresult[$index]))
									{
										$output.='<td></td>';
										$compindex++;
									}
									$output.='<td align="center">'.$graderesult[$index].'</td>';
									$compindex++;
								}
								while($compindex<count($subarraytemp)){
									$output.='<td></td>';
									$compindex++;
								}
								$output.='</tr>';
								
							}
						}
						$coursesql='select distinct course_name ,course_id from course
												where course_id in ('.substr($subarray,0,-1).');';
								$courseexe=mysqli_query($conn,$coursesql);
								if(mysqli_num_rows($courseexe)>0){
									$output.='</table><table><tr><td colspan="4"></td></tr><tr>';
									$index=0;
									while($courseres=mysqli_fetch_array($courseexe)){
										if($index==4){
											$index=0;
											$output.='</tr><tr>';
										}
										$output.='<td >'.$courseres["course_id"].'-'.$courseres["course_name"].'</td>';
										$index++;								
									}
									
									while($index<3){
										$output.='<td></td>';
										$index++;
									}
									$output.='</tr><tr><td style="color:red">RA* - ABSENT</td>';
									$index++;
								}
								$subarray='';
								$output.='</tr></table>';
								$output.='<br><br><br>
								<table>
									<tr style="text-align:center;font-weight:bold;font-size:16px">
										<td>Controller of Examinations</td>
										<td>Principal</td>
										<td>University Nominee</td>
									</tr>
								</table>';
								$obj_pdf->AddPage();
								$obj_pdf->writeHTML($output);
								$output='<br><br><br><br><br>';
					}
				}
				$sem=$subres["sem"];
				if($count!=$row){
				//$output.=$count.' $ '.$row;
				$output.='<table border="0"  cellpadding="4">';
				$output.='<tr align="center">
						<td style="width:10%">
							<img src="../TCPDF-main/examples/images/SIETLogo.png" height="60" width="60"/>
						</td>
						<td style="width:90%">
							<h1>Sri Shakthi Institute of Engineering and Technology <br>
							Coimbatore-62 <br>
							[An Autonomous Institution ]
							</h1>
						<h2>'.$title.'</h2>
							</td>
						</tr>
						</table>';
				$dept=$subres["pname"];
				$batch_file= $subres["batchy"];
				$output.='<table border="0"  cellspacing="0" cellpadding="4">
							<tr align="center">
								<th style="width:30%"> Degree & Branch: '.$subres["pname"].'</th>
								<th style="width:20%">Batch: '.$subres["batchy"].'</th>
								<th style="width:20%">Regulation: '.$subres["rn"].' </th>
								<th style="width:10%">Semester: '.$sem.'</th>
								<th style="width:20%">Month & Year of Examination: '.$assres[0].'</th>
							</tr>
							</table>';
				$output.='<table border="1" cellspacing="0" cellpadding="4">
							<tr>
								<th align="center">Register Number</th>';
				}
				else{
					$output.='<table border="0">
								<tr>';
				}

			}
			$output.='<th align="center">'.$subres["cid"].'</th>';
			$subarray.="'".$subres["cid"]."',";
			$count++;
		}
		if($count<$row)
		{
		$output.='</tr></table>';
		$obj_pdf->AddPage();
		$obj_pdf->writeHTML($output);
		$output='<br><br><br><br><br>';
		}
		echo $output;;
	}
	
	ob_end_clean();
	$filename=$batch_file.'_'.$dept.'_'.$assname.'_'.$title.'.pdf';
	$obj_pdf->Output($filename, 'D');
?>
