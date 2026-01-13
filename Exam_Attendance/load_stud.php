<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
	$ass=$_POST['ass'];
	$date=$_POST['start_date'];
	$sess=$_POST['sess'];
	$sub=$_POST['sub'];
	$output="";
	$exAttArray=array();
	$index=0;
	$exAttCount= $examRegCount=0;
	$sql="select * from external_att where assessment_id=$ass and course_id='$sub' and date_of_exam='$date' and sess='$sess'";
	$res=mysqli_query($conn,$sql);
	if (mysqli_num_rows($res) > 0 ){
		$exAttCount=mysqli_num_rows($res);
		$output.="<tr>
						<td colspan='3'>
							<h4 align='center' style='color:Red'>Already Attendance Marked for ".$_POST['sub']."</h4>
						</td>
					</tr>
					<tr>
						<td>Register Number</td>
						<td>Attendance</td>
						<td>Malpractice</td>
					</tr>";
			$output.= "<script>alert('Attendance already entered')</script>";
		while($exisans=mysqli_fetch_array($res)){
			array_push($exAttArray,$exisans['register_no']);
			$index++;
			$nregNoSQL='select nregister_no nregNo from student_details where register_no="'.$exisans["register_no"].'"';
			$nregNoEXE=mysqli_query($conn,$nregNoSQL);
			$nregNoRes=mysqli_fetch_row($nregNoEXE);
					$output.="<tr>
								<td>
								<input class='form-control' name=reg_".$index." id=reg_".$index."  value=".$exisans['register_no']." hidden readonly />
								<input class='form-control' name=nreg_".$index." id=nreg_".$index." value=".$nregNoRes[0]."/ readonly>
								</td>";
					if($exisans['attendance']==1){
						$output.="<td>
									<input type='checkbox' id=s_".$index." name=s_".$index." checked>
								</td>";
					}
					else{
						$output.="<td>
									<input type='checkbox' id=s_".$index." name=s_".$index.">
								</td>";
					}
					if($exisans['malpractice']==1){
						$output.="<td>
									<input type='checkbox' id=m_".$index." name=m_".$index." checked>
								</td>";
					}
					else{
						$output.="<td>
									<input type='checkbox' id=m_".$index." name=m_".$index.">
								</td>";
					}
					$output.="</tr>";
		}
	}
	
	$sql="select * from exam_registration where assessment_id=$ass and course_id='$sub' and date='$date' and sess='$sess'";
	$result=mysqli_query($conn,$sql);
	$output.="<tr>
				<td>Register Number</td>
				<td>Attendance</td>
				<td>Malpractice</td>
			</tr>";
	if(mysqli_num_rows($result)>0){
		$examRegCount=mysqli_num_rows($result);
		$j=0;
		while($ans=mysqli_fetch_array($result)){
			//echo(!array_search(714023103002,$exAttArray));
			if(is_numeric(array_search($ans['register_no'],$exAttArray))!=1){
				// echo($ans['register_no']);
				// print_r($exAttArray);
				$nregNoSQL='select nregister_no from student_details where register_no="'.$ans["register_no"].'"';
				$nregNoEXE=mysqli_query($conn,$nregNoSQL);
				$nregNoRes=mysqli_fetch_row($nregNoEXE);
				$index++;
				$output.="<tr>
							<td>
								<input class='form-control' name=reg_".$index." id=reg_".$index." value=".$ans['register_no']." hidden readonly />
								<input class='form-control' name=nreg_".$index." id=nreg_".$index." value=".$nregNoRes[0]." readonly/>
							</td>
							
							<td>
								<input type='checkbox' id=s_".$index." name=s_".$index." checked>
							</td>
							<td>
								<input type='checkbox' id=m_".$index." name=m_".$index.">
							</td>
						</tr>";
			}
		}
	}
	else{
		$output.="<tr>
					<td colspan='3'>
						<h4 align='center' style='color:orange'>No Student Present ".$_POST['sub']."</h4>
					</td>
				</tr>";
		}
		$output.= '<tr><td id="total" align= "left">The total student is '.$index.'</td></tr>';
		$output.='<input type="hidden" class="form-control" id="total" name="total" value="'.$index.'">';
		// print_r($exAttArray);
		echo $output;
?>
