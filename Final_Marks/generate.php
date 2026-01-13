<?php
    include "../assets/db/config.php";// Use connection variable as $conn
    // POST variable
    $ass=$batch=0;
    // regulation variable
    $regulationID=0;
    $rCourseType=$rInternalIAT=$rAttendance=$rAssignmet=$rMinInternal=$rExternal=$rMinExternal=$rPass=array();
    $rMaxAttempts=0;
    // regulation grade
    $rGradeId=$rGradeStart=$rGradeEnd=$rResult=array();
    //registration variable
    $registerNumber=$courseId=0;
    $toc=$moc='';
    //internal Mode Mark
    $iMark=-100;
    //final Result
    $finalResult='';
    $finalGradeId=$finalInternal=$finalExternal=$finalTotal=0;
    $success=$fail=0;
    //attempt
    $attempt=$isMaxAttemptOver=0;
    // External Mark
    $lExternalMark=$tExternalMark=$finalExternalLab=$finalExternalTheory=-100;
    $finalTheory=$finalLab=0;
    //Lab theory separate internal marks
    $lInternal=$tInternal=0;
    //embeded % variables
    $embCourseId=$lIntPercentage=$lExtPercentage=$tIntPercentage=$tExtPercentage=$embPass=array();
    //Internal marks variable
    $assignment=$attendance=$iatMark=$type=array();
    //Attendance variable
    $attStart=$attEnd=$attMark=array();
    $finalInternalTempTotal=$roundLabValue=$roundTValue=$tempInternal=0;
    if(isset($_GET['ass']) and isset($_GET['batch'])){
        $ass=$_GET['ass'];
        $batch=$_GET['batch'];
        //Get Rgulation Details
        $regulationSQL="select r.regulation_id,upper(r.type_course) toc,r.internal internal,r.attendance att,
                        r.assignment assign,r.min_internal mininternal,r.external external,
                        r.min_external minexternal,r.max_attempts_int maxattempt,
                        r.pass pass from regulation r
                        join batches b
                        on b.RegulationId= r.regulation_id
                        where b.BatchCode='".$batch."'";
        $regulationEXE=mysqli_query($conn,$regulationSQL);
        if($regulationEXE->num_rows > 0){
                $i=0;
                while($regulationResult=mysqli_fetch_array($regulationEXE)){
                $rCourseType[$i]=$regulationResult['toc'];
                $rInternalIAT[$i]=$regulationResult['internal'];
                $rAttendance[$i]=$regulationResult['att'];
                $rAssignmet[$i]=$regulationResult['assign'];
                $rMinInternal[$i]=$regulationResult['mininternal'];
                $rExternal[$i]=$regulationResult['external'];
                $rMinExternal[$i]=$regulationResult['minexternal'];
                $rPass[$i]=$regulationResult['pass'];
                $regulationID=$regulationResult['regulation_id'];
                $rMaxAttempts=$regulationResult['maxattempt'];
                $i++;
            }
            // Get Grade details for regulation
            $gradeSQL="select * from grade
                        where regulation_id='".$regulationID."'
                        order by start desc;";
            $gradeEXE=mysqli_query($conn,$gradeSQL);
            if($gradeEXE->num_rows > 0){
                $i=0;
                while($gradeResult=mysqli_fetch_array($gradeEXE)){
                    $rGradeId[$i]=$gradeResult['grade_id'];
                    $rGradeStart[$i]=$gradeResult['start'];
                    $rGradeEnd[$i]=$gradeResult['end'];
                    $rResult[$i]=$gradeResult['result'];
                    $i++;
                }
            }
            //Get Embeded subject % Details
            $getEmbDetailsSQL="select * from embedded_split
                                where regulation_id='".$regulationID."';";				
            $getEmbDetailsEXE=mysqli_query($conn,$getEmbDetailsSQL);
            if($getEmbDetailsEXE->num_rows>0){
                $i=0;
                while($getEmbDetailsRes=mysqli_fetch_array($getEmbDetailsEXE)){
                    $embCourseId[$i]=strtoupper($getEmbDetailsRes['course_type']);
                    $lIntPercentage[$i]=$getEmbDetailsRes['internal_lab'];
                    $tIntPercentage[$i]=$getEmbDetailsRes['internal_theory'];
                    $lExtPercentage[$i]=$getEmbDetailsRes['external_lab'];
                    $tExtPercentage[$i]=$getEmbDetailsRes['external_theory'];
                    $embPass[$i]=$getEmbDetailsRes['pass'];
                    $i++;
                }
            }
            //Get attendance mark for the regulation
            if(array_sum($rAttendance)/count($rAttendance)){
                $i=0;
                $getAttendanceSQL="select attendance_mark att, start,end
                                 from attendance
                                 where regulation_id='".$regulationID."';";
								
                $getAttendanceEXE=mysqli_query($conn,$getAttendanceSQL);
                if($getAttendanceEXE->num_rows > 0){
                    while($getAttendanceRes=mysqli_fetch_array($getAttendanceEXE)){
                        $attStart[$i]=$getAttendanceRes['start'];
                        $attEnd[$i]=$getAttendanceRes['end'];
                        $attMark[$i]=$getAttendanceRes['att'];
                        $i++;
                    }
                }
            }
        }
        // Get course details from exam registration
        $registerdDetails="select distinct er.register_no,er.course_id,upper(c.type_of_course) toc,
                            upper(c.mode_of_course) moc
                            from exam_registration er
                            join course c
                            on c.course_id=er.course_id
                            join student_details sd
                            on sd.register_no=er.register_no
                            where sd.batch='".$batch."' and c.regulation_id='".$regulationID."' 
                            and er.assessment_id='".$ass."';";
        $registerdDetailsEXE=mysqli_query($conn,$registerdDetails);
        if($registerdDetailsEXE->num_rows > 0){
            while($registerdDetailsResult=mysqli_fetch_array($registerdDetailsEXE)){
                $registerNumber=$registerdDetailsResult['register_no'];
                $courseId=$registerdDetailsResult['course_id'];
                $toc=$registerdDetailsResult['toc'];
                $moc=$registerdDetailsResult['moc'];
				//echo $moc;
                //Check Mark already Entered or not
                if(checkMarkEntry($registerNumber,$courseId,$ass)==0)	{			
                //internal mode subject
				//if($courseId=="21CS301" and $registerNumber==714021104002) print_r($toc);
                if($moc=="INTERNAL"){
							//$finalInternal=0;
                            $iMark=getExternalLab($ass,$registerNumber,$courseId);
                            $arrayIndex=findIndex($iMark,$rGradeStart);
                            $finalResult=$rResult[$arrayIndex];
                            $finalGradeId=$rGradeId[$arrayIndex];
                            saveResult($registerNumber,$iMark,$iMark,$finalInternal,$courseId,$ass,$finalGradeId,$finalResult);
							$finalInternal=$iMark=0;
                }
                // External mode subjects
                else{
                    // Get number of previous attempts & external Marks
                    $attempt=numberAttempts($registerNumber,$courseId,$toc);
					//echo $toc;
                    if($toc=="PRACTICAL") $lExternalMark=getExternalLab($ass,$registerNumber,$courseId);
                    else if($toc=="THEORY") $tExternalMark=getExternalTheory($ass,$registerNumber,$courseId);
                    else{
                        $lExternalMark=getExternalLab($ass,$registerNumber,$courseId);
                        $tExternalMark=getExternalTheory($ass,$registerNumber,$courseId);
                    }
					//if($courseId=="21CS301" and $registerNumber==714021104005) echo $tExternalMark;
                    //First Attempt
                    if($attempt==0){
                        $index=$arrayIndex=-1;
                        getInternalMarks($registerNumber,$courseId,$ass,$toc);
                        if(count($type)<=2){
                            $index=array_search($type[0],$rCourseType);
                            $roundLabValue=$rInternalIAT[$index]+$rAssignmet[$index]+$rAttendance[$index];
                            $iatInternal=($iatMark[0]/100)*$rInternalIAT[$index];
                            $assignInternal=($assignment[0]/100)*$rAssignmet[$index];
                            if($rAttendance[$index]!=0) $attInternal=$attMark[findIndex($attendance[0],$attStart)];
                            else $attInternal = 0;
                            $finalInternalTempTotal=$iatInternal+$assignInternal+$attInternal;
                            $finalResult=checkPassMark($finalInternalTempTotal,$rMinInternal[$index]);
							//if($courseId=="21CS301" and $registerNumber==714021104012) echo $finalResult;
                        }
                        if(count($type)==2){
                            $index=array_search($type[1],$rCourseType);
                            $roundTValue=$rInternalIAT[$index]+$rAssignmet[$index]+$rAttendance[$index];
                            //echo $courseId,$roundTValue;
							$tIatInternal=($iatMark[1]/100)*$rInternalIAT[$index];
                            $tAssignInternal=($assignment[1]/100)*$rAssignmet[$index];
                            $tAttInternal=$attMark[findIndex($attendance[1],$attStart)];
							//if($registerNumber==714021104001 and $courseId=="21CS321") echo $iatMark[1]."   ".$assignment[1]."   ".$attendance[1]."       ".$rInternalIAT[$index]."     ".$index;
							$tempInternal=$tIatInternal+$tAssignInternal+$tAttInternal;
							//if($registerNumber==714021104001 and $courseId=="21CS321") echo $tIatInternal."   ".$tAssignInternal."   ".$tAttInternal."       ".$tempInternal;
                            $finalResult=($finalResult=="PASS")?checkPassMark($tempInternal,$rMinInternal[$index]):$finalResult;
							//if($courseId=="21CS301" and $registerNumber==714021104005) echo $finalResult;
                        }
						//if($courseId=="21CS311" and $registerNumber==714021104002) print_r($rCourseType);
                        if($toc=="THEORY"){
							//$finalTotal=0;
                            $finalExternalTheory= ($tExternalMark == -1)?0:($tExternalMark/100)*$rExternal[$index];
                            $finalResult=($finalResult=="PASS")?checkPassMark($finalExternalTheory,$rMinExternal[$index]):$finalResult;
							//if($courseId=="21CS301" and $registerNumber==714021104012) echo $finalResult;
                            if($finalResult=="PASS"){
                                $finalTotal=$finalInternalTempTotal+$finalExternalTheory;
                                $finalResult=checkPassMark($finalTotal,$rPass[$index]);
                            }
                            if($tExternalMark ==-1) $arrayIndex=findIndex(-1,$rGradeStart);
                            else if($finalResult!="PASS") $arrayIndex=findIndex(0,$rGradeStart);
                            else $arrayIndex=findIndex($finalTotal,$rGradeStart);
							//if($courseId=="21CS301" and $registerNumber==714021104012) echo $finalTotal;
                            $finalResult=$rResult[$arrayIndex];
							//if($courseId=="21CS301" and $registerNumber==714021104012) print_r($rGradeStart);
                            $finalGradeId=$rGradeId[$arrayIndex];
								saveResult($registerNumber,$finalExternalTheory,$tExternalMark,$finalInternalTempTotal,$courseId,$ass,$finalGradeId,$finalResult);
								$finalTotal=$finalExternalTheory=$tExternalMark=$finalInternalTempTotal=0;
								//echo $finalTotal;
                        } 
                        else if($toc=="PRACTICAL"){
							//if($courseId=="21CS311" and $registerNumber=714021104002) echo $rExternal[$index];
                            $finalExternalLab= ($lExternalMark == -1)?0:($lExternalMark/100)*$rExternal[$index];
                            $finalResult=($finalResult=="PASS")?checkPassMark($finalExternalLab,$rMinExternal[$index]):$finalResult;
                            if($finalResult=="PASS"){
                                $finalTotal=$finalInternalTempTotal+$finalExternalLab;
                                $finalResult=checkPassMark($finalTotal,$rPass[$index]);
                            }
                            if($lExternalMark ==-1) $arrayIndex=findIndex(-1,$rGradeStart);
                            else if($finalResult!="PASS") $arrayIndex=findIndex(0,$rGradeStart);
                            else $arrayIndex=findIndex($finalTotal,$rGradeStart);
                            $finalResult=$rResult[$arrayIndex];
                            $finalGradeId=$rGradeId[$arrayIndex];
                            saveResult($registerNumber,$finalExternalLab,$lExternalMark,$finalInternalTempTotal,$courseId,$ass,$finalGradeId,$finalResult);
							$finalExternalLab=$lExternalMark=$finalInternalTempTotal=0;
                        }
                        else{
                            $lIndex=array_search("PRACTICAL",$rCourseType);
                            $finalExternalLab=($lExternalMark == -1)?0:($lExternalMark/100)*$rExternal[$lIndex];
							//if($registerNumber==714021104026 and $courseId=="21CS321") echo $finalResult;
                            $finalResult=($finalResult=="PASS")?checkPassMark($finalExternalLab,$rMinExternal[$lIndex]):$finalResult;
							//if($registerNumber==714021104026 and $courseId=="21CS321") echo $finalResult;
                            $tIndex=array_search("THEORY",$rCourseType);
                            $finalExternalTheory= ($tExternalMark == -1)?0:($tExternalMark/100)*$rExternal[$tIndex];
							//if($registerNumber==714021104002 and $courseId=="21CS322") echo $finalExternalTheory;
                            if($finalResult=="PASS") $finalResult=checkPassMark($finalExternalTheory,$rMinExternal[$tIndex]);
							//if($registerNumber==714021104026 and $courseId=="21CS321") echo $finalResult;
                            if($finalResult=="PASS"){
                                $finalTheory=$finalExternalTheory+$tempInternal;
                                $finalResult=checkPassMark($finalTheory,$rPass[$tIndex]);
								//if($registerNumber==714021104026 and $courseId=="21CS321") echo $tempInternal;
                                $finalLab=$finalExternalLab+$finalInternalTempTotal;
                                if($finalResult=="PASS") $finalResult=checkPassMark($finalLab,$rPass[$lIndex]);
                            }
                            $embIndex=array_search($toc,$embCourseId);
                            $finalExternal=(($lExternalMark/100)*$lExtPercentage[$embIndex])+(($tExternalMark/100)*$tExtPercentage[$embIndex]);
                            //echo $courseId,$roundTValue,$roundLabValue;
							$finalInternal=(($tempInternal/$roundTValue)*$tIntPercentage[$embIndex]+($finalInternalTempTotal/$roundLabValue)*$lIntPercentage[$embIndex]);
                            
							$finalTotal=$finalInternal+$finalExternal;
                            if($lExternalMark ==-1 or $tExternalMark ==-1) $arrayIndex=findIndex(-1,$rGradeStart);
                            else if($finalResult!="PASS") $arrayIndex=findIndex(0,$rGradeStart);
                            else $arrayIndex=findIndex($finalTotal,$rGradeStart);
                            $finalResult=$rResult[$arrayIndex];
                            $finalGradeId=$rGradeId[$arrayIndex];
							if($lExternalMark ==-1 or $tExternalMark ==-1) $tempE=-1;
							else $tempE=-200;
							saveResult($registerNumber,$finalExternal,$tempE,$finalInternal,$courseId,$ass,$finalGradeId,$finalResult);
                            if($finalResult!="PASS") saveEmbeded($registerNumber,$courseId,$finalInternalTempTotal,$tempInternal,$finalExternalLab,$finalExternalTheory,$ass);
							$finalExternal=$finalInternal=$finalTotal=0;
                        }
                    }
                    // Arrear attempt
                    else{//Embeded
                        if($toc!="THEORY" and $toc!="PRACTICAL"){
                            $lIndex=array_search("PRACTICAL",$rCourseType);
                            $finalExternalLab=($lExternalMark == -1)?0:($lExternalMark/100)*$rExternal[$lIndex];
                            $finalResult=checkPassMark($finalExternalLab,$rMinExternal[$lIndex]);
                            $tIndex=array_search("THEORY",$rCourseType);
                            $finalExternalTheory= ($tExternalMark == -1)?0:($tExternalMark/100)*$rExternal[$tIndex];
                            if($finalResult=="PASS") $finalResult=checkPassMark($finalExternalTheory,$rMinExternal[$tIndex]);
                            if($finalResult=="PASS"){
                                $finalTheory=$finalExternalTheory+$tInternal;
                                $finalResult=checkPassMark($finalTheory,$rPass[$tIndex]);
                                $finalLab=$finalExternalLab+$lInternal;
                                if($finalResult=="PASS") $finalResult=checkPassMark($finalLab,$rPass[$lIndex]);
                            }
                            if($attempt>=$rMaxAttempts and $finalResult!="PASS"){
                                $finalResult=checkPassMark($finalExternalLab,$rPass[$lIndex]);
                                if($finalResult=="PASS") $finalResult=checkPassMark($finalExternalTheory,$rPass[$tIndex]);
                            }
                            $embIndex=array_search($toc,$embCourseId);
                            $finalExternal=(($lExternalMark/100)*$lExtPercentage[$embIndex])+(($tExternalMark/100)*$tExtPercentage[$embIndex]);
                            $finalTotal=$finalInternal+$finalExternal;
                            if($lExternalMark ==-1 or $tExternalMark ==-1) $arrayIndex=findIndex(-1,$rGradeStart);
                            else if($finalResult!="PASS") $arrayIndex=findIndex(0,$rGradeStart);
                            else $arrayIndex=findIndex($finalTotal,$rGradeStart);
                            $finalResult=$rResult[$arrayIndex];
                            $finalGradeId=$rGradeId[$arrayIndex];
							if($lExternalMark ==-1 or $tExternalMark ==-1) $tempE=-1;
							else $tempE=-200;
                            saveResult($registerNumber,$finalExternal,$tempE,$finalInternal,$courseId,$ass,$finalGradeId,$finalResult);
							if($finalResult!="PASS") saveEmbeded($registerNumber,$courseId,$lInternal,$tInternal,$finalExternalLab,$finalExternalTheory,$ass);
							$finalExternal=$finalInternal=$finalTotal=$tInternal=$lInternal=0;
                        }//Theory
                        else if($toc=="THEORY"){
                            $tIndex=array_search("THEORY",$rCourseType);
                            $finalExternalTheory= ($tExternalMark == -1)?0:($tExternalMark/100)*$rExternal[$tIndex];
                            $finalResult=checkPassMark($finalExternalTheory,$rMinExternal[$tIndex]);
                            if($finalResult=="PASS"){
                                $finalTotal=$finalInternal+$finalExternalTheory;
                                $finalResult=checkPassMark($finalTotal,$rPass[$tIndex]);
                                if($attempt>=$rMaxAttempts and $finalResult!="PASS"){
                                    $finalResult=checkPassMark($finalExternalTheory,$rPass[$tIndex]);
                                }
                            }
                            if($tExternalMark ==-1) $arrayIndex=findIndex(-1,$rGradeStart);
                            else if($finalResult!="PASS") $arrayIndex=findIndex(0,$rGradeStart);
                            else $arrayIndex=findIndex($finalTotal,$rGradeStart);
                            $finalResult=$rResult[$arrayIndex];
                            $finalGradeId=$rGradeId[$arrayIndex];
                            saveResult($registerNumber,$finalExternalTheory,$tExternalMark,$finalInternal,$courseId,$ass,$finalGradeId,$finalResult);
							$finalExternalTheory=$tExternalMark=$finalInternal=$finalTotal=0;
                        }//Practical
                        else{
                            $lIndex=array_search("PRACTICAL",$rCourseType);
                            $finalExternalLab= ($lExternalMark == -1)?0:($lExternalMark/100)*$rExternal[$lIndex];
                            $finalResult=checkPassMark($finalExternalLab,$rMinExternal[$lIndex]);
                            if($finalResult=="PASS"){
                                $finalTotal=$finalInternal+$finalExternalLab;
                                $finalResult=checkPassMark($finalTotal,$rPass[$lIndex]);
                                if($attempt>=$rMaxAttempts and $finalResult!="PASS"){
                                    $finalResult=checkPassMark($finalExternalLab,$rPass[$lIndex]);
                                }
                            }
                            if($lExternalMark ==-1) $arrayIndex=findIndex(-1,$rGradeStart);
                            else if($finalResult!="PASS") $arrayIndex=findIndex(0,$rGradeStart);
                            else $arrayIndex=findIndex($finalTotal,$rGradeStart);
                            $finalResult=$rResult[$arrayIndex];
                            $finalGradeId=$rGradeId[$arrayIndex];
                            saveResult($registerNumber,$finalExternalLab,$lExternalMark,$finalInternal,$courseId,$ass,$finalGradeId,$finalResult);
							$finalExternalLab=$lExternalMark=$finalInternal=$finalTotal=0;
                        }
                    }
                }
            }
        }
        }
    }
    // Userdefined Functions for mark calculations
    // Check already Mark entered or not
    function checkMarkEntry($reg,$course,$ass){
        global $conn;
        $checkSQL="select * from final_assessment
                    where assessment_id='".$ass."' and register_no='".$reg."' 
                    and course_id='".$course."';";
        //echo $checkSQL;
        $checkEXE=mysqli_query($conn,$checkSQL);
    if ($checkEXE->num_rows > 0) return $checkEXE->num_rows;
        else return 0;
    }
    // Insert data into final assessment
    function  saveResult($reg,$externalMark80,$externalMark100,$internalMark,$course,$ass,$grade,$result){
        global $conn;
		$total=$internalMark+$externalMark80;
        $insertResultSQL="insert into final_assessment
                            (register_no,course_id,Final_internal,External_outof80,External_Outof100,
                            Total,grade_id,assessment_id,result) values
                            ('".$reg."','".$course."','".$internalMark."','".$externalMark80."',
                            '".$externalMark100."','".$total."','".$grade."','".$ass."','".$result."');";
       // echo $insertResultSQL;
		if(mysqli_query($conn,$insertResultSQL)){
            $GLOBALS['success']++;
        }
        else{
            $GLOBALS['fail']++;
        }
		//echo "success".$GLOBALS['success'];
		//echo "fail".$GLOBALS['fail'];
		
    }
    // Insert embeded marks into embeded table
    function saveEmbeded($registerNumber,$courseId,$labInternal,$TheoryInternal,$finalExternalLab,$finalExternalTheory,$ass){
        global $conn;
		$totalTheory=round($TheoryInternal,0)+round($finalExternalTheory,0);
		$totalLab=round($labInternal,0)+round($finalExternalLab,0);
		$insertEmbMarksSQL="insert into embedded_internal
                               (register_no,course_id,assessment_id,lab_internal,
                               theory_internal,lab_external,theory_external,total_theory,total_lab) values 
                               ('".$registerNumber."','".$courseId."','".$ass."','".$labInternal."',
                                '".$TheoryInternal."','".$finalExternalLab."','".$finalExternalTheory."',
								'".$totalTheory."','".$totalLab."');";
        //echo $insertEmbMarksSQL;	
		mysqli_query($conn,$insertEmbMarksSQL);
		//echo $insertEmbMarksSQL;
    }
    //Get number of Attempts and if arrear internal mark
    function numberAttempts($reg,$course,$toc){
        global $conn;
		$attemptSQL="select * from final_assessment
                        where register_no='".$reg."' and course_id='".$course."';";
        $attemptEXE=mysqli_query($conn,$attemptSQL);
        if($attemptEXE->num_rows > 0){//Over all Internal Mark
            $GLOBALS['finalInternal']=0;
            while($attemptResult=mysqli_fetch_array($attemptEXE)){
                $GLOBALS['finalInternal']=$attemptResult['Final_internal'];
            }
            // Embeded subject lab and theory internal marks
            if($toc!="THEORY" and $toc!="PRACTICAL"){
                $GLOBALS['lInternal']=0;
                $GLOBALS['tInternal']=0;
                $embInternal="select * from embedded_internal
                                where register_no='".$reg."' and course_id='".$course."';";
                $embInternalEXE=mysqli_query($conn,$embInternal);
                if($embInternalEXE->num_rows > 0){
                    while($embInternalRes=mysqli_fetch_array($embInternalEXE)){
                        $GLOBALS['lInternal']=$embInternalRes['lab_internal'];
                        $GLOBALS['tInternal']=$embInternalRes['theory_internal'];
                    }
                }
            }
            return $attemptEXE->num_rows;
        }
        else return 0;
    }
    //Get Lab external marks
    function getExternalLab($ass,$reg,$course){
		global $conn;
        $getMarkSQL="select mark from final_lab_marks
                        where register_no='".$reg."' and course_id='".$course."' 
                        and assessment_id='".$ass."';";
        $getMarkEXE=mysqli_query($conn,$getMarkSQL);
        if($getMarkEXE -> num_rows > 0){
            $tempMark=-10;
            while($getMarkRes=mysqli_fetch_array($getMarkEXE)){
                $tempMark=$getMarkRes['mark'];
            }
            return $tempMark;
        }
        else{
            return -1;
        }
    }
    //Get theory External Mark
    function getExternalTheory($ass,$reg,$course){
		//echo "hi";
        global $conn;
		$getMarkSQL="select mark from dummy_number
                        where register_no='".$reg."' and course_id='".$course."'
                        and assessment_id='".$ass."';";
		//echo $getMarkSQL;
        $getMarkEXE=mysqli_query($conn,$getMarkSQL);
        if($getMarkEXE -> num_rows > 0){
            $tempMark=-10;
            while($getMarkRes=mysqli_fetch_array($getMarkEXE)){
                $tempMark=$getMarkRes['mark'];
            }
            if($tempMark == null) return -1;
            else return $tempMark;
        }
        else{
            return -1;
        }
    }
    //Get grade index and attendance index
    function findIndex($mark,$start){
        // Ab for internal mode
        if($mark==-1){
            $arrayIndex=array_search(-1,$start);
            return $arrayIndex;
        }//Present
        else{
            foreach ($start as $value){//False gives grade ID
                if(!(round($mark,0) < $value)){
                    $arrayIndex=array_search($value, $start);
                    return $arrayIndex;
                }
            }
        }
    }
    // Check Pass Details
    function checkPassMark($mark,$passMark){
        if(round($mark,0) >= $passMark) return "PASS";
        else return "FAIL";
    }
    //Get internal Marks for First attempt
    function getInternalMarks($reg,$course,$ass,$toc){
        global $assignment,$attendance,$iatMark,$type,$conn;
		$type=$assignment=$attendance=$iatMark=array();
        $i=0;
        $internalMarkSQL="select Overall_Percentage,total_assignment,
								Overall_internal20,upper(type) t
                                from internal_assessment
                                where register_no='".$reg."' and assessment_id='".$ass."'
                                and course_id='".$course."'
								order by type;";
            $internalMarkEXE=mysqli_query($conn,$internalMarkSQL);
            if($internalMarkEXE->num_rows > 0){
                while($internalMarkRes=mysqli_fetch_array(($internalMarkEXE))){
                    $assignment[$i]=$internalMarkRes['total_assignment'];
                    $attendance[$i]=$internalMarkRes['Overall_Percentage'];
                    $iatMark[$i]=$internalMarkRes['Overall_internal20'];
					if($toc=="THEORY" or $toc=="PRACTICAL") $type[$i]=$toc;
					else $type[$i]=$internalMarkRes['t'];
                    $i++;
                }
            }
    
    }
echo "success".$GLOBALS['success'];
echo "fail".$GLOBALS['fail'];
?>
