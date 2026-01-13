<?php
	include "../assets/db/config.php";
	$ass=$_GET['ass'];
	$exist_date=$_GET['exist_date'];
	$exist_sess=$_GET['exist_sess'];
	$new_date=$_GET['new_date'];
	$new_sess=$_GET['new_sess'];
	$sub=$_GET['sub'];
	$response='';
	if($sub==1){
		$check_date_sql="select t1.register_no from (SELECT register_no 
						FROM `exam_registration` 
					where date='$exist_date' and sess='$exist_sess' and 
					assessment_id='$ass') t1 
					join (select register_no from exam_registration 
					where date='$new_date' and sess='$new_sess' and assessment_id='$ass')
					t2 on t1.register_no=t2.register_no";
	}
	else{
		$check_date_sql="select t1.register_no from (SELECT register_no FROM `exam_registration` 
					where date='$exist_date' and sess='$exist_sess' and assessment_id='$ass' 
					and course_id='$sub') t1 
					join (select register_no from exam_registration where date='$new_date' 
					and sess='$new_sess' and assessment_id='$ass')
					t2 on t1.register_no=t2.register_no";
	}
	$result=mysqli_query($conn,$check_date_sql);
	if($result->num_rows==0)
		$response.='<p align= "center" style="color:green">Click change to change the exam on '.$exist_date.' '.$exist_sess.' to '.$new_date.' '.$new_sess.' </p>
					<script>
						document.getElementById("changeTT").disabled = false;
					</script>';
	else
		$response.='<p align= "center" style="color:red">Conflict - Select another date or session</p>';
	echo $response;
	
?>				