<?php
include "../assets/db/config.php";
$c_id=$_POST['c_id'];
$ass = $_POST['ass'];
$output = '';
$index=0;
$sql="select register_no r,a_internal inter,N_External 
		from revaluation where assessment_id='$ass' 
		and course_id='$c_id' and valuation=1";
	$res=mysqli_query($conn,$sql);
	if($res->num_rows!=0)
	{
		while($result=mysqli_fetch_array($res))
		{
			$reg=$result['r'];
			$internal=$result['inter'];
			$dumsql="select dummy_no d from dummy_number 
						where register_no='$reg' and assessment_id='$ass' and course_id='$c_id';"; 
			$dumexe=mysqli_query($conn,$dumsql);
			if($dumexe->num_rows!=0){
				$output.="<table class='table table-hover progress-table text-center'>
								<thead>
									<tr>
										<td></td>
										<td></td>
										<td>Dummy Number</td>
										<td>Mark</td>
									</tr>
								</thead>
								<tbody>";
				while($dumres=mysqli_fetch_array($dumexe)){
					$index++;
					$output.="<tr>
						<td><input type='hidden' class='form-control' name='reg_".$index."' id='reg_".$index."' value='$reg' readonly></td>
						<td><input type='hidden' class='form-control' name='in_".$index."' id='in_".$index."' value='$internal' readonly></td>
						<td><input class='form-control' name='dum_".$index."' id='dum_".$index."' value=".$dumres['d']." readonly></td>
						<td><input class='form-control' name='mark_".$index."' id='mark_".$index."' value='".$result['N_External']."'></td>
						</tr>";
				}
			}			
		}
		$output.="</tbody>
				</table>
				<br>
				<p> Total number of students:".$index."	</p>
				<input type ='hidden' name='total' id='total' value=".$index.">
				<div class='modal-footer'>
					<input type='reset' value='Reset' class='btn btn-secondary'>
					<button type='submit' name='save' id='save' class='btn btn-primary' >Save</button>
				</div>";
	}
	echo $output;
 
?>
