<?php
	include "../assets/db/config.php";
	$ass=$_GET['ass'];
	$min=$_GET['min'];
	$batch=$_GET['batch'];
	$branch=$_GET['branch'];
	//echo "<script>alert('hi');</script>";
	$output='';
	$index=0;
	$reg=array();
	//if(isset($_GET['submit'])){
		// To get regular student Data
		$sql="select ia.register_no reg,c.status,c.assessment_id from internal_assessment ia
				Left join condonation c on ia.register_no=c.register_no
				join student_details sd
				on sd.register_no=ia.register_no
				WHERE (ia.assessment_id=$ass or c.assessment_id=$ass) and sd.branch_id='$branch' and sd.batch='$batch'
				GROUP by ia.register_no
				having round(AVG(ia.Overall_Percentage)) >=$min or  c.status=1 ;";
				/*$sql="select ia.register_no reg,c.status from internal_assessment ia
				Left join condonation c on ia.register_no=c.register_no
				join student_details sd
				on sd.register_no=ia.register_no
				WHERE ia.assessment_id=$ass and sd.branch_id='$branch' 
				and sd.batch='$batch' and (ia.Overall_Percentage>=$min or c.status=1)
				GROUP by ia.register_no;";
				echo $sql;*/
		$output.='<table id="myTable" class="table table-hover progress-table text-center">
					<th>Register Number</th>
					<th>Course code</th>
					<th>Action</th><tbody>';
					
		$result=mysqli_query($conn,$sql);
		// To get arrear list for passedout student  data
					$sqlarr="Select sd.register_no reg from final_assessment fa
						join student_details sd
						on fa.register_no=sd.register_no
						where sd.branch_id='$branch' and sd.batch='$batch' 
						and sd.status like '%passed%' and fa.result like 'fail' 
						group by fa.register_no,fa.course_id;"; 
					//echo $sqlarr;
				$resultarr=mysqli_query($conn,$sqlarr);
		
		if($result->num_rows>0 or $resultarr->num_rows>0){
			while($row=mysqli_fetch_array($result)){
				array_push($reg,$row['reg']);
			}
								while($resarr=mysqli_fetch_array($resultarr)){
						array_push($reg,$resarr['reg']);
					}
			
			
	
			$sqlre="select register_no,course_id,assessment_id from internal_assessment
					where assessment_id=$ass and register_no in(".implode(",",$reg).");";
			//echo $sqlre;
			
			$sqlexe=mysqli_query($conn,$sqlre);
			while($sqlres=mysqli_fetch_array($sqlexe)){
				$index++;
				$output.='<tr>
							<td><input name="reg_'.$index.'" id="reg_'.$index.'" value='.$sqlres['register_no'].' class="form-control" readonly></td>
							<td><input name="cid_'.$index.'" id="cid_'.$index.'" value='.$sqlres['course_id'].' class="form-control" readonly></td>
							<td><input type="checkbox" name="act_'.$index.'" id="act_'.$index.'" class="form-control" checked></td>';
				$output.='</tr>';
			}
			$sqlre="select register_no,course_id from final_assessment
					where register_no in(".implode(",",$reg).") and
					result like '%fail%' 
					group by register_no,course_id;";
			/*$sqlre="select register_no,course_id,assessment_id from final_assessment
					where assessment_id=$ass-1 and register_no in(".implode(",",$reg).");";*/
			//echo $sqlre;
			
			$sqlexe=mysqli_query($conn,$sqlre);
			while($sqlres=mysqli_fetch_array($sqlexe)){
				$index++;
				$output.='<tr>
							<td><input name="reg_'.$index.'" id="reg_'.$index.'" value='.$sqlres['register_no'].' class="form-control" readonly></td>
							<td><input name="cid_'.$index.'" id="cid_'.$index.'" value='.$sqlres['course_id'].' class="form-control" readonly></td>
							<td><input type="checkbox" name="act_'.$index.'" id="act_'.$index.'" class="form-control" checked></td>';
				$output.='</tr>';
			}
				/*$sqlar="SELECT register_no,course_id from final_assessment fa
						join student_details sd
						on sd.register_no=fa.register_no
						WHERE result='fail' and assessment_id=$ass-1 and sd.branch_id='$branch' and sd.batch='$batch' ;";
				echo $sqlar;
				$arrexe=mysqli_query($conn,$sqlar);
				while($arrres=mysqli_fetch_array($arrexe)){
				$index++;
				$output.='<tr>
							<td><input name="reg_'.$index.'" id="reg_'.$index.'" value='.$arrres['register_no'].' class="form-control" readonly></td>
							<td><input name="cid_'.$index.'" id="cid_'.$index.'" value='.$arrres['course_id'].' class="form-control" readonly></td>
							<td><input type="checkbox" name="act_'.$index.'" id="act_'.$index.'" class="form-control" checked></td>';
				$output.='</tr>';
			}
			*/
			$output.='</tbody></table>';
		}
		else{
				$output.='zero';
		}
		$output.= '<tr><td id="total" align= "left">The total student is '.$index.'</td></tr>';
	$output.='<input type="hidden" class="form-control" id="total" name="total" value="'.$index.'">';
	echo $output;
?>		
