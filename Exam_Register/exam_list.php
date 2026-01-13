<?php
	include "../assets/db/config.php";
	$ass=$_GET['ass'];
	$min=$_GET['min'];
	$batch=$_GET['batch'];
	$branch=$_GET['branch'];
	$output=$output1='';
	$index=$subCount=0;
	$regarray=array();
	$i=0;
	$output.='<table class="table table-hover progress-table text-center">
					<tr>
						<th>Register Number</th>
						<th>Course code</th>
						<th>Action</th>
						<th style="width:2%"></th>
						<th>Total Subject Count</th>
					</tr>';
	// To get regular student Data
		$stusql="select ia.register_no reg from internal_assessment ia 
				join student_details sd on sd.register_no=ia.register_no 
				where sd.branch_id='$branch' and sd.batch='$batch' 
				and ia.assessment_id='$ass'
				GROUP by ia.register_no,ia.assessment_id
				HAVING round(avg(ia.Overall_Percentage),0) >='$min' 
				union 
				select c.register_no from condonation c 
				join student_details sd on sd.register_no=c.register_no 
				where sd.branch_id='$branch' and sd.batch='$batch' 
				and c.assessment_id='$ass' and c.status=1;";
		//echo $stusql;
		$stuexe=mysqli_query($conn,$stusql);
		//Get Details for Passedout students
		$stuPassedout="select fa.register_no reg
						from final_assessment fa
						join student_details sd
						on sd.register_no=fa.register_no
						where sd.branch_id='".$branch."' and sd.batch='".$batch."' and sd.status like '%pass%'
						GROUP by fa.register_no;";
		//echo $stuPassedout;
		$stuPassedoutexe=mysqli_query($conn,$stuPassedout);
		//echo mysqli_num_rows($stuPassedoutexe);
		if(mysqli_num_rows($stuexe)>0 or mysqli_num_rows($stuPassedoutexe)>0)
		{
			while($stures=mysqli_fetch_array($stuexe) or $sturesPassed=mysqli_fetch_array($stuPassedoutexe) )
			{		
				$i=$i+1;
				//echo 	$sturesPassed;
				if(mysqli_num_rows($stuexe)==0){
					$regarray=array($sturesPassed['reg']);
				}
				if(mysqli_num_rows($stuPassedoutexe)==0){
					$regarray=array($stures['reg']);
					// To take the old_new register number if any debbarred/rejoined students
					$regsql="select register_no reg
								from student_details
								where Old_New_regno = '".$regarray[0]."'";
					$regexe=mysqli_query($conn,$regsql);
					// Current student register numbers
					if(mysqli_num_rows($regexe)>0)
					{
						while($regres=mysqli_fetch_array($regexe))
						{
							array_push($regarray,$regres['reg']);
						}
					}
				}

				//Passedout register numbers
				if($i<=mysqli_num_rows($stuPassedoutexe))
				{		//echo "hi";
						array_push($regarray,$sturesPassed['reg']);

				}
				//print_r($regarray);
				//To get regular subjects
				$regularsubsql="select course_id cid,type tc
									from internal_assessment 
									where register_no in (".implode(',',$regarray).")
									and assessment_id='".$ass."';";
				//echo $regularsubsql;
				$regularsubexe=mysqli_query($conn,$regularsubsql);
				//To get arrear subjects
				$arrearsubsql="select course_id cid,register_no,type_course tc
									from final_assessment 
									where register_no in (".implode(',',$regarray).")
									and result not like '%pass%' and type_course is NULL
									group by register_no,course_id,type_course;";
//echo $arrearsubsql;
				/*$arrearsubsql="select course_id cid,register_no
									from final_assessment 
									where register_no in (".implode(',',$regarray).")
									and result not like '%pass%'
									group by register_no,course_id";*/
				//echo $arrearsubsql;
				$arrearsubexe=mysqli_query($conn,$arrearsubsql);
				$total=mysqli_num_rows($regularsubexe)+mysqli_num_rows($arrearsubexe);
				//echo $total;
				$subindex=0;
				$index++;
							if(mysqli_num_rows($regularsubexe)>0)
							{
								while($regularres=mysqli_fetch_array($regularsubexe)){
									if($subindex==0){
										$output.='<tr>
													<td rowspan="'.$total.'"><input name="reg_'.$index.'" id="reg_'.$index.'" value='.$regarray[0].' class="form-control" readonly></td>
													<td><input name="cid_'.$index.'_'.$subindex.'" id="cid_'.$index.'_'.$subindex.'" value='.$regularres["cid"].' class="form-control" readonly></td>
													<td><input type="checkbox" name="act_'.$index.'_'.$subindex.'" id="act_'.$index.'_'.$subindex.'" class="form-control" checked  ></td>
													<td><input name="ctype_'.$index.'_'.$subindex.'" id="ctype_'.$index.'_'.$subindex.'" value="'.$regularres["tc"].'" class="form-control"  ></td>
													<td rowspan="'.$total.'"><input name="tot_'.$index.'" id="tot_'.$index.'_'.$subindex.'" value='.$total.' class="form-control" readonly></td>
												</tr>';
									}
									else{
										$output.='<tr>
													<td><input name="cid_'.$index.'_'.$subindex.'" id="cid_'.$index.'_'.$subindex.'" value='.$regularres["cid"].' class="form-control" readonly></td>
													<td><input type="checkbox" name="act_'.$index.'_'.$subindex.'" id="act_'.$index.'_'.$subindex.'" class="form-control" checked ></td>
													<td><input name="ctype_'.$index.'_'.$subindex.'" id="ctype_'.$index.'_'.$subindex.'" value="'.$regularres["tc"].'" class="form-control" ></td>
												</tr>';
									}
									$subCount++;
									$subindex++;
								}
							}
							if(mysqli_num_rows($arrearsubexe)>0)
							{
								while($regularres=mysqli_fetch_array($arrearsubexe)){
									if($subindex==0){
										$output.='<tr>
													<td rowspan="'.$total.'"><input name="reg_'.$index.'" id="reg_'.$index.'" value='.$regarray[0].' class="form-control" readonly></td>
													<td><input name="cid_'.$index.'_'.$subindex.'" id="cid_'.$index.'_'.$subindex.'" value='.$regularres["cid"].' class="form-control" readonly></td>
													<td><input type="checkbox" name="act_'.$index.'_'.$subindex.'" id="act_'.$index.'_'.$subindex.'" class="form-control" checked ></td>
													<td><input name="ctype_'.$index.'_'.$subindex.'" id="ctype_'.$index.'_'.$subindex.'" value="'.$regularres["tc"].'" class="form-control"  hidden></td>
													<td rowspan="'.$total.'"><input name="tot_'.$index.'" id="tot_'.$index.'" value='.$total.' class="form-control" readonly></td>
												</tr>';
									}
									else{
										$output.='<tr>
													<td><input name="cid_'.$index.'_'.$subindex.'" id="cid_'.$index.'_'.$subindex.'" value='.$regularres["cid"].' class="form-control" readonly></td>
													<td><input type="checkbox" name="act_'.$index.'_'.$subindex.'" id="act_'.$index.'_'.$subindex.'" class="form-control" checked ></td>
													<td><input name="ctype_'.$index.'_'.$subindex.'" id="ctype_'.$index.'_'.$subindex.'" value="'.$regularres["tc"].'" class="form-control"  hidden></td>
												</tr>';
									}
									$subCount++;
									$subindex++;
								}
							}

			}
		}
		else{
			$output.='<tr><td>Zero student or zero subjects</td></tr>';
		}
	$output1.='<table class="table table-hover progress-table text-center">';
	$output1.= '<tr><td id="total" align= "left">Total student count:'.$index.'</td>
					<td id="total" align= "left">Total subject count:'.$subCount.'</td></tr>
				</table>';
	$output.='<input type="hidden" class="form-control" id="total" name="total" value="'.$index.'">
			</table>';
	echo $output1.$output;
?>
