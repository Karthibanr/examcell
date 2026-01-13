<?php
	include "../assets/db/config.php";
	$batch=$_POST['batch'];
	$dept=$_POST['dept'];
	//echo "HI";
	//echo $_POST['ass'];
	$ass=$_POST['ass'];
	$output='';
	$index=0;
	$output.='<thead><tr>										
					<th scope="col">RegisterNo</th>
					<th scope="col">Student Name</th>
					<th scope="col">Attendance %</th>
					<th scope="col">Status(unchecked=unpaid)</th>                                                      
                      </tr>
			</thead>';
	$sql="select s.register_no reg,concat(first_name,concat(' ' ,last_name)) as fn,c.Overall_Percentage percentage,c.status status from student_details s 
			join condonation c on c.register_no=s.register_no
			WHERE s.batch='$batch' and s.branch_id='$dept' and c.assessment_id='$ass' 
			order by s.register_no;";
//echo $sql;
	$result = mysqli_query($conn, $sql);
	if($result->num_rows!=0){
		while ($row = mysqli_fetch_array($result)) {
			$index++;
			$output.='<tr><td><input class="form-control" name="reg_'.$index.'" id="reg_'.$index.'" value='.$row["reg"].' readonly></td><td style="text-align:left">'.$row["fn"].'</td></td><td>'.$row["percentage"].'</td><td>';
			if($row["status"]==0){
				$output.='<input type="checkbox" class="form-control" id="s_'.$index.'" name="s_'.$index.'">';
			}
			else{
				$output.='<input type="checkbox" class="form-control" id="s_'.$index.'" name="s_'.$index.'" checked>';
			}
			$output.='</td></tr>';
		}
	}
	else{
		$output.= '<tr><td align= "center" style="color:red">***No students in the list</td></tr>';
	}
	$output.= '<tr><td id="totalsum" align= "left">The total student is '.$index.'</td></tr>';
	$output.='<input type="hidden" class="form-control" id="total" name="total" value="'.$index.'">';
	echo $output;
?>				
