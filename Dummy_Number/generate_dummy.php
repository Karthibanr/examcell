<?php 
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$date=$_POST['start_date'];
	$sess=$_POST['sess'];
	$sub=$_POST['sub'];
	$index=0;
	$start=0;
	// Get Last Dummy Number
	$maxdummy="select max(dummy_no) m from dummy_number;";
	$maxresult=mysqli_query($conn,$maxdummy);
	while($maxans=mysqli_fetch_array($maxresult)){
		if($maxans['m']!=0){
			$start=(integer)$maxans['m'];
		}
		else{
		$start=200000;
		}
	}
	
	$output="<thead>
				<tr>
					<td>S.No</td>
					<td>Register Number</td>
					<td>Dummy Number</td>
				</tr>
			</thead>
			<tbody>";
	$checksql="select register_no r from external_att 
			where assessment_id='$ass' and course_id='$sub' and attendance=1;";
	$checkdummy=mysqli_query($conn,$checksql);
	$endsql="select * from dummy_number where assessment_id='$ass' 
				and course_id='$sub';";
	$endres=mysqli_query($conn,$endsql);
	if($endres->num_rows!=0)
	{
		$output.= "<script>
                    alert('Dummy Already Genrated for the subject');
              </script>";
	}
	$end=$start+(integer)(($checkdummy->num_rows)-($endres->num_rows));
	$dummy_no=range($start+1,$end);
	shuffle($dummy_no);
	//var_dump($dummy_no);
	$i=0;
	if($checkdummy->num_rows!=0){
		while($reg=mysqli_fetch_array($checkdummy)){
			$dummysql="select * from dummy_number
					where register_no=".$reg['r']." and assessment_id='$ass' 
					and course_id='$sub';";
			$dummystatus=mysqli_query($conn,$dummysql);
			$index++;
			if($dummystatus->num_rows!=0){
			//existing
				while($dummy=mysqli_fetch_array($dummystatus)){
					$output.="<tr>
							<td>".$index."</td>
							<td><input class='form-control' name='reg_".$index."' id='reg_".$index."' disabled value=".$reg['r']."></td>
							<td><input class='form-control' name='dummy_".$index."' id='dummy_".$index."' value=".$dummy['dummy_no']." disabled></td>
							</tr>";
			}
			}
			else{
			// New Entry
				$output.="<tr>
							<td>".$index."</td>
							<td><input class='form-control' name='reg_".$index."' id='reg_".$index."' readonly value=".$reg['r']."></td>
							<td><input class='form-control' name='dummy_".$index."' id='dummy_".$index."' value=".$dummy_no[$i]." readonly></td>
							</tr>";
							$i++;
				}
			}
		}
		else{
			$output .=  '<tr align= "center"><td><P style="color:red">Attendance not marked or no student present for the subject.</td></tr><br>';
		}
		$output.= '<tr><td align= "left">The total student is '.$index.'</td></tr>';
		$output.="<input type='hidden' name='total' id='total' value=".$index.">";
		$output.="</tbody>";
		echo $output;
?>
