<?php
	include "../assets/db/config.php";
	$ass=$_GET['ass'];
	$min=$_GET['min'];
	$batch=$_GET['batch'];
	$branch=$_GET['branch'];
	$reg=array();$index=0;$output='';
	$output.='<table class="table table-hover progress-table text-center">
				<tr>
					<th>Register Number</th>
					<th>Course code</th>
					<th>Action</th><tbody>
				</tr>';
	$sqlStuList="select register_no reg from student_details sd
				WHERE sd.branch_id='".$branch."' and sd.batch='".$batch."';";
	//echo $sqlStuList;
	$exeStuList=mysqli_query($conn,$sqlStuList);
	if($exeStuList->num_rows>0){
		while($resStuList=mysqli_fetch_array($exeStuList)){
			array_push($reg,$resStuList['reg']);
		}
		//Regular Subjects
		$sqlRegularSubList="select ia.register_no reg,ia.course_id cid,c.status,ia.assessment_id,c.assessment_id from internal_assessment ia
						left join condonation c
						on c.register_no=ia.register_no
						where ia.register_no in (".implode(',',$reg).")
						GROUP by ia.register_no
						having ((round(AVG(ia.Overall_Percentage)) >=$min or  c.status=1) 
						and (c.assessment_id=$ass or ia.assessment_id=$ass)) ;";
		//echo $sqlSubList;
		$exeRegularSubList=mysqli_query($conn,$sqlRegularSubList);
		if($exeRegularSubList->num_rows>0){
			while($resRegularSubList=mysqli_fetch_array($exeRegularSubList)){
				$index++;
				$output.='<tr>
							<td><input name="reg_'.$index.'" id="reg_'.$index.'" value='.$resRegularSubList['reg'].' class="form-control" readonly></td>
							<td><input name="cid_'.$index.'" id="cid_'.$index.'" value='.$resRegularSubList['cid'].' class="form-control" readonly></td>
							<td><input type="checkbox" name="act_'.$index.'" id="act_'.$index.'" class="form-control" checked></td>';
				$output.='</tr>';
			}
		}
		else{
			$output.="<tr>
							<td>No Regular subject selected students Appeared</td>
					</tr>";
		}
		//Arrear Subjects
		$sqlArrSubList="select register_no reg,course_id cid from final_assessment
						where register_no in (".implode(',',$reg).") and result like '%fail%' 
						GROUP by register_no,course_id;";
				$exeArrSubList=mysqli_query($conn,$sqlArrSubList);
		if($exeArrSubList->num_rows>0){
			while($resArrSubList=mysqli_fetch_array($exeArrSubList)){
				$index++;
				$output.='<tr>
							<td><input name="reg_'.$index.'" id="reg_'.$index.'" value='.$resArrSubList['reg'].' class="form-control" readonly></td>
							<td><input name="cid_'.$index.'" id="cid_'.$index.'" value='.$resArrSubList['cid'].' class="form-control" readonly></td>
							<td><input type="checkbox" name="act_'.$index.'" id="act_'.$index.'" class="form-control" checked></td>';
				$output.='</tr>';
			}
		}
		else{
			$output.="<tr>
							<td>No Arraer subject selected students Appeared</td>
					</tr>";
		}
	}
	else{
		$output.="<tr>
							<td>No Student in the selected List</td>
					</tr>";
	}
	$output.= '<tr><td id="total" align= "left">The total student is '.$index.'</td></tr>';
	$output.='</table>';
	$output.='<input type="hidden" class="form-control" id="total" name="total" value="'.$index.'">';
	echo $output;
?>