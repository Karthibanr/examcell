<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$sub=$_POST['sub'];
	$total=$_POST['total'];
	$success=$fail=0;
	$gradeid=$rid=$att=$assign=$internal=$external=$pass=$mininternal=$minexternal=$maxattempts=0;
	$inatt=$inassign=$ininternal=$intotinternal=$inexternal=$intotexternal=$intotal=0;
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
			$att=$regulationres['att'];
			$assign=$regulationres['assign'];
			$internal=$regulationres['inter'];
			$external=$regulationres['exter'];
			$pass=$regulationres['pass'];
			$mininternal=$regulationres['mini'];
			$minexternal=$regulationres['mine'];
			$maxattempts=$regulationres['maxin'];
		}
	}
	for($i=1;$i<=$total;$i++){
		
		$mark=trim($_POST['mark_'.$i]);
		$reg=trim($_POST['reg_'.$i]);
		if($mark!=null){
			//If mark entered Checks for number of apperance for the subject by specific register number
			$attemptsql="select * from final_assessment
						where register_no='$reg' and course_id='$sub';";
			$attemptexe=mysqli_query($conn,$attemptsql);
			if($attemptexe->num_rows>0){
				$attempt=$attemptexe->num_rows;
				//Arrear and exceeded max internal attempts
				if($attempt>$maxattempts){
					$inassign=$inatt=$ininternal=0;
					//$intotexternal=$mark;
				}
				//Arrear not exceeded max internal attempts
				else{
					$attemptres = mysqli_fetch_row($attemptexe);
					//$inatt=$attemptres[0];
					//$inassign=$attemptres[1];
					$ininternal=$attemptres[2];
				}
			}
			else{
				//Regular lab entry
				$intersql="select total_assignment ta,Overall_Percentage op,
							Overall_internal20 oi from internal_assessment
							where register_no='$reg' 
							and course_id='$sub';";
				$interexe=mysqli_query($conn,$intersql);
				if($interexe->num_rows!=0){
					while($interres=mysqli_fetch_array($interexe)){
						//$inassign=($interres['ta']/100)*$assign;
						//$inatt=($interres['op']/100)*$att;
						$ininternal=($interres['oi']/100)*($internal+$att+$assign);
					}
				}
			}
			//Absent for Examination
			if($mark==-1){
				$inexternal=$intotexternal=0;
				$checkgrade=-1;
			}
			//Present for Examination
			else{
				$inexternal=$mark;
				$intotexternal=($mark/100)*$external;
			}
			//Calculate final internal and external
			$infinalinternal=$ininternal;//$inatt+$inassign+$ininternal;
			$infinalexternal=$intotexternal;
			$intotal=round($infinalinternal+$infinalexternal);
			
			//Calculate grade
			if($mark!=-1){
				$checkgrade=$intotal;
			}
			$gradesql="select grade_id from grade
						where regulation_id=".$rid." and 
						start<=".$checkgrade." and end>=".$checkgrade.";";
			//echo $gradesql;
			$graderes=mysqli_query($conn,$gradesql);
			$row = mysqli_fetch_row($graderes);
			$gradeid=$row[0];
			//Calculate result
			if($intotal<$pass or $infinalexternal<$minexternal){
				$result='fail';
			}
			else{
				$result='pass';
			}
			$insertsql="insert into final_assessment
					(register_no,course_id,final_internal,External_outof100,External_outof80,total,assessment_id,grade_id,result)
					values
					('$reg','$sub','$ininternal','$inexternal','$infinalexternal','$intotal','$ass','$gradeid','$result');"	;
			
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