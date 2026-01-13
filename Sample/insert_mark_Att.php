<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$branch=$_POST['branch'];
	$sem=$_POST['sem'];
	$sub=$_POST['sub'];
	$total=$_POST['total'];
	$count=0;
	$message='';
	for($i=1;$i<=$total;$i++){
		$theory="select * from course where course_id='$sub' and 
						type_of_course like '%Theory%'";
			$theoryexe=mysqli_query($conn,$theory);
			if($theoryexe->num_rows!=0){
				$sql="select * from internal_assessment where 
						assessment_id=$ass 
						and register_no='".$_POST['reg_'.$i]."' 
						and course_id='$sub'";
				//echo $sql;
				$result = mysqli_query($conn, $sql);
				
				if($result->num_rows==0){
					//echo 'insert';
					$flag=0;
					$ins="INSERT INTO `internal_assessment`(`register_no`, `course_id`, `semester_no`, `Phase1_Att`, `Phase1_Mark`, `Phase2_Att`, `Phase2_Mark`, `Phase3_Att`, `Phase3_Mark`,`total_assignment`, `Overall_Percentage`, `Overall_internal20`,`assessment_id`) values";
					$ins.="('".$_POST['reg_'.$i]."','$sub','$sem'";
					for($j=1;$j<10;$j++){
							$ins.=",'".$_POST['v_'.$i.'_'.$j]."'";
							//Check whether all the values are present
							if($_POST['v_'.$i.'_'.$j]!="")
							{
								$flag++;
							}
					}
					$ins.=",'$ass');";
					//echo ''.$ins.'             ';
					//echo $flag;
					if($flag!=0){
					if(mysqli_query($conn,$ins))
						$count++;
					else
						$message.="Unable to insert record for Reg num".$_POST['reg_'.$i]."";

					}
				}
				else{
					$upd="UPDATE `internal_assessment` SET ";
					$temp=0;
					for($k=1;$k<4;$k++){
						$temp++;
						$upd.="Phase".$k."_Att='".$_POST['v_'.$i.'_'.$temp]."',";
						$temp++;
						$upd.="Phase".$k."_Mark='".$_POST['v_'.$i.'_'.$temp]."',";
					}
					$temp++;
					$upd.="total_assignment='".$_POST['v_'.$i.'_'.$temp]."',";
					$temp++;
					$upd.="Overall_Percentage='".$_POST['v_'.$i.'_'.$temp]."',";
					$temp++;
					$upd.="Overall_internal20='".$_POST['v_'.$i.'_'.$temp]."' 
					where register_no='".$_POST['reg_'.$i]."' and course_id='$sub';";
					//echo $upd;
					if(mysqli_query($conn,$upd))
						$count++;
					else
						$message.="Unable to Update record for Reg num".$_POST['reg_'.$i]."";
				}
		}
		else{
			$sql="select * from internal_assessment where assessment_id=$ass 
						and register_no='".$_POST['reg_'.$i]."' 
						and course_id='$sub'";
				//echo $sql;
				$result = mysqli_query($conn, $sql);
				if($result->num_rows==0){
					//echo 'insert';
					$flag=0;
					$ins="INSERT INTO `internal_assessment`(`register_no`, `course_id`, `semester_no`, 
					`Phase3_Att`, `Phase3_Mark`,`Overall_Percentage`, `Overall_internal20`, `assessment_id`) values";
					$ins.="('".$_POST['reg_'.$i]."','$sub','$sem'";
					for($j=1;$j<=4;$j++){
							$ins.=",'".$_POST['v_'.$i.'_'.$j]."'";
							//Check whether all the values are present
							if( $_POST['v_'.$i.'_'.$j]!="")
							{
								$flag++;
							}
					}
					$ins.=",'$ass');";
					//echo ''.$ins.'             ';
					//echo $flag;
					if($flag!=0){
					if(mysqli_query($conn,$ins))
						$count++;
					else
						$message.="Unable to insert record for Reg num".$_POST['reg_'.$i]."";
					}
				}
				else{
					$upd="UPDATE `internal_assessment` SET ";
					$temp=0;
					$k=3;
					$temp++;
					$upd.="Phase".$k."_Att='".$_POST['v_'.$i.'_'.$temp]."',";
					$temp++;
					$upd.="Phase".$k."_Mark='".$_POST['v_'.$i.'_'.$temp]."',";
					$temp++;
					$upd.="Overall_Percentage='".$_POST['v_'.$i.'_'.$temp]."',";
					$temp++;
					$upd.="Overall_internal20='".$_POST['v_'.$i.'_'.$temp]."' 
					where register_no='".$_POST['reg_'.$i]."' and course_id='$sub';";
					//echo $upd;
					if(mysqli_query($conn,$upd))
						$count++;
					else
						$message.="Unable to Update record for Reg num".$_POST['reg_'.$i]."";
				}
		}
	}
	echo "<script type='text/javascript'>alert('".$count."Success".$message."')</script>";
	header("Refresh:0; url=index.php");
?>