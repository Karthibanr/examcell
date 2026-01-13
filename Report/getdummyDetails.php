<?php
	include "../assets/db/config.php";
	$assid=$_POST['aid'];
	$output='';
	$query="select count(*) total, 
		sum(case when mark is not null then 1 else 0 end) Mark_Entered,
		sum(case when mark is null then 1 else 0 end) Mark_Not_Entered 
		from dummy_number 
		where assessment_id='$assid' ;";
	$execute=mysqli_query($conn,$query);
	if($execute->num_rows>0){
		while($ans=mysqli_fetch_array($execute)){
			$total=$ans["total"];
			$marked=$ans["Mark_Entered"];
			$notmarked=$ans["Mark_Not_Entered"];
		}
		
	}
	$output.='<tr><td colspan="5"><h4>Dummy Generated Details</h4></td></tr>';
	$output.='<tr>
				<td colspan="2">Total</td>
				<td colspan="2">Mark Entered</td>
				<td colspan="1">Mark not Entered </td>
				</tr>';
	$output.='<tr>
				<td colspan="2">'.$total.'</td>
				<td colspan="2">'.$marked.'</td>
				<td colspan="1">'.$notmarked.'</td>
				</tr>';
	$query="select distinct(course_id) Mark_Not_Entered 
			from dummy_number 
			where assessment_id='$assid' and mark is null;";
		$execute=mysqli_query($conn,$query);
		$result='';
		$count=0;
			if($execute->num_rows>0){
				while($ans=mysqli_fetch_array($execute)){
					$result.=$ans["Mark_Not_Entered"].',';
					$count++;
					if($count%5==0)
						$result.='<br/>';
				}
				$output.='<tr>
				<td> Subject Marks Not Entered details:</td>
							<td colspan="4"><h4>'.$result.'</h4></td>
							</tr>';
				
			}
	echo $output;

	
?>
