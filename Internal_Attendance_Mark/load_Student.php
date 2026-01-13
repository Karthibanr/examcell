<?php
session_start();
	include "../assets/db/config.php";
	$batch=trim($_POST['batch']);
	$dept=trim($_POST['dept']);
	$sub=trim($_POST['sub']);
	$sem=trim($_POST['sem']);
	$ass=trim($_POST['ass']);
	$ctype=trim($_POST['ctype']);
	$calc=$typecourse=trim($_POST['typecourse']);
	$numColumn=$index=0;
	$columns='';
	if($ctype=='THEORY'){
		// $output='<thead><tr>										
		// 					<th scope="col" style="width:16%;">RegisterNo</th>
		// 					<th scope="col" style="width:17%;">Student Name</th>
		// 					<th scope="col">IAT-1 Atte</th>
		// 					<th scope="col">IAT-1 Mark</th>
		// 					<th scope="col">IAT-2 Atte</th>
		// 					<th scope="col">IAT-2 Mark</th>
		// 					<th scope="col">IAT-3 Atte</th>
		// 					<th scope="col">IAT-3 Mark</th>
		// 					<th scope="col">Assign ment</th>
																											 
		// 					  </tr>
		// 			</thead>';
		
		$calc="THEORY";
		$coofciat=ciatcountcalculation($conn,$batch,$calc);
		$numColumn=$coofciat*2+4;
		$output='<thead><tr>
						<th scope="col" style="width:16%;">RegisterNo</th>
						<th scope="col" style="width:17%;">Student Name</th>';
		for($i=0;$i<($numColumn-4)/2;$i++)	{
			$output.='<th scope="col">Att-'.($i+1).'</th>';
			$output.='<th scope="col">CIAT-'.($i+1).'</th>';
			$columns.='Phase'.($i+1).'_Att,Phase'.($i+1).'_Mark,';
		}

		$output.='<th scope="col">Assign ment</th>
					<th scope="col">Overall-Att</th>
					<th scope="col">Overall-Mark</th>
					</tr>
				</thead>
				';
		
		$output .= '<td>
				<input type="hidden"
					name="ciatcount"
					id="ciatcount"
					value="'.$coofciat.'">
			</td></tr>';
		// $columns.='total_assignment,Overall_Percentage,Overall_internal20';
		$validate='validate(this)';
	}
	else if(strpos($typecourse,'EMB')!==FALSE){
		// $output='<thead><tr>										
		// 				<th scope="col" style="width:16%;">RegisterNo</th>
		// 				<th scope="col" style="width:17%;">Student Name</th>
		// 				<th scope="col">Phase 1 Atte</th>
		// 				<th scope="col">Phase 1 Mark</th>
		// 				<th scope="col">Phase 2 Atte</th>
		// 				<th scope="col">Phase 2 Mark</th>
		// 				<th scope="col">Phase 3 Atte</th>
		// 				<th scope="col">Phase 3 Mark</th>
																										 
		// 				  </tr>
		// 		</thead>';
		$calc="THEORY";
		$coofciat=ciatcountcalculation($conn,$batch,$calc);
		$numColumn=$coofciat*2+4;
		$output='<thead><tr>
						<th scope="col" style="width:16%;">RegisterNo</th>
						<th scope="col" style="width:17%;">Student Name</th>';
		for($i=0;$i<($numColumn-4)/2;$i++)	{
			$output.='<th scope="col">Att-'.($i+1).'</th>';
			$output.='<th scope="col">CIAT-'.($i+1).'</th>';
			$columns.='Phase'.($i+1).'_Att,Phase'.($i+1).'_Mark,';
		}

		$output.='<th scope="col">Assign ment</th>
				<th scope="col">Overall-Att</th>
				<th scope="col">Overall-Mark</th>
					</tr>
				</thead>
				';
		
		$output .= '<td>
				<input type="hidden"
					name="ciatcount"
					id="ciatcount"
					value="'.$coofciat.'" >
			</td></tr>';

		// $columns.='Overall_Percentage,Overall_internal20';
		// $validate='validate_emb_lab(this)';
		$validate='validate(this)';
	}
	else{
		$output='<thead><tr>										
						<th scope="col" style="width:16%;">RegisterNo</th>
						<th scope="col">Student Name</th>
						<th scope="col">Attendance</th>
						<th scope="col">Internal Mark</th>
																										 
						  </tr>
				</thead>';
		$coofciat=ciatcountcalculation($conn,$batch,$calc);
		$numColumn=$coofciat*2+4;
		$output='<thead><tr>
						<th scope="col" style="width:16%;">RegisterNo</th>
						<th scope="col" style="width:17%;">Student Name</th>';
		for($i=0;$i<($numColumn-4)/2;$i++)	{
			$output.='<th scope="col">Att-'.($i+1).'</th>';
			$output.='<th scope="col">CIAT-'.($i+1).'</th>';
			$columns.='Phase'.($i+1).'_Att,Phase'.($i+1).'_Mark,';
		}

		$output.='<th scope="col">Assign ment</th>
					<th scope="col">Overall-Att</th>
					<th scope="col">Overall-Mark</th>
					</tr>
				</thead>
				';
		
		$output .= '<td>
				<input type="hidden"
					name="ciatcount"
					id="ciatcount"
					value="'.$coofciat.'" >
			</td></tr>';
		// $columns.='Overall_Percentage,Overall_internal20';
		// $validate='validateLab(this)';
		$validate='validate(this)';

	}
	$columns.='total_assignment,Overall_Percentage,Overall_internal20';
	$query="select distinct upper(category) cat 
				from course c
				join branch_course bc
				on c.course_id=bc.course_id
				where branch_id='$dept' and batch_code='$batch' and bc.course_id='$sub' and semester_no='$sem';";
				$exe=mysqli_query($conn,$query);
				$res=mysqli_fetch_row($exe);
				$category=$res[0];
				// echo strpos($typecourse,'OE');
	if(strpos($category,'OE')==TRUE or strpos($category,'PE')==TRUE or strpos($category,'ELE')==TRUE ){
		$stusql="SELECT register_no r,concat(first_name,concat(' ',last_name)) fn 
				from student_details sd
				join elective el
				on sd.register_no=el.regno
				where branch_id='$dept' and el.batch='$batch' and semno='$sem' and subcode='$sub';";
	}
	else{

		$stusql="SELECT register_no r,concat(first_name,concat(' ',last_name)) fn 
					from student_details
					where branch_id='$dept' and batch='$batch' and 
					status like 'active';";
	}
	$stuexe=mysqli_query($conn,$stusql);
	//If student available
	if($stuexe->num_rows!=0){
		//Loading Each Students list
		while($stures=mysqli_fetch_array($stuexe)){
			$index++;
			$flag=0;
			$output .=  '<tr>
							<td>
								<input class="form-control" type="text" id=reg_'.$index.' name=reg_'.$index.' value=  '.$stures['r'].' readonly >
							</td>
							<td align="left"> ' . $stures['fn'].'</td>';
			// Check Already entry exist in table or not
			$checksql="select ".$columns." from internal_assessment 
						where register_no='".$stures['r']."' 
						and course_id='".$sub."' and 
						(type is NULL or type='".$ctype."' or type='')
						and assessment_id='".$ass."' ;";
			echo $checksql;
			$checkexe=mysqli_query($conn,$checksql);
			if(mysqli_num_rows($checkexe)>0){
				//Already Marks entered
				$checkres=mysqli_fetch_row($checkexe);
				for($i=1;$i<$numColumn;$i++){
					if($i==$numColumn-1 or $i==$numColumn-2)
					$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' value="'.$checkres[$i-1].'"  readonly></td>';
					else if((($checkres[$i-1]>0) or ($i>=$numColumn-2)) and($checkres[$i-1] != null  or ($i>=$numColumn-2)) ){
						if($_SESSION["role"]!="admin")
							$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' value="'.$checkres[$i-1].'"  readonly></td>';
						else
							$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' value="'.$checkres[$i-1].'"  onchange="return '.$validate.'"></td>';
					}
					else{
						$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return '.$validate.'"></td>';
					}
				}
			}
			else{
				for($i=1;$i<$numColumn;$i++){
					if($i==$numColumn-1 or $i==$numColumn-2)
						$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.'  readonly></td>';
					else if($i>=$numColumn-2)
						$output.='<td><input  class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.'  readonly ></td>';
					else
						$output.='<td><input class="form-control" id=v_'.$index.'_'.$i.' name=v_'.$index.'_'.$i.' onchange="return '.$validate.'"></td>';
				}
			}
		}
	}
	else{
		echo "No students in the specific Depatment in Particular Batch";
	}
	$output.= '<tr><td colspan="15" id="totalsum" align= "left">Total Number of students: '.$index.'</td>';
	$output.='<td><input type="hidden" value='.$index.' name="total" id="total"></td>
				<td><input type="text" value='.$numColumn.' name="ciatnumcolumn" id="ciatnumcolumn" hidden></td>
				<td><input type="text" value='.$columns.' name="columns" id="columns" hidden></td>
			</tr>';
	function ciatcountcalculation($conn,$batch,$calc){
		$ciatcountSQL = '
		SELECT Number_of_CIATs as ciatcount
		FROM regulation r
		JOIN batches b ON b.RegulationId = r.regulation_id
		WHERE r.type_course = ?
		AND b.BatchCode = ?
	';
		// echo $ciatcountSQL;
		$stmt = mysqli_prepare($conn, $ciatcountSQL);
		mysqli_stmt_bind_param($stmt, "ss", $calc, $batch);
		mysqli_stmt_execute($stmt);

		$result = mysqli_stmt_get_result($stmt);

		$row = mysqli_fetch_assoc($result);
			
		return  $row['ciatcount'];
	}

	echo $output;
?>
