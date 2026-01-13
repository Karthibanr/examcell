
<?php  
include "../assets/db/config.php";
$ass=$_POST['ass'];
$total=$_POST['total'];
$success=0;
$failDetails='Details of Fails in Update and Insert\n';
$insertFailDetails='Details of Fails in Insert\n';
$eInsertFailDetails='Details of Embbeded Fails in Insert\n';
$eFailDetails='Details of Fails in Embbeded Update and Insert\n';
$count=0;

for($i=0;$i<=$total;$i++){
		$script=$_POST['script_'.$i];
		for($j=0;$j<$script;$j++){
		if($_POST['pf_'.$i.'_'.$j]=='Pass'){
			$count++;
			$regNum=$_POST['reg_'.$i];
			$cid=$_POST['cid_'.$i.'_'.$j];
			$internal=$_POST['finalInt_'.$i.'_'.$j];
			$actualGradeid=$_POST['gradeid_'.$i.'_'.$j];
			$actualTot=$_POST['tot_'.$i.'_'.$j];
			$modTot=$_POST['modTot_'.$i.'_'.$j];
			$modGradeid=$_POST['modGradeid_'.$i.'_'.$j];
			$result=$_POST['pf_'.$i.'_'.$j];
			$type=$_POST['type_'.$i.'_'.$j];
			if($type=='theory' || $type=='practical'){
				if($type=='theory') $cvar='t';
				else $cvar='l';
				$actualExternal80=$_POST['tExt80_'.$i.'_'.$j];
				$modExternal80=$_POST[$cvar.'modExt80_'.$i.'_'.$j];
				$modMark=$_POST[$cvar.'Modmark_'.$i.'_'.$j];
				
				 // 1 for moderated value in Final Assessment
				if(updateFinalAssessment($regNum,$cid,$modExternal80,$modTot,$modGradeid,$ass,$result,1,$conn)){
					if(insertModeration($regNum,$cid,$internal,$actualExternal80,$actualTot,$actualGradeid,$modExternal80,$modGradeid,$modTot,$ass,$conn)){
						$success++;
					}
					else{
						$insertFailDetails.=$regNum.' - '.$cid.'\n';
					} 
				}
				else{
					$failDetails.=$regNum.' - '.$cid.'\n';
				} 
			}
			else if(is_numeric($type)==1){
				$actualLabExternal=$_POST['lExt_'.$i.'_'.$j];
				$actualTheoryExternal=$_POST['tExt_'.$i.'_'.$j];
				$moderatedLabExternal=$_POST['lmodExt80_'.$i.'_'.$j];
				$moderatedTheoryExternal=$_POST['tmodExt80_'.$i.'_'.$j];
				$modExtTot80=$_POST['modExtTot_'.$i.'_'.$j];
				if(updateFinalAssessment($regNum,$cid,$modExtTot80,$modTot,$modGradeid,$ass,$result,1,$conn)){
					if(insertEmbModeration($regNum,$cid,$internal,$actualLabExternal,$actualTheoryExternal,$actualTot,$actualGradeid,$moderatedLabExternal,$moderatedTheoryExternal,$modTot,$modGradeid,$result,$ass,$conn)){
						$success++;
					}
					else{
						$eInsertFailDetails.=$regNum.' - '.$cid.'\n';
					}
				}
				else{
					$eFailDetails.=$regNum.' - '.$cid.'\n';
				}
			}
		}
	}
}
if($success==$count){
	echo '<script>
			alert("Success - '.$success.'");
			window.location.href = "index.php";
			</script>';
}
else{
	echo '<script>
			alert("Fail - '.$failDetails.$insertFailDetails.$eFailDetails.$eInsertFailDetails.'");
			
			</script>';
}


function updateFinalAssessment($regNum,$cid,$modExternal80,$modTot,$modGradeid,$ass,$result,$moderated,$conn){
	$finalAssUpdateSQL='update final_assessment set External_outof80="'.$modExternal80.'",Total="'.$modTot.'",grade_id ="'.$modGradeid.'",
							result="'.$result.'",moderated="'.$moderated.'" 
							where register_no="'.$regNum.'" and course_id ="'.$cid.'" and assessment_id="'.$ass.'";';
	// echo $finalAssUpdateSQL;
	if(mysqli_query($conn,$finalAssUpdateSQL)) return 1;
	else return 0;

}
function insertModeration($regNum,$cid,$internal,$actualExternal80,$actualTot,$actualGradeid,$modExternal80,$modGradeid,$modTot,$ass,$conn){
	$moderationInsertSQL='INSERT INTO `moderation`(`register_no`, `course_id`, `Actual_Int_Mark`,
							 `Actual_external_Mark80`,`Actual_Total`, `Actual_grade_id`, `Moderation_Mark`,
							 `After_M_grade_id`,`After_M_Total`, `assessment_id`)
							values("'.$regNum.'","'.$cid.'","'.$internal.'","'.$actualExternal80.'","'.$actualTot.'",
							"'.$actualGradeid.'","'.$modExternal80.'","'.$modGradeid.'","'.$modTot.'","'.$ass.'");';
	if(mysqli_query($conn,$moderationInsertSQL)) return 1;
	else return 0;
}

function insertEmbModeration($regNum,$cid,$internal,$actualLabExternal,$actualTheoryExternal,$actualTot,$actualGradeid,$moderatedLabExternal,$moderatedTheoryExternal,$modTot,$modGradeid,$result,$ass,$conn){
	$embModInsertSQL='INSERT INTO `embedded_moderation`(`register_no`, `course_id`, `finalInternal`, 
						`actualLabExtMark`, `actualTheoryExtMark`, `actualTotal`, `actualGradeId`, 
						`moderatedLabExtMark`, `moderatedTheoryExtMark`, `moderatedTotal`, `moderatedGradeId`, 
						`moderatedResult`, `assessment_id`) 
						VALUES ("'.$regNum.'","'.$cid.'","'.$internal.'","'.$actualLabExternal.'",
						"'.$actualTheoryExternal.'","'.$actualTot.'","'.$actualGradeid.'",
						"'.$moderatedLabExternal.'","'.$moderatedTheoryExternal.'","'.$modTot.'",
						"'.$modGradeid.'","'.$result.'","'.$ass.'")';
	if(mysqli_query($conn,$embModInsertSQL)) return 1;
	else return 0;
}

// 		$inssql="insert into moderation(`register_no`, `course_id`, 
// 		`Actual_Int_Mark`, `Actual_external_Mark80`, `Actual_Total`,Actual_grade_id, 
// 		`Moderation_Mark`, After_M_grade_id,`After_M_Total`,`assessment_id`) VALUES 
// 		('$reg','$ci','$act_int','$act_ext','$act_total','$gradeActual','$mod_mark','$grade','$mod_total','$ass')";
// 		//echo $inssql;
// 		if(mysqli_query($conn,$inssql))
// 		{
// 			$uptsql="update final_assessment set external_outof80='$mod_mark',
// 						total='$mod_total', grade_id='$grade',
// 						result='$result',moderated=1
// 						where register_no='$reg' and course_id='$ci' and 
// 						assessment_id='$ass'";
// 			if(mysqli_query($conn,$uptsql)){
// 				echo '<script>
// 			alert("Marks updated Sucessfully.");
// 			window.location.href = "index.php";
// 		</script>';
// 			}
// 		}
// 		//echo $uptsql;
// 		}
// 	}
// }


?>  
