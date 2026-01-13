<?php
include "../assets/db/config.php";
$reg=$_POST['reg'];
$ass = $_POST['ass'];
$index=0;
$output="";
$sql="select register_no r,course_id,a_internal,
		a_external,a_total,a_grade_id 
		from revaluation
		where assessment_id='$ass' and register_no='$reg';";
		//echo $sql;
	$res=mysqli_query($conn,$sql);
	if($res->num_rows!=0)
	{
		$output.="<table class='table table-hover progress-table text-center'>
					<thead>
						<tr>
							<th>Course ID</th>
							<th>Grade ID</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>";
	while($result=mysqli_fetch_array($res))
	{
		$index++;
		$checksql="select valuation 
					from revaluation 
					where register_no='".$reg."' and course_id='".$result['course_id']."' and assessment_id='".$ass."';";
		$checkexe=mysqli_query($conn,$checksql);
		$checkres=mysqli_fetch_row($checkexe);
		$output.="<tr>
					<td><input class='form-control' name='ci_".$index."' id='ci_".$index."' value='".$result['course_id']."' readonly></td>
					<td><input class='form-control' name='gi_".$index."' id='gi_".$index."' value='".$result['a_grade_id']."' readonly></td>";
					if($checkres[0]==1){
						$output.="<td><input class='form-control' type='checkbox' name='select_".$index."' id='select_".$index."' checked></td>";
					}
					else{
						$output.="<td><input class='form-control' type='checkbox' name='select_".$index."' id='select_".$index."'></td>";
					}
					$output.="<td><input class='form-control' type='hidden' name='in_".$index."' id='in_".$index."' value='".$result['a_internal']."'</td>
				</tr>";
		
	}
	$output.="</tbody>
			</table>
			<br>
			<p> Total number of subjects:".$index."	</p>
			<input type ='hidden' name='total' id='total' value=".$index.">
			<div class='modal-footer'>
				<input type='reset' value='Reset' class='btn btn-secondary'>
                <button type='submit' name='save' id='save' class='btn btn-primary' >Save</button>
            </div>";
	}
	else{
		$output.="<p style='color:red;text-align:center;'>Specified Student did not apply for Photocopy of the Script</p>";
	}
	echo $output;

?>
