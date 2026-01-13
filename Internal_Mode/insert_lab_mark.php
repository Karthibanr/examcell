<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$sub=$_POST['sub'];
	$total=$_POST['total'];
	$success=$fail=0;
	$gradeid=$rid=$internal=$pass=0;
	$intotinternal=$intotal=0;
	$result='';
	// To get Regulation Related informations
	$regulationsql="select r.regulation_id rid,attendance att,assignment assign,
					internal inter,external exter,pass,min_internal mini,
					min_external mine,max_attempts_int maxin
					from batches b
					join regulation r
					on r.regulation_id=b.RegulationId
					where BatchCode='$batch';";
	$regulationexe=mysqli_query($conn,$regulationsql);
	if($regulationexe->num_rows!=0){
		while($regulationres=mysqli_fetch_array($regulationexe)){
			$rid=$regulationres['rid'];
			$pass=$regulationres['pass'];
		}
	}
	for($i=1;$i<=$total;$i++){
		if((isset($_POST['mark_'.$i])) and ($_POST['mark_'.$i]!='')){
		$mark=trim($_POST['mark_'.$i]);
		$reg=trim($_POST['reg_'.$i]);
		//Absent for Examination
			if($mark==-1){
				$intotal=0;
				$checkgrade=-1;
			}
			//Present for Examination
			else{
				$intotal=$mark;
			}
			//Calculate grade
			if($mark!=-1){
				$checkgrade=$mark;
			}

			$gradesql="select grade_id from grade
						where regulation_id='$rid' and 
						start<='$checkgrade' and end>='$checkgrade';";
			$graderes=mysqli_query($conn,$gradesql);
			$row = mysqli_fetch_row($graderes);
			$gradeid=$row[0];
			//Calculate result
			if($intotal<$pass )
			{
				$result='fail';
			}
			else
			{
				$result='pass';
			}
			$insertsql="insert into final_assessment
					(register_no,course_id,External_outof100,total,assessment_id,grade_id,result)
					values
					('$reg','$sub','$intotal','$intotal','$ass','$gradeid','$result');"	;
			
			if(mysqli_query($conn,$insertsql)){
				$success++;
			}
			else{
			$fail++;
			}
		}
	}
	echo "<script>
				alert('Success: ".$success."  Fail: ".$fail."');
			window.location.href = 'index.php';	
			</script>";
			
?>