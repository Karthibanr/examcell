<?php
include "../assets/db/config.php";
$stotal=$_GET['total'];
$ass = $_GET['assy'];
$cid=$_GET['sub'];
$embeded=FALSE;
$course_type="";
$output = '';

//Get type of subject
$getSubject="select * from course
				where course_id='".$cid."' and type_of_course like '%emb%';";
$getSubjcetExe=mysqli_query($conn,$getSubject);
if($getSubjcetExe->num_rows>0){
	while($getSubjectResut=mysqli_fetch_array($getSubjcetExe)){
$course_type=$getSubjectResut['type_of_course'];
		$embeded=TRUE;
	}
}
// Embeded Subject
if($embeded==TRUE){
	for($i=1;$i<=$stotal;$i++){
		$externalConverted=$minExternalTheory=$externalBaseTheory=$passTheory=$externalPercentageLab=$externalPercentageTheory=$totalFinalMark=$grade=0;
		$minExternalLab=$externalBaseLab=$passLab=$pass=0;
		$labInternalPercentage=$labExternalPercentage=$theoryInternalPercentage=$theoryExternalPercentage=0;
		$internalTheory=$internalLab=$externalTheory=$externalLab=$finalLab=$finalTheory=0;
		$result="PASS";
//echo "hi";
		if($_GET['mark_'.$i]!=""){
			//Get already entered mark
			$getInternalMarks="select * from embedded_internal 
								where register_no='".$_GET['reg_'.$i]."' and course_id='".$cid."' 
								and assessment_id='".$ass."';";
			$getInternalMarksExe=mysqli_query($conn,$getInternalMarks);
			if($getInternalMarksExe->num_rows>0){
				while($getInternalMarksResult=mysqli_fetch_array($getInternalMarksExe)){
					$internalLab=$getInternalMarksResult['lab_internal'];
					$internalTheory=$getInternalMarksResult['theory_internal'];
					$externalLab=$getInternalMarksResult['lab_external'];
				}
				// Get regulation Details
				$regulationDetails="select * from regulation r join student_details sd
										on sd.regulation_id=r.regulation_id
										where register_no='".$_GET['reg_'.$i]."';";
//echo $regulationDetails;
				$regulationDetailsExe=mysqli_query($conn,$regulationDetails);
				if($regulationDetailsExe->num_rows>0){
					while($regulationDetailsResult=mysqli_fetch_array($regulationDetailsExe)){
						if($regulationDetailsResult['type_course']=='Theory'){
							$minExternalTheory=$regulationDetailsResult['min_external'];
							$externalBaseTheory=$regulationDetailsResult['external'];
							$internalBaseTheory=$regulationDetailsResult['internal']+$regulationDetailsResult['attendance']+$regulationDetailsResult['assignment'];
							$passTheory=$regulationDetailsResult['pass'];
						}
						else{
							$minExternalLab=$regulationDetailsResult['min_external'];
							$externalBaseLab=$regulationDetailsResult['external'];
							$internalBaseLab=$regulationDetailsResult['internal']+$regulationDetailsResult['attendance']+$regulationDetailsResult['assignment'];
							$passLab=$regulationDetailsResult['pass'];
						}
					}
				}
				$externalConverted=($_GET['mark_'.$i]/100)*$externalBaseTheory;
				if($externalConverted >= $minExternalTheory && $externalLab >= $minExternalLab){
					$finalLab=$internalLab+$externalLab;
					$finalTheory=$externalConverted+$internalTheory;
					if($finalTheory>=$passTheory && $finalLab>=$passLab){
						// Get splitup from embedded table
						$getSplitup="select * from embedded_split e
										join student_details sd
										on e.regulation_id=sd.regulation_id
										where sd.register_no='".$_GET['reg_'.$i]."' and course_type='".$course_type."';";
//echo $getSplitup;
						$getSplitExe=mysqli_query($conn,$getSplitup);
						if($getSplitExe->num_rows>0){
							while($getSplitResult=mysqli_fetch_array($getSplitExe)){
								$labInternalPercentage=$getSplitResult['internal_lab'];
								$labExternalPercentage=$getSplitResult['external_lab'];
								$theoryInternalPercentage=$getSplitResult['internal_theory'];
								$theoryExternalPercentage=$getSplitResult['external_theory'];
								$pass=$getSplitResult['pass'];
							}
							// Generate final mark based on percentage as per regulaiton
							$externalPercentageLab=($externalLab/$externalBaseLab)*$labExternalPercentage;
							$externalPercentageTheory=($externalConverted/$externalBaseTheory)*$theoryExternalPercentage;
							$internalPercentageLab=($internalLab/$internalBaseLab)*$labInternalPercentage;
							$internalPercentageTheory=($internalTheory/$internalBaseTheory)*$theoryInternalPercentage;
							$totalFinalMark=round($internalPercentageLab+$externalPercentageLab+$internalPercentageTheory+$externalPercentageTheory);
//echo $totalFinalMark;
							if($totalFinalMark>=$pass){
								//Generate Grade
								$gradesql='select grade_id from grade g
											join student_details sd
											on sd.regulation_id=g.regulation_id
											where sd.register_no="'.$_GET["reg_".$i].'" and start<='.$totalFinalMark.' 
											and end>='.$totalFinalMark;
//echo $gradesql;
								$gradeEXE=mysqli_query($conn,$gradesql);
								if($gradeEXE->num_rows>0){
									while($gradeRes=mysqli_fetch_array($gradeEXE)){
										$grade=$gradeRes['grade_id'];
									}
								}

							}
							else $result="FAIL";
						}
					}
					else $result="FAIL";
				}
				else $result="FAIL";
			}
		}
//echo $grade;
		//Update final_assessment table with new values
		$upd_final="update final_assessment set External_Outof100='-200', 
										External_outof80='".$externalPercentageLab+$externalPercentageTheory."', Total='".$totalFinalMark."',
										grade_id='".$grade."',result='".$result."'
 										where assessment_id='$ass' and register_no='".$_GET['reg_'.$i]."' and course_id='".$cid."';";
		mysqli_query($conn,$upd_final);
		//Update Revaluation Table
		$updsql="update revaluation set N_External='".$_GET['mark_'.$i]."',
					dummy='".$_GET['dum_'.$i]."',n_total='".$totalFinalMark."',final_N_external='".$externalPercentageLab+$externalPercentageTheory."', 
					N_grade_id='".$grade."'
					where assessment_id='$ass' and register_no='".$_GET['reg_'.$i]."' and course_id='".$cid."';";
		mysqli_query($conn,$updsql);
		//Update Embeded_internal table
		$updateInternal="update embedded_internal set theory_external='".$externalConverted."',
							total_theory=theory_internal+".$externalConverted."
							where assessment_id='$ass' and register_no='".$_GET['reg_'.$i]."' and course_id='".$cid."'";
		mysqli_query($conn,$updateInternal);
	}

}// Non Embeded Subjects
else{
for($i=1;$i<=$stotal;$i++)
{
	//echo $_GET['mark_'.$i];
	if($_GET['mark_'.$i]!="")
	{
		$regusql="select external exter,regu.regulation_id rid,pass from regulation regu
		join student_details sd
		on regu.regulation_id=sd.regulation_id
		where sd.register_no='".$_GET['reg_'.$i]."';";
		//echo $regusql;
		$reguexe=mysqli_query($conn,$regusql);
		if($reguexe->num_rows!=0){
			while($reguresult=mysqli_fetch_array($reguexe)){
				$external=($_GET['mark_'.$i]/100)*$reguresult['exter'];
				$total=round($_GET['in_'.$i]+$external);
				$gradesql="select grade_id gid from grade where $total>=start and $total<=end and regulation_id=".$reguresult['rid'].";";
				$gradeexe=mysqli_query($conn,$gradesql);
				while($graderes=mysqli_fetch_array($gradeexe)){
				$updsql="update revaluation set N_External='".$_GET['mark_'.$i]."',
							dummy='".$_GET['dum_'.$i]."',n_total='".$total."',final_N_external='$external', 
							N_grade_id='".$graderes['gid']."'
							where assessment_id='$ass' and register_no='".$_GET['reg_'.$i]."' and course_id='".$cid."';";
				mysqli_query($conn,$updsql);
				$comsql="select A_total at,A_grade_id ag from revaluation
				where assessment_id='$ass' and register_no='".$_GET['reg_'.$i]."' and course_id='".$cid."';";
				$comexe=mysqli_query($conn,$comsql);
				while($comres=mysqli_fetch_array($comexe)){
					if($comres['at']<$total and $comres['ag']!=$graderes['gid']){
						if($total<$reguresult['pass']){
							$result='fail';
						}
						else{
							$result='pass';
						}
						$upd_final="update final_assessment set External_Outof100='".$_GET['mark_'.$i]."', 
										External_outof80='$external', Total='$total',grade_id='".$graderes['gid']."',result='$result'
 										where assessment_id='$ass' and register_no='".$_GET['reg_'.$i]."' and course_id='".$cid."';";
						//echo $upd_final;
						mysqli_query($conn,$upd_final);
					}
				}
				
			}
			}
		}
	}
}
}
echo $output;
//header("Refresh:0; url=index.php");
?>