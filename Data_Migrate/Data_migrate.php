<?php  
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$output='';
	$success=0;
	$passCount=0;
	$failCount=0;
    $stusql="select register_no rn,Old_New_regno onrn from student_details
				where batch=$batch";
	$stuexe=mysqli_query($conn,$stusql);
	
	if(mysqli_num_rows($stuexe)!=0)
	{
		while($stures=mysqli_fetch_array($stuexe))
		{
		$fasql="SELECT course_id cid, Final_internal inte,
				External_Outof100 ext100, External_outof80 ext80,
				Total,grade_id gid, assessment_id aid,upper(result) res 
				FROM final_assessment
				where register_no='".$stures['rn']."' and assessment_id=$ass";
		//echo $fasql;
		$faexe=mysqli_query($conn,$fasql);
		if(mysqli_num_rows($faexe)>0)
		{
			while($fares=mysqli_fetch_array($faexe))
			{
				$checksql="select register_no from consolidated 
						where register_no='".$stures['rn']."' and
						course_id='".$fares['cid']."' and
						assessment_id = $ass and
						grade_id='".$fares['gid']."'";
				$checkexe=mysqli_query($conn,$checksql);
				if(mysqli_num_rows($checkexe)==0)
				{
					$inscon="insert into consolidated (register_no,course_id,
							assessment_id,grade_id)
							values('".$stures['rn']."','".$fares['cid']."',
							$ass,".$fares['gid'].")";
					//echo $inscon;
					$insexe=mysqli_query($conn,$inscon);
				
					$insbackexe=mysqli_query($back,$inscon);
					$backins="insert into final_assessment
							(`register_no`, `course_id`, `Final_internal`, 
							`External_Outof100`, `External_outof80`, `Total`, 
							`grade_id`, `assessment_id`, `result`)
							values('".$stures['rn']."','".$fares['cid']."','".$fares['inte']."',
							'".$fares['ext100']."','".$fares['ext80']."','".$fares['Total']."',
							".$fares['gid'].",$ass,'".$fares['res']."')";
					//echo $backins;
					if(mysqli_query($conn,$backins)) {
						$success++;
					}
					if($fares['res']=='PASS')
					{
						$delsql="delete from final_assessment
								where register_no in ('".$stures['rn']."','".$stures['onrn']."') 
								and course_id='".$fares['cid']."'";
								if(mysqli_query($conn,$delsql)){
									$passCount++;
								}
					}
					else{
						$failCount++;
					}
				
					
								
				}
			}
		}
		
	}
	}
	else
	{
		echo "No records to move";
	}
   echo '<script>
				alert("Data Migrated successfully\n Total Migrated Count : "'.$success.'" \n Total Pass count : "'.$passCount.'" \n Total Fail count : "'.$failCount.'" \n ");
				window.location.href = "index.php";
			</script>';
?>  
 
					
