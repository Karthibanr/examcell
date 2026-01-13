<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	if(isset($_GET['ass'])){
		$ass=$_GET['ass'];
		$batch=$_GET['batch'];
		//To get exam registerd students details
		$listsql="SELECT sd.regulation_id regu,r.internal inter,min_internal m_int,
					min_external m_ext,r.external exter,r.attendance att,
					r.assignment assign,r.max_attempts_int apt,
					ea.register_no reg,course_id ci,ea.attendance pora,r.pass p
					from external_att ea
					JOIN student_details sd
					on sd.register_no=ea.register_no
					join regulation r
					on sd.regulation_id=r.regulation_id
					WHERE assessment_id='$ass' and sd.batch=$batch;";
		$listexe=mysqli_query($conn,$listsql);
		//Registered Student List
		if($listexe->num_rows!=0){
			while($listres=mysqli_fetch_array($listexe)){
										// Check already generated or not
						$checksql="select * from final_assessment
									where register_no='".$listres['reg']."' 
									and course_id='".$listres['ci']."' 
									and assessment_id='".$ass."';";
						$checkexe=mysqli_query($conn,$checksql);
						if($checkexe->num_rows==0){
				//Check arrear subject or Regular subject
				$sql1="select count(*) c from final_assessment 
							where register_no='".$listres['reg']."' 
							and course_id='".$listres['ci']."';";
					$sql1exe=mysqli_query($conn,$sql1);
					while($sql1res=mysqli_fetch_array($sql1exe)){
						if($sql1res['c']==0){ // Regular subject
							$intesql="select total_assignment ta,Overall_Percentage op,
							Overall_internal20 oi from internal_assessment
							where register_no='".$listres['reg']."' 
							and course_id='".$listres['ci']."';";
							//internal, Assignment and Attendance Calculation
							$inteexe=mysqli_query($conn,$intesql);
							if($inteexe->num_rows!=0){
								$intesql="select total_assignment ta,Overall_Percentage op,
											Overall_internal20 oi from internal_assessment
											where register_no='".$listres['reg']."' 
											and course_id='".$listres['ci']."';";
								$inteexe=mysqli_query($conn,$intesql);
								while($interes=mysqli_fetch_array($inteexe)){
										$final_internal=($interes['oi']/100)*$listres['inter'];
										//Checks for attendance mark for the particular regulation
										if($listres['att']!=0)
										{
											//Attendance mark calculation
											$attsql="select attendance_mark attmark from attendance
														where regulation_id='".$listres['regu']."' and 
														".$interes['op']."<=end and ".$interes['op'].">=start";
											//echo $attsql;
											$attres=mysqli_query($conn,$attsql);
											$row = mysqli_fetch_row($attres);
											$final_att=$row[0];
										}
										else
											$final_att=0;
										//$final_att=($interes['op']/100)*$listres['att'];
										$final_assign=($interes['ta']/100)*$listres['assign'];
								}
							}
							else{
								echo"Particular Student didnt registered for the subject";
							}
						}
						//Arrear Subject internal mark Calculation
						else{
							$sqlarrsub="select avg(final_internal) internal
										from final_assessment
										where register_no='".$listres['reg']."' 
										and course_id='".$listres['ci']."';";
										$sqlarrsubexe=mysqli_query($conn,$sqlarrsub);
										while($sqlarrsubres=mysqli_fetch_array($sqlarrsubexe)){
												$final_internal=$sqlarrsubres['internal'];
												$final_att=0;
												$final_assign=0;
									}
						}
						// Sum all Values foir internal final calculation
						$tot_internal = $final_internal+$final_att+$final_assign;
						$final_external=-1;
						//If student present for final examination external mark calculation
						if($listres['pora']==1){
							$exmarksql="select mark from dummy_number where 
										register_no='".$listres['reg']."' and 
										course_id='".$listres['ci']."' and 
										assessment_id=$ass and mark is not null;";
							$exmarkexe=mysqli_query($conn,$exmarksql);
							while($exres=mysqli_fetch_array($exmarkexe)){
								$external=$exres['mark'];
								$final_external=($exres['mark']/100)*$listres['exter'];
								$total=round($tot_internal+$final_external);
								if(($total<$listres['p']) or ($tot_internal<$listres['m_int']) or ($final_external<$listres['m_ext'])){
									if($sql1res['c'] > $listres['apt']){
										if($external >= $listres['p']){
											$result="Pass";
											$tot_internal=0;
											$final_external=$mark;
											$total=$tot_internal+$final_external;
										}
										else{
											$result="Fail";
										}
									}
									else{
										$result="Fail";
									}
								}
								else{
									$result="Pass";
								}
								$gradesql="SELECT grade_id from grade WHERE $total >= start and $total <=end and regulation_id='".$listres['regu']."';";
								$graderes=mysqli_query($conn,$gradesql);
								$row = mysqli_fetch_row($graderes);
								$grade=$row[0];
							}
						}
						//If student absent for final examination external mark calculation
						else{
							$external=$final_external=0;
							$total=round($tot_internal+$final_external);
							$gradesql="SELECT grade_id from grade WHERE start=-1 and end=-1 and regulation_id='".$listres['regu']."';";
							$graderes=mysqli_query($conn,$gradesql);
							$row = mysqli_fetch_row($graderes);
							$grade=$row[0];
							$result="Fail";
						}
						// If Marked entered
						if($final_external !=-1){
						$finalsql="insert into final_assessment(register_no,course_id,final_internal,External_outof100,External_outof80,total,assessment_id,grade_id,result)
									values('".$listres['reg']."','".$listres['ci']."','$tot_internal','$external','$final_external','$total','$ass','$grade','$result');";									
						if(mysqli_query($conn,$finalsql)){
							echo "Success";
						}
						else{
							echo"Fail";
						}
					}
				}
			}
			else{
				echo "Already Generated";
			}
			}
		}
		
	}