<?php
	include "../assets/db/config.php";// Use connection variable as $conn
	$batch=$_POST['batch'];
	$dept=$_POST['dept'];
	$ass=$_POST['ass'];
	$sub=$_POST['sub'];
	$output='';
	$index=0;
	$stusql="select er.register_no reg, nregister_no nregNumber 
				from exam_registration er
				join student_details sd
				on sd.register_no=er.register_no
				where branch_id='$dept' and batch='$batch' and
				er.course_id='$sub' and er.Type not like '%THE%' 
				and er.assessment_id='$ass';";
	$result=mysqli_query($conn,$stusql);
	if($result->num_rows!=0){
		$output.="<table class='table table-hover progress-table text-center'>
				<thead>
					<th>Register Number</th>
					<th>Mark</th>
				</thead>
				<tbody>";
		while($regno=mysqli_fetch_array($result)){
			$index++;
			$checksql="select register_no reg, mark
						from final_lab_marks
						where course_id='$sub' and assessment_id='$ass'
						and register_no='".$regno['reg']."';";
			$checkexe=mysqli_query($conn,$checksql);
			if($checkexe->num_rows != 0){
				while($checkres=mysqli_fetch_array($checkexe)){
					$output.="<tr>
						<td>
					<input class='form-control' id='rego_$index' name='rego_$index' value=".$regno['reg']." hidden>
					<input class='form-control' id='regn_$index' name='regn_$index' value=".$regno['nregNumber']." disabled>
						</td>
						<td>
							<input type='number' class='form-control' id='mark_$index' name='mark_$index' value='".$checkres['mark']."' disabled></input>
						</td>
					</tr>";
				}
			}
			else{
			$output.="<tr>
						<td>
				<input class='form-control' id='rego_$index' name='rego_$index' value=".$regno['reg']." readonly hidden></input>
				<input class='form-control' id='regn_$index' name='regn_$index' value=".$regno['nregNumber']." readonly></input>
						</td>
						<td>
							<input type='number' class='form-control' id='mark_$index' name='mark_$index' min=-1 max=100 oninput=validate(this);></input>
						</td>
					</tr>";
		}

			}
					$output.="</tbody>
				</table>";
	}


	else{
		$output.="<p style='color:red;text-align:center' >No Student registered for the examination in the selected Department or batch or course</p>";
	}
	$output.="<div>
	<p align='left'><b>Total number of students:$index</b></p>
	<input type='hidden' id='total' name='total' value=$index readonly>";
	echo $output;
?>
