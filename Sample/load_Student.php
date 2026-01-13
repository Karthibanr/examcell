<?php
	include "../assets/db/config.php";
	$batch=$_POST['batch'];
	$dept=$_POST['dept'];
	$sub=$_POST['sub'];
	$sem=$_POST['sem'];
	$ass=$_POST['ass'];
	$output='';
	$index=0;
	$sqltheory="select upper(type_of_course) toc from course where course_id='$sub'";
	$sqltheoryexe=mysqli_query($conn,$sqltheory);
	$course_type=mysqli_fetch_row($sqltheoryexe);
	echo $course_type[0];
	if(strpos($course_type[0], 'THE')!==FALSE)
	{
	$output.='<thead><tr>										
					<th scope="col" style="width:16%;">RegisterNo</th>
					<th scope="col" style="width:17%;">Student Name</th>
					<th scope="col">IAT-1 Atte</th>
					<th scope="col">IAT-1 Mark</th>
					<th scope="col">IAT-2 Atte</th>
					<th scope="col">IAT-2 Mark</th>
					<th scope="col">IAT-3 Atte</th>
					<th scope="col">IAT-3 Mark</th>
					<th scope="col">Assignment</th>
					<th scope="col">Atte %</th>
					<th scope="col">Total Mark (outof 100)</th>
                                                                                                     
                      </tr>
			</thead>';
	$sql="select * from course where course_id='$sub' and category not like '%elective%'";
	$result = mysqli_query($conn, $sql);
	if($result->num_rows !=0)
	{
		$sql="SELECT register_no r,concat(first_name,concat(' ',last_name)) fn from student_details s 
				join branch_course bc on s.batch=bc.batch_code
				join course c on c.course_id=bc.course_id
				WHERE bc.branch_id=s.branch_id and s.branch_id='$dept' and 
				bc.course_id='$sub' and bc.semester_no in ($sem) and c.category not like '%elective%' and status='active';";
		$result=mysqli_query($conn,$sql);
		if($result->num_rows!=0){
			while($row = $result->fetch_assoc()){
				$index++;
				$temp="select Phase1_Att,Phase1_Mark,Phase2_Att,Phase2_Mark,
						Phase3_Att,Phase3_Mark,total_assignment,Overall_Percentage,Overall_internal20 from internal_assessment 
						where register_no='".$row['r']."' and course_id='$sub'";
				$tempres=mysqli_query($conn,$temp);
				if($tempres->num_rows==0)
				{
					$output .=  '<tr>
									<td>
										<input class="form-control" type="text" id=reg_'.$index.' name=reg_'.$index.' value=  '.$row['r'].' readonly >
									</td>
									<td align="left"> ' . $row['fn'].'</td>';
					for($i=1;$i<10;$i++){
						if($i>=8)
							$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validate(this)" readonly ></td>';
						else
							$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validate(this)"></td>';
					}
				$output.='</tr>';
				
				}
				else{
					$temprow=$tempres->fetch_row();
					$output .=  '<tr><td><input class="form-control" type="text" id=reg_'.$index.' name=reg_'.$index.' value=  '.$row['r'].' readonly ></td> <td align="left"> ' . $row['fn'].' </td>';
					for($i=1;$i<10;$i++){
						if($i>=8)
							$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' value='.$temprow[$i-1].'  readonly></td>';
						else{
							$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validate(this)"';
								if($temprow[$i-1]!=0)
								{
									$output.=' value='.$temprow[$i-1].' onchange="return validate(this)" readonly></td>';
								}
								else{
									$output.=' onchange="return validate(this)"></td>';
								}
						}
					}
					$output.='</tr>';
					
				}
				

			}
		}
	}
	else{
		$sql="SELECT register_no r,concat(first_name,concat(' ',last_name)) fn from student_details s join elective e on e.regno=s.register_no
				WHERE s.batch='$batch' and branch_id='$dept' and subcode='$sub' and semno in ($sem) and status='active';";
		echo $sql;
		$result=mysqli_query($conn,$sql);
		if($result->num_rows!=0){
			while($row = $result->fetch_assoc()){
				$index++;
				$temp="select Phase1_Att,Phase1_Mark,Phase2_Att,Phase2_Mark,Phase3_Att,Phase3_Mark,total_assignment,Overall_Percentage,Overall_internal20 from internal_assessment where register_no='".$row['r']."' and course_id='$sub'";
				$tempres=mysqli_query($conn,$temp);
				if($tempres->num_rows==0)
				{
					$output .=  '<tr><td><input class="form-control" type="text" id=reg_'.$index.' name=reg_'.$index.' value=  '.$row['r'].' readonly ></td> <td  align= "left"> ' . $row['fn'].' </td>';
					for($i=1;$i<10;$i++){
						if($i>=8)
							$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validate(this)" readonly></td>';
						else
							$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validate(this)"></td>';
					}
				$output.='</tr>';
				
				}
				else{
					$temprow=$tempres->fetch_row();
					$output .=  '<tr><td><input class="form-control" type="text" id=reg_'.$index.' name=reg_'.$index.' value=  '.$row['r'].' readonly=readonly ></td> <td  align= "left"> ' . $row['fn'].' </td>';
					for($i=1;$i<10;$i++){
						if($i>=8)
							$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' value='.$temprow[$i-1].'  readonly></td>';
						else{
							$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validate(this)"';
								if($temprow[$i-1]!=0)
								{
									$output.=' value='.$temprow[$i-1].' onchange="return validate(this)" readonly></td>';
								}
								else{
									$output.=' value=0 onchange="return validate(this)"></td>';
								}
						}
					}
					$output.='</tr>';
					
				}
				

			}
		}
	}
	}
	else if(strpos($course_type[0], 'PR')!==FALSE){
		$output='';
		
		$output.='<thead><tr>										
					<th scope="col" style="width:16%;">RegisterNo</th>
					<th scope="col">Student Name</th>
					<th scope="col">Attendance</th>
					<th scope="col">Internal Mark</th>
					<th scope="col">Attendance %</th>
					<th scope="col">Total Mark (outof 100)</th>
                                                                                                     
                      </tr>
			</thead>';
			$sql="SELECT register_no r,concat(first_name,concat(' ',last_name)) fn 
				from student_details s 
				join branch_course bc 
				on s.batch=bc.batch_code
				join course c on c.course_id=bc.course_id
				WHERE bc.branch_id=s.branch_id and 
				s.branch_id='$dept' and 
				bc.course_id='$sub' and 
				bc.semester_no='$sem' and 
				c.category not like '%elective%'
				and status='active'
				and type_of_course not like 'Theory';";
			$result=mysqli_query($conn,$sql);
			while($row = $result->fetch_assoc()){
				$index++;
				$temp="select Phase3_Att,Phase3_Mark,Overall_Percentage,Overall_internal20 from internal_assessment where register_no='".$row['r']."' and course_id='$sub'";
				$tempres=mysqli_query($conn,$temp);
				if($tempres->num_rows==0)
				{
					$output .=  '<tr align= "center"><td><input class="form-control" type="text" id=reg_'.$index.' name=reg_'.$index.' value=  '.$row['r'].' readonly ></td> <td align= "left"> ' . $row['fn'].' </td>';
					for($i=1;$i<=4;$i++){
						if($i>=3)
							$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validateLab(this)" readonly></td>';
						else
							$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validateLab(this)"></td>';
					}
				$output.='</tr>';
				
				}
				else{
					$temprow=$tempres->fetch_row();
					$output .=  '<tr><td><input class="form-control" type="text" id=reg_'.$index.' name=reg_'.$index.' value=  '.$row['r'].' readonly ></td> <td align= "left"> ' . $row['fn'].' </td>';
					for($i=1;$i<=4;$i++){
						if($i>=3)
							$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' value='.$temprow[$i-1].' onchange="return validateLab(this)" readonly></td>';
						else{
							$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return validateLab(this)"';
								if($temprow[$i-1]!=0)
								{
									$output.=' value='.$temprow[$i-1].' onchange="return validateLab(this)" readonly></td>';
								}
								else{
									$output.=' onchange="return validateLab(this)"></td>';
								}
						}
					}
					$output.='</tr>';
					
				}
				

			}
		}
	else if(strpos($course_type[0], 'EMB')!==FALSE){
		$output.='<script src="https://code.jquery.com/jquery-1.10.2.js"></script>  
					<script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
					<link rel="stylesheet"     href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/themes/smoothness/jquery-ui.css">
';
		$output.='<div class="main-content-inner">
                <div class="row">
                  <div class="col-12 mt-5">
                       
							<div class="table-responsive" id="tabswitch">
							<ul class="nav nav-tabs">
							<li class="nav-item">
								<a class="nav-link" href="#theory" id="th" >Theory</a>
							  </li>
							  <li class="nav-item">
								<a class="nav-link" href="#lab" id="lb" >Lab</a>
							  </li>
							  
							 </ul>
							  <div class="card">
							  <div class="card-body" id="load">
							 <div  id="theory">
                                <table class="table table-hover progress-table text-center" id="myTable" form="s">
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                           
								<thead><tr>										
									<th scope="col" style="width:16%;">RegisterNo</th>
									<th scope="col" style="width:17%;">Student Name</th>
									<th scope="col">IAT-1 Atte</th>
									<th scope="col">IAT-1 Mark</th>
									<th scope="col">IAT-2 Atte</th>
									<th scope="col">IAT-2 Mark</th>
									<th scope="col">IAT-3 Atte</th>
									<th scope="col">IAT-3 Mark</th>
									<th scope="col">Assignment</th>
									<th scope="col">Atte %</th>
									<th scope="col">Total Mark (outof 100)</th>
                                                                                                     
                      </tr>
			</thead></table>
			
													
										<div>
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="save" id="update" class="btn btn-primary" >Update  T</button>
                                            </div>
                            </div>
							 
							  <div  id="lab">
                                <table class="table table-hover progress-table text-center" id="myTable" form="s">
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                 <thead><tr>										
					<th scope="col" style="width:16%;">RegisterNo</th>
					<th scope="col">Student Name</th>
					<th scope="col">Attendance</th>
					<th scope="col">Internal Mark</th>
					<th scope="col">Attendance %</th>
					<th scope="col">Total Mark (outof 100)</th>
                                                                                                     
                      </tr>
			</thead></table>
                            </div>
						</div>
								 
                            
                    </div>
                    </div>
					</div>
            </div>
													<div >
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="save" id="update" class="btn btn-primary" >Update  L</button>
                                            </div>';
		
		
	}
	$output.= '<tr><td colspan="15" id="totalsum" align= "left">The total Number of students: '.$index.'</td>';
	$output.='<td><input type="hidden" value='.$index.' name="total" id="total"></td></tr>';
	echo $output;
?>				