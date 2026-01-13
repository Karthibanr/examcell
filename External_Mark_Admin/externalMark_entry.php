<?php 
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$sub=$_POST['sub'];
	$index=0;
	$start=0;
	$dummy="SELECT dummy_no,mark,register_no FROM `dummy_number` 
			WHERE course_id='$sub' and assessment_id='$ass' 
			order by register_no;";
	$dummyresult=mysqli_query($conn,$dummy);
	$output="<thead>
				<tr>
					<td>S.No</td>
					<td>Dummy Number</td>
					<td>Register Number</td>
					<td>Mark</td>
				</tr>
			</thead>
			<tbody>";
	$index=0;
	if($dummyresult->num_rows!=0){
		while($reg=mysqli_fetch_array($dummyresult)){
			$index++;
					$output.="<tr>
							<td>".$index."</td>";
							
							if($reg['mark']==''){
								$output.="<td><input class='form-control' name='dummy_".$index."' id='dummy_".$index."' value=".$reg['dummy_no']." readonly></td>";
								$output.="<td><input class='form-control' value=".$reg['register_no']." disabled></td>";
								$output.="<td><input class='form-control' name='mark_".$index."' id='mark_".$index."' onchange='return validate(this)' autocomplete='off'></td>";
							}
							else{
								$output.="<td><input class='form-control' name='dummy_".$index."' id='dummy_".$index."' value=".$reg['dummy_no']." disabled></td>";
								$output.="<td><input class='form-control' value=".$reg['register_no']." disabled></td>";
								$output.="<td><input class='form-control' name='mark_".$index."' id='mark_".$index."' value=".$reg['mark']." disabled></td>";
							}
							$output.="</tr>";
							
			}
			}
		else{
			$output .=  '<tr align= "center"><td><P style="color:red">No Students</td></tr><br>';
		}
		$output.= '<tr><td align= "left">The total student is '.$index.'</td></tr>';
		$output.="<input type='hidden' name='total' id='total' value=".$index.">";
		$output.="</tbody>";
		echo $output;
?>