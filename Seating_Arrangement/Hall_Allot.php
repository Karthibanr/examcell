<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	$ass=$_GET['ass'];
	$date=$_GET['start_date'];
	$sess=$_GET['sess'];
	$index=0;
	$output='';
	$selstud="select * from exam_registration where assessment_id='$ass' and date='$date' and sess='$sess';";
	$studres=mysqli_query($conn,$selstud);
	$studCount=$studres->num_rows;
	if($studres->num_rows==0){
		$output.="<p>No exams schedued on the specified date and session</p>";
	}	
	else{
		$output.="<table class='table table-hover progress-table text-center' border='1'><thead>";
		$output.="<tr>
					<td>Student Count</td>
					<td>Select halls</td>
					<td>Selected capacity</td>
				</tr>
				</thead>";
		$output.="<tr>
					<td><input class='form-control' name='studCount' id='studCount' value='$studCount' readonly /></td> <td>";
		$selhalls="select HallName hn,seatCapacity sc,`row`,`col` from hall";

		$hallsexe=mysqli_query($conn,$selhalls);
		$index=0;
		while($hallres=mysqli_fetch_array($hallsexe)){
			$index++;
			$output.="<div style='display:flex'><input class='form-control' name='hallNum_".$index."' id='hallNum_".$index."' value='".$hallres['hn']."' style='width:25%' readonly />";
			$output.='<input style="width:20%" type="checkbox" class="form-control" id="s_'.$index.'" name="s_'.$index.'" onchange="studHallCount(this)" value='.$hallres['sc'].'>';		
			$output.=$hallres['sc']."</div>";
		}
		$output.="</td>
				<td >
				<input class='form-control' name='selectCap' id='selectCap' value='0' readonly />
				</td>
				 </tr>";
		
		$output.="</table>";
	}
	$output.='<input type="hidden" class="form-control" id="ass" name="ass" value="'.$ass.'">';
	$output.='<input type="hidden" class="form-control" id="date" name="date" value="'.$date.'">';
	$output.='<input type="hidden" class="form-control" id="sess" name="sess" value="'.$sess.'">';
	$output.='<input type="hidden" class="form-control" id="totHalls" name="totHalls" value="'.$index.'">';
	echo $output;	
	//echo 'PDF';
?>
