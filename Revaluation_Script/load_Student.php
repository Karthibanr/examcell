<?php
include "../assets/db/config.php";
$reg=$_POST['reg'];
$ass = $_POST['ass'];
$output = '';
$index=0;
$sql="select distinct course_id,fa.register_no r,fa.grade_id,g.grade_letter, 
		final_internal,external_outof80,total, sd.regulation_id,
		r.min_internal from final_assessment fa 
		join student_details sd 
		on sd.register_no=fa.register_no 
		join regulation r 
		on r.regulation_id=sd.regulation_id
		join grade g
		on g.regulation_id=r.regulation_id
		where assessment_id='$ass' and 
		fa.Final_internal >= r.min_internal 
		and fa.register_no='$reg' 
		and g.grade_id=fa.grade_id;";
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
		$output.="<tr>
					<td><input class='form-control' name='ci_".$index."' id='ci_".$index."' value='".$result['course_id']."' readonly></td>
					<td><input class='form-control' type='hidden' name='gi_".$index."' id='gi_".$index."' value='".$result['grade_id']."' readonly>".$result['grade_letter']."</td>
					<td><input class='form-control' type='checkbox' name='select_".$index."' id='select_".$index."'</td>
					<td><input class='form-control' type='hidden' name='in_".$index."' id='in_".$index."' value='".$result['final_internal']."'</td>
					<td><input class='form-control' type='hidden' name='out_".$index."' id='out_".$index."' value='".$result['external_outof80']."'</td>
					<td><input class='form-control' type='hidden' name='tot_".$index."' id='tot_".$index."' value='".$result['total']."'</td>
				</tr>";
		
	}
	$output.="</body>
			</table>
			<br>
			<p> Total number of subjects:".$index."	</p>
			<input type ='hidden' name='total' id='total' value=".$index.">
			<div class='modal-footer'>
				<input type='reset' value='Reset' class='btn btn-secondary'>
                <button type='submit' name='save' id='save' class='btn btn-primary' >Save</button>
            </div>";
	}
	echo $output;

?>
