<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	$ass=$_GET['ass'];
	//echo "HI";
	$date=$_GET['start_date'];
	$sess=$_GET['sess'];
	$sub=$_GET['sub'];
	$output="";
	$index=0;
	$sql="select * from external_att where assessment_id=$ass and course_id='$sub'";
	$res=mysqli_query($conn,$sql);
	if($res->num_rows==0){
	$output.="<p>".$_GET['sub']."</P><thead><tr><td>Register Number</td><td>Student Name</td><td>Attendance</td></tr></thead>";
	$sql="select er.register_no r,concat(first_name,concat(' ',last_name)) fn from exam_registration er
			join student_details sd
			on sd.register_no=er.register_no
			where assessment_id='$ass' and date='$date' and sess='$sess' and course_id='$sub';";
	$result=mysqli_query($conn,$sql);
	if($result->num_rows!=0){
	while($ans=mysqli_fetch_array($result))
	{
		$index++;
		$output.="<tr><td><input class='form-control' name=reg_".$index." id=reg_".$index." value=".$ans['r']." readonly /></td><td>".$ans['fn']."</td><td><input type='checkbox' id=s_".$index." name=s_".$index." checked></td></tr>";
	}
	}
	else{
		$output.="No students";
	}
	$output.= '<tr><td id="total" align= "left">The total student is '.$index.'</td></tr>';
	$output.='<input type="hidden" class="form-control" id="total" name="total" value="'.$index.'">';
	echo $output;
	//echo $sql;
	}
	else{
			echo "<script>alert('Attendance already entered')</script>";
		}
?>