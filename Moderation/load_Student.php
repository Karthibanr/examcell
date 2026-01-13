<?php
include "../assets/db/config.php";
$batch = $_GET['batch'];
$dept = $_GET['branch'];
$mark = $_GET['Mod_mark'];
$ass = $_GET['ass'];
$output = '';
$min_internal=$min_external=$pass=$external=$type_course=$courseType=$internalLab=$internalTheory=$externalLab=$externalTheory=$embPass=array();
$index = $subindex = $count = $typeIndex = $moderatedExternal = $moderatedTotal = $labInt = $theoryInt = $labExt = $theoryExt = $theory100 = $lab100 = 0;
$minexternalTheory100 = $minexternalLab100 = $labDiff = $theoryDiff = $row = $col = 0;
$regNum=0;
$output1='';
$output1.='<table class="table table-hover progress-table text-center" border=1 hidden>';
// Get Theory and Lab Mark details as per regulation
$marksql = "select min_internal,min_external,pass,external,type_course from regulation r 
				join batches b on b.RegulationId=r.regulation_id
				where b.BatchCode='$batch';";
$markexe = mysqli_query($conn, $marksql);
if ($markexe->num_rows != 0){
	$output1.='<tr>
				<th>Min Internal</th>
				<th>Min External</th>
				<th>Pass</th>
				<th>External</th>
				<th>Type of Course</th>
			</tr>';
	
	while ($markans = mysqli_fetch_array($markexe)){
		$i=strtolower($markans["type_course"]);
		$output1.='<tr>
					<td><input type="text" class="form-control" id="minInt_'.$i.'" value="'.$markans["min_internal"].'" readonly></td>
					<td><input type="text" class="form-control" id="minExt_'.$i.'" value="'.$markans["min_external"].'" readonly></td>
					<td><input type="text" class="form-control" id="pass_'.$i.'" value="'.$markans["pass"].'" readonly></td>
					<td><input type="text" class="form-control" id="ext_'.$i.'" value="'.$markans["external"].'" readonly></td>
					<td><input type="text" class="form-control" id="typecourse_'.$i.'" value="'.$markans["type_course"].'" readonly></td>
				</tr>';
		array_push($min_internal,$markans['min_internal']);
		array_push($min_external,$markans['min_external']);
		array_push($pass , $markans['pass']);
		array_push($external , $markans['external']);
		array_push($type_course , $markans['type_course']);
		
	}
}
$output1.='</table>
			<table class="table table-hover progress-table text-center" border=1 hidden>';

//Get embedded split details as per regulation
$embsql="select distinct es.* 
			from embedded_split es 
			join student_details sd 
			on es.regulation_id=sd.regulation_id 
			where sd.batch='$batch';";
$embexe = mysqli_query($conn, $embsql);
if ($embexe->num_rows != 0){
	$output1.='<tr>
				<th>courseType</th>
				<th>Internal Lab</th>
				<th>Internal Theory</th>
				<th>External Lab</th>
				<th>External Theory</th>
				<th>Pass</th>
			</tr>';
	
	while ($embans = mysqli_fetch_array($embexe)){
		$i=substr($embans["course_type"],-4);
		$output1.='<tr>
					<td><input type="text"  class="form-control" id="type_'.$i.'" value="'.$embans["course_type"].'" readonly></td>
					<td><input type="text" class="form-control" id="intLab_'.$i.'" value="'.$embans["internal_lab"].'" readonly></td>
					<td><input type="text" class="form-control" id="intTheory_'.$i.'" value="'.$embans["internal_theory"].'" readonly></td>
					<td><input type="text" class="form-control" id="extLab_'.$i.'" value="'.$embans["external_lab"].'" readonly></td>
					<td><input type="text" class="form-control" id="extTheory_'.$i.'" value="'.$embans["external_theory"].'" readonly></td>
					<td><input type="text" class="form-control" id="ePass_'.$i.'" value="'.$embans["pass"].'" readonly></td>
				</tr>';
		array_push($courseType,$embans['course_type']);
		array_push($internalLab,$embans['internal_lab']);
		array_push($internalTheory , $embans['internal_theory']);
		array_push($externalLab , $embans['external_lab']);
		array_push($externalTheory , $embans['external_theory']);
		array_push($embPass , $embans['pass']);
		
	}
}
$output1.='</table>
			<table class="table table-hover progress-table text-center" border=1 hidden>';
//grade details as per regulation
$gradesql="SELECT grade_letter, grade_id,grade_value,start,end FROM grade g 
			join batches b on g.regulation_id=b.RegulationId
			where b.BatchCode='$batch';";
$output1.="<tr>
			<th>Grade letter</th>
			<th>Grade ID</th>
			<th>Grade value</th>
			<th>Start range</th>
			<th>End range</th>
		</tr>";
$gradeexe=mysqli_query($conn,$gradesql);
$i=0;
while($graderes=mysqli_fetch_array($gradeexe)){
	$output1.='<tr>
				<td><input type="text"  class="form-control" id="gradeLetter_'.$i.'" value="'.$graderes["grade_letter"].'" readonly></td>
				<td><input type="text"  class="form-control" id="gradeId_'.$i.'" value="'.$graderes["grade_id"].'" readonly></td>
				<td><input type="text"  class="form-control" id="gradeVal_'.$i.'" value="'.$graderes["grade_value"].'" readonly></td>
				<td><input type="text"  class="form-control" id="startRange_'.$i.'" value="'.$graderes["start"].'"  readonly></td>
				<td><input type="text"  class="form-control" id="endRange_'.$i.'" value="'.$graderes["end"].'" readonly></td>
				</tr>';
	$i++;
}
$output1.='</table><input type="text" id="totGrade" value="'.$i.'" hidden>';

//Base output template
$output.='<table class="table table-hover progress-table text-center" border=1><tr>';
$output.='<td style="width:10%;">Register Number</td>';
$output.='<td style="width:8%;">Course Code</td>';
$output.='<td style="width:2%;" hidden>finalInt</td>';
$output.='<td style="width:3%;">Internal (T)</td>';
$output.='<td style="width:2%;">External100 (T)</td>';
$output.='<td style="width:3%;">Internal (L)</td>';
$output.='<td style="width:2%;">External100 (L)</td>';
$output.='<td style="width:2%;" hidden>Ext80</td>';
$output.='<td style="width:2%;" hidden>Gradeid</td>';
$output.='<td style="width:2%;" hidden>ModExt80 (T)</td>';
$output.='<td style="width:2%;" hidden>ModExt80 (L)</td>';
$output.='<td style="width:2%;" hidden>embExtTot</td>';
$output.='<td style="width:2%;" hidden>Mod Grade Id</td>';
$output.='<td style="width:3%;">Mod Grade Letter</td>';
$output.='<td style="width:2%;" hidden>Total</td>';
$output.='<td style="width:3%;">ModTotal</td>';
$output.='<td style="width:2%;">Moderated External Mark (T)</td>';
$output.='<td style="width:2%;">Moderated External Mark (L)</td>';
$output.='<td style="width:3%;">Pass/Fail</td>';
$output.='<td style="width:2%;" hidden>CourseType</td>';
$output.='<td style="width:7%;">Remark</td>';
$output.='</tr>';



// Get failed subject details along with register numbers
$uniqsql = "Select fa.register_no r,fa.course_id cid,Final_internal,external_outof100,External_outof80 ext80,Total,type_of_course,grade_id
			from final_assessment fa 
			join student_details sd 
			on sd.register_no=fa.register_no 
			join branch_course bc 
			on bc.course_id=fa.course_id 
			join course c 
			on c.course_id=fa.course_id
			where fa.assessment_id='$ass' and fa.result in ('fail','RA') and sd.batch='$batch' 
			and bc.batch_code='$batch' and bc.branch_id='$dept' and bc.branch_id=sd.branch_id
			order by fa.register_no;";
		// echo $uniqsql;
$uniqexe = mysqli_query($conn, $uniqsql);
if ($uniqexe->num_rows != 0){
	while ($uniqres = mysqli_fetch_array($uniqexe)){
		if($uniqres['external_outof100']!=-200){ // Normal theory and Lab
			$typeIndex=findIndex($uniqres['type_of_course'],$type_course);
			$moderatedExternal=(($mark+$uniqres['external_outof100'])/100)*$external[$typeIndex];
			$moderatedTotal=$moderatedExternal+$uniqres['Final_internal'];
			if($moderatedExternal>=$min_external[$typeIndex] and $moderatedTotal>=$pass[$typeIndex]){
				if($regNum!=0 and $regNum!=$uniqres["r"]){
					$output.='<tr style="background-color:#D1F2EB;">
									<td><input type="text" class="form-control" id="script_'.$row.'" name="script_'.$row.'" value="'.$col.'" hidden></td>
									<td colspan="7" style="text-align:right;">Moderated Total</td>
									<td colspan="2"><input type="text" class="form-control" id="mt_'.$row.'" value="0" readonly></td></tr>';
									$row++;
									$col=0;	
								}
							$regNum=$uniqres["r"];
				$output.='<tr>
				<td><input type="text" class="form-control" id="reg_'.$row.'" name="reg_'.$row.'" value="'.$uniqres['r'].'" readonly></td>
				<td><input type="text" class="form-control" id="cid_'.$row.'_'.$col.'" name="cid_'.$row.'_'.$col.'" value="'.$uniqres['cid'].'" readonly></td>';
					if(strtolower($uniqres['type_of_course'])=='theory'){
						$output.='<td hidden><input type="text" class="form-control" id="finalInt_'.$row.'_'.$col.'" name="finalInt_'.$row.'_'.$col.'" value="'.$uniqres['Final_internal'].'" readonly></td>
								<td><input type="text" class="form-control" id="tInt_'.$row.'_'.$col.'" name="tInt_'.$row.'_'.$col.'" value="'.$uniqres['Final_internal'].'" readonly></td>
								<td><input type="text" class="form-control" id="tExt_'.$row.'_'.$col.'" name="tExt_'.$row.'_'.$col.'" value="'.$uniqres['external_outof100'].'" readonly></td>
								<td><input type="text" class="form-control" id="lInt_'.$row.'_'.$col.'" name="lInt_'.$row.'_'.$col.'" value="" readonly></td>
								<td><input type="text" class="form-control" id="lExt_'.$row.'_'.$col.'" name="lExt_'.$row.'_'.$col.'" value="" readonly></td>
								<td hidden><input type="text" class="form-control" id="tExt80_'.$row.'_'.$col.'" name="tExt80_'.$row.'_'.$col.'" value="'.$uniqres['ext80'].'" readonly></td>
								<td hidden><input type="text" class="form-control" id="gradeid_'.$row.'_'.$col.'" name="gradeid_'.$row.'_'.$col.'" value="'.$uniqres['grade_id'].'" readonly></td>
								<td hidden><input type="text" class="form-control" id="tmodExt80_'.$row.'_'.$col.'" name="tmodExt80_'.$row.'_'.$col.'" value="" readonly></td>
								<td hidden><input type="text" class="form-control" id="lmodExt80_'.$row.'_'.$col.'" name="lmodExt80_'.$row.'_'.$col.'" value="" readonly></td>
								<td hidden><input type="text" class="form-control" id="modExtTot_'.$row.'_'.$col.'" name="modExtTot_'.$row.'_'.$col.'" value="" readonly></td>
								<td hidden><input type="text" class="form-control" id="modGradeid_'.$row.'_'.$col.'" name="modGradeid_'.$row.'_'.$col.'" value="" readonly></td>
								<td><input type="text" class="form-control" id="modGradeLetter_'.$row.'_'.$col.'" name="modGradeLetter_'.$row.'_'.$col.'" value="" readonly></td>';
						$output.='<td hidden><input type="text" class="form-control" id="tot_'.$row.'_'.$col.'" name="tot_'.$row.'_'.$col.'" value="'.$uniqres['Total'].'" readonly></td>
								<td><input type="text" class="form-control" id="modTot_'.$row.'_'.$col.'" name="modTot_'.$row.'_'.$col.'" value="" readonly></td>
								<td><input type="text" class="form-control updateMark" id="tModmark_'.$row.'_'.$col.'" name="tModmark_'.$row.'_'.$col.'" value="0"></td>
								<td><input type="text" class="form-control updateMark" id="lModmark_'.$row.'_'.$col.'" name="lModmark_'.$row.'_'.$col.'" value="0" readonly></td>
								<td><input type="text" class="form-control" id="pf_'.$row.'_'.$col.'" name="pf_'.$row.'_'.$col.'" value="Fail" readonly></td>
								<td hidden><input type="text" class="form-control" id="type_'.$row.'_'.$col.'" name="type_'.$row.'_'.$col.'" value="'.strtolower($uniqres['type_of_course']).'" readonly></td>
								<td id="remark_'.$row.'_'.$col.'"></td>
							</tr>';
					}
					else if(strtolower($uniqres['type_of_course'])=='practical'){
						$output.='<td hidden><input type="text" class="form-control" id="finalInt_'.$row.'_'.$col.'" name="finalInt_'.$row.'_'.$col.'" value="'.$uniqres['Final_internal'].'" readonly></td>
								<td><input type="text" class="form-control" id="tInt_'.$row.'_'.$col.'" name="tInt_'.$row.'_'.$col.'" value="" readonly></td>
								<td><input type="text" class="form-control" id="tExt_'.$row.'_'.$col.'" name="tExt_'.$row.'_'.$col.'" value="" readonly></td>
								<td><input type="text" class="form-control" id="lInt_'.$row.'_'.$col.'" name="lInt_'.$row.'_'.$col.'" value="'.$uniqres['Final_internal'].'" readonly></td>
								<td><input type="text" class="form-control" id="lExt_'.$row.'_'.$col.'" name="lExt_'.$row.'_'.$col.'" value="'.$uniqres['external_outof100'].'" readonly></td>
								<td hidden><input type="text" class="form-control" id="tExt80_'.$row.'_'.$col.'" name="tExt80_'.$row.'_'.$col.'" value="'.$uniqres['ext80'].'" readonly></td>
								<td hidden><input type="text" class="form-control" id="gradeid_'.$row.'_'.$col.'" name="gradeid_'.$row.'_'.$col.'" value="'.$uniqres['grade_id'].'" readonly></td>
								<td hidden><input type="text" class="form-control" id="tmodExt80_'.$row.'_'.$col.'" name="tmodExt80_'.$row.'_'.$col.'" value="" readonly></td>
								<td hidden><input type="text" class="form-control" id="lmodExt80_'.$row.'_'.$col.'" name="lmodExt80_'.$row.'_'.$col.'" value="" readonly></td>
								<td hidden><input type="text" class="form-control" id="modExtTot_'.$row.'_'.$col.'" name="modExtTot_'.$row.'_'.$col.'" value="" readonly></td>
								<td hidden><input type="text" class="form-control" id="modGradeid_'.$row.'_'.$col.'" name="modGradeid_'.$row.'_'.$col.'" value="" readonly></td>
								<td><input type="text" class="form-control" id="modGradeLetter_'.$row.'_'.$col.'" name="modGradeLetter_'.$row.'_'.$col.'" value="" readonly></td>';
						$output.='<td hidden><input type="text" class="form-control" id="tot_'.$row.'_'.$col.'" name="tot_'.$row.'_'.$col.'" value="'.$uniqres['Total'].'" readonly></td>
								<td><input type="text" class="form-control" id="modTot_'.$row.'_'.$col.'" name="modTot_'.$row.'_'.$col.'" value="" readonly></td>
								<td><input type="text" class="form-control updateMark" id="tModmark_'.$row.'_'.$col.'" name="tModmark_'.$row.'_'.$col.'" value="0" readonly></td>
								<td><input type="text" class="form-control updateMark" id="lModmark_'.$row.'_'.$col.'" name="lModmark_'.$row.'_'.$col.'" value="0"></td>
								<td><input type="text" class="form-control" id="pf_'.$row.'_'.$col.'" name="pf_'.$row.'_'.$col.'" value="Fail" readonly></td>
								<td hidden><input type="text" class="form-control" id="type_'.$row.'_'.$col.'" name="type_'.$row.'_'.$col.'" value="'.strtolower($uniqres['type_of_course']).'" readonly></td>
								<td id="remark_'.$row.'_'.$col.'"></td>
							</tr>';
					}
					
					$col++;
							
			}
		}
		else{ // Embedded Subjects
			$typeIndex=findIndex($uniqres['type_of_course'],$courseType);
			$cType=substr($uniqres['type_of_course'],-4);
			$emdSubSQL='select * from embedded_internal
							where register_no="'.$uniqres['r'].'" and course_id="'.$uniqres['cid'].'" 
							and assessment_id="'.$ass.'"';
			$emdSubEXE=mysqli_query($conn,$emdSubSQL);
			if($emdSubEXE->num_rows>0){
				while($emdSubRes=mysqli_fetch_array($emdSubEXE)){
					$labInt=$emdSubRes['lab_internal'];
					$theoryInt=$emdSubRes['theory_internal'];
					$labExt=$emdSubRes['lab_external'];
					$theoryExt=$emdSubRes['theory_external'];
				}
				$theoryIndex=findIndex('Theory',$type_course);
				$minexternalTheory100=($min_external[$theoryIndex]/$external[$theoryIndex])*100;
				$theory100=floor(($theoryExt/$external[$theoryIndex])*100);

				$practicalIndex=findIndex('Practical',$type_course);
				$minexternalLab100=($min_external[$practicalIndex]/$external[$practicalIndex])*100;
				$lab100=floor(($labExt/$external[$practicalIndex])*100);

				if($theory100<=$minexternalTheory100)	$theoryDiff=$minexternalTheory100-$theory100;
				else	$theoryDiff=0;
				if($lab100<=$minexternalLab100)		$labDiff=$minexternalLab100-$lab100;
				else	$labDiff=0;
				if($uniqres['r']=='714022105014')
				echo $lab100."min".$minexternalLab100.$labDiff."Embedded".$theoryDiff;
				if($labDiff + $theoryDiff <= $mark){
					if($regNum!=0 and $regNum!=$uniqres["r"]){
						$output.='<tr style="background-color:#D1F2EB;">
									<td><input type="text" class="form-control" id="script_'.$row.'" name="script_'.$row.'" value="'.$col.'" hidden></td>
									<td colspan="7" style="text-align:right;">Moderated Total</td>
									<td colspan="2"><input type="text" class="form-control" id="mt_'.$row.'" name="mt_'.$row.'" value="0" readonly></td></tr>';
									$row++;
									$col=0;
								}
								$regNum=$uniqres["r"];
					$output.='<tr>
									<td><input type="text" class="form-control" id="reg_'.$row.'" name="reg_'.$row.'" value="'.$uniqres['r'].'" readonly></td>
									<td><input type="text" class="form-control" id="cid_'.$row.'_'.$col.'" name="cid_'.$row.'_'.$col.'" value="'.$uniqres['cid'].'" readonly></td>
									<td hidden><input type="text" class="form-control" id="finalInt_'.$row.'_'.$col.'" name="finalInt_'.$row.'_'.$col.'" value="'.$uniqres['Final_internal'].'" readonly></td>
									<td><input type="text" class="form-control" id="tInt_'.$row.'_'.$col.'" name="tInt_'.$row.'_'.$col.'" value="'.$theoryInt.'" readonly></td>
									<td><input type="text" class="form-control" id="tExt_'.$row.'_'.$col.'" name="tExt_'.$row.'_'.$col.'" value="'.$theory100.'" readonly></td>			
									<td><input type="text" class="form-control" id="lInt_'.$row.'_'.$col.'" name="lInt_'.$row.'_'.$col.'" value="'.$labInt.'" readonly></td>
									<td><input type="text" class="form-control" id="lExt_'.$row.'_'.$col.'" name="lExt_'.$row.'_'.$col.'" value="'.$lab100.'" readonly></td>
									<td hidden><input type="text" class="form-control" id="tExt80_'.$row.'_'.$col.'" name="tExt80_'.$row.'_'.$col.'" value="" readonly></td>
									<td hidden><input type="text" class="form-control" id="gradeid_'.$row.'_'.$col.'" name="gradeid_'.$row.'_'.$col.'" value="'.$uniqres['grade_id'].'" readonly></td>
									<td hidden><input type="text" class="form-control" id="tmodExt80_'.$row.'_'.$col.'" name="tmodExt80_'.$row.'_'.$col.'" value="" readonly></td>
									<td hidden><input type="text" class="form-control" id="lmodExt80_'.$row.'_'.$col.'" name="lmodExt80_'.$row.'_'.$col.'" value="" readonly></td>
									<td hidden><input type="text" class="form-control" id="modExtTot_'.$row.'_'.$col.'" name="modExtTot_'.$row.'_'.$col.'" value="" readonly></td>
									<td hidden><input type="text" class="form-control" id="modGradeid_'.$row.'_'.$col.'" name="modGradeid_'.$row.'_'.$col.'" value="" readonly></td>
									<td><input type="text" class="form-control" id="modGradeLetter_'.$row.'_'.$col.'" name="modGradeLetter_'.$row.'_'.$col.'" value="" readonly></td>
									<td hidden><input type="text" class="form-control" id="tot_'.$row.'_'.$col.'" name="tot_'.$row.'_'.$col.'" value="'.$uniqres['Total'].'" readonly></td>
									<td><input type="text" class="form-control" id="modTot_'.$row.'_'.$col.'" name="modTot_'.$row.'_'.$col.'" value="0" readonly></td>
									<td><input type="text" class="form-control updateMark" id="tModmark_'.$row.'_'.$col.'" name="tModmark_'.$row.'_'.$col.'" value="0"></td>
									<td><input type="text" class="form-control updateMark" id="lModmark_'.$row.'_'.$col.'" name="lModmark_'.$row.'_'.$col.'" value="0"></td>
									<td><input type="text" class="form-control" id="pf_'.$row.'_'.$col.'" name="pf_'.$row.'_'.$col.'" value="Fail" readonly></td>
									<td hidden><input type="text" class="form-control" id="type_'.$row.'_'.$col.'" name="type_'.$row.'_'.$col.'" value="'.$cType.'" readonly></td>
									<td id="remark_'.$row.'_'.$col.'"></td>
								</tr>';
					$col++;
				}
			}
	}
		// $regNum=$uniqres["r"];
	}
	$output.='<tr style="background-color:#D1F2EB;">
				<td><input type="text" class="form-control" id="script_'.$row.'" name="script_'.$row.'" value="'.$col.'" hidden></td>
				<td colspan="7" style="text-align:right;">Moderated Total</td>
				<td colspan="2"><input type="text" class="form-control" id="mt_'.$row.'" name="mt_'.$row.'" value="0" readonly></td>
			</tr>';
}
$output.='</table>';
$output.='<input type="text" name="total" id="total" value="'.$row.'" hidden>';

echo $output1.$output;

 //Get regulation details index
 function findIndex($data,$array){
		$arrayIndex=array_search(strtolower($data),array_map('strtolower', $array));
		return $arrayIndex;
}

?>

<script>
	var pfFlag=0;
	$(".updateMark").change(function(){
		var sum=0;
		var id=this.id;
		var splitId=id.split('_');
		var row=splitId[1];
		var col=splitId[2];
		document.getElementById('remark_'+row+'_'+col).innerText='';
		document.getElementById('modGradeLetter_'+row+'_'+col).value='';
		document.getElementById('modGradeid_'+row+'_'+col).value='';
		var scriptVal='script_'+row;
		var noofscript=document.getElementById(scriptVal).value;
		for(var i=0;i<noofscript;i++){
			sum+=Number(document.getElementById('tModmark_'+row+'_'+i).value)+Number(document.getElementById('lModmark_'+row+'_'+i).value);
		}
		if(document.getElementById('max_mark').value>=sum){
			var ctype=document.getElementById('type_'+row+'_'+col).value;
			document.getElementById('mt_'+row).value=Number(sum);
			var flag=0;

			if(ctype == 'theory'){	
				moderatedMark(ctype,row,col,'t',flag,pfFlag);
			}
			else if(ctype == 'practical'){
				flag=1;
				moderatedMark(ctype,row,col,'l',flag,pfFlag);
			}
			else{
				moderatedMark(ctype,row,col,'t',flag,pfFlag);
				flag=1;
				moderatedMark(ctype,row,col,'l',flag,pfFlag);
			}
		}
		else{
			alert('Marks should not exceed the Maximum Mark');
			document.getElementById(id).value=0;
			sum=0;
			for(var i=0;i<noofscript;i++){
				sum+=Number(document.getElementById('tModmark_'+row+'_'+i).value)+Number(document.getElementById('lModmark_'+row+'_'+i).value);
			}
			document.getElementById('mt_'+row).value=Number(sum);
		}
	})

function moderatedMark(ctype,row,col,cvar,flag,pfFlag){
			var temp=ctype;
			if(flag==0) ctype='theory';
			else ctype='practical';
			var external=Number(document.getElementById('ext_'+ctype).value);
			var Ext=Number(document.getElementById(cvar+'Ext_'+row+'_'+col).value);
			var Modmark=Number(document.getElementById(cvar+'Modmark_'+row+'_'+col).value);
			var modMark=((Ext+Modmark)/100)*external;
			document.getElementById(cvar+'modExt80_'+row+'_'+col).value=modMark;
			var minExt=document.getElementById('minExt_'+ctype).value;
			var t=0,l=0;
			var total=0;
			var pass=0;
			var gradeCal=0;
			total=Number(document.getElementById(cvar+'Int_'+row+'_'+col).value)+modMark;
			if( (Number.isInteger(Number(temp))==false || (Number.isInteger(Number(temp))==true && (globalThis.pfFlag==1 || flag==0) ) ) && (modMark>=minExt) ){
				if(Number.isInteger(Number(temp))){
						var theoryInt=Number(document.getElementById('tInt_'+row+'_'+col).value);
						var theoryExt=Number(document.getElementById('tExt_'+row+'_'+col).value)+Number(document.getElementById('tModmark_'+row+'_'+col).value);
						var emModT=(theoryExt/100)*Number(document.getElementById('ext_theory').value)
						var LabInt=Number(document.getElementById('lInt_'+row+'_'+col).value);
						var LabExt=Number(document.getElementById('lExt_'+row+'_'+col).value)+Number(document.getElementById('lModmark_'+row+'_'+col).value);
						var emModL=(LabExt/100)*Number(document.getElementById('ext_practical').value)
						pass=Number(document.getElementById('pass_theory').value);
						total=embeddedCalc(temp,theoryInt,theoryExt,LabInt,LabExt,row,col);
						if((theoryInt+emModT)>=pass){
							pass=Number(document.getElementById('pass_practical').value);
							t=1;
							globalThis.pfFlag=1;
							if((LabInt+emModL)>=pass){
								pass=Number(document.getElementById('ePass_'+temp).value);
								l=1;
								gradeCal=total;
								// gradeCalc(total,row,col);
							}
							else{
								document.getElementById('pf_'+row+'_'+col).value='Fail';
								document.getElementById('remark_'+row+'_'+col).innerText='Fail-Lab';
								l=0;
								gradeCal=pass-1;
								// gradeCalc(total,row,col);
							}
						}
						else{
								t=0;
								document.getElementById('pf_'+row+'_'+col).value='Fail';
								document.getElementById('remark_'+row+'_'+col).innerText='Fail-Theory';
								gradeCal=pass-1;
								// gradeCalc(total,row,col);
							}
						
					}
					else{
						// total=Number(document.getElementById(cvar+'Int_'+row+'_'+col).value)+modMark;
						pass=Number(document.getElementById('pass_'+ctype).value);
						gradeCal=total;
					}
				if((total>=pass && !Number.isInteger(Number(temp))) || (Number.isInteger(Number(temp))&&t==1&&l==1&&total>=pass)){
						document.getElementById('pf_'+row+'_'+col).value='Pass';
						gradeCal=total;
						// gradeCalc(total,row,col);
					}
				else if(total<pass){
					document.getElementById('pf_'+row+'_'+col).value='Fail';
					document.getElementById('remark_'+row+'_'+col).innerText='Fail-Total Mark not met pass Mark';
					gradeCal=pass-1;
					// gradeCalc(total,row,col);
				}
				
				document.getElementById('modTot_'+row+'_'+col).value=total;
			}
			else{
				if(flag==0)	{ t=0;  globalThis.pfFlag=0; }
				else l=0;
				document.getElementById('pf_'+row+'_'+col).value='Fail';
				document.getElementById('remark_'+row+'_'+col).innerText='Fail-Not met Minimum External Mark';
				// document.getElementById(cvar+'Modmark_'+row+'_'+col).value=0;
				// var scriptVal='script_'+row;
				// var sum=0;
				// var noofscript=document.getElementById(scriptVal).value;
				// for(var i=0;i<noofscript;i++){
				// 	sum+=Number(document.getElementById('tModmark_'+row+'_'+i).value)+Number(document.getElementById('lModmark_'+row+'_'+i).value);

				// }
				// document.getElementById('mt_'+row).value=Number(sum);
				document.getElementById('modTot_'+row+'_'+col).value=total;
				gradeCal=pass-1;
				// gradeCalc(total,row,col);
			}

			gradeCalc(gradeCal,row,col);
}
function embeddedCalc(ctype,theoryInt,theoryExt,LabInt,LabExt,row,col){
	var interalLabSplit=Number(document.getElementById('intLab_'+ctype).value);
	var exteralLabSplit=Number(document.getElementById('extLab_'+ctype).value);
	var interalTheorySplit=Number(document.getElementById('intTheory_'+ctype).value);
	var exteralTheorySplit=Number(document.getElementById('extTheory_'+ctype).value);
	var extTMark=Number(document.getElementById('ext_theory').value);
	var extLMark=Number(document.getElementById('ext_practical').value);
	// var pass=Number(document.getElementById('ePass_'+ctype).value);
	var tMExt=(theoryExt*exteralTheorySplit)/100;
	var theoryTotal=(((theoryInt*interalTheorySplit)/(100-extTMark))+tMExt);
	var lMExt=(LabExt*exteralLabSplit)/100;
	var labTotal=(((LabInt*interalLabSplit)/(100-extLMark))+lMExt);
	var extTot=tMExt+lMExt;
	document.getElementById('modExtTot_'+row+'_'+col).value=extTot;
	var embTotal=theoryTotal+labTotal;
	return embTotal;

}
function gradeCalc(total,row,col){
	//To get grade of moderated mark
	var gradeId=-1;
	var gradeLetter='';
	var totGrade=document.getElementById('totGrade').value;
	for(gid=0;gid<totGrade;gid++){
		var startRange=Number(document.getElementById('startRange_'+gid).value);
		var endRange=Number(document.getElementById('endRange_'+gid).value);
		if(total>=startRange && total<=(endRange+0.9)){
			gradeId=document.getElementById('gradeId_'+gid).value;
			gradeLetter=document.getElementById('gradeLetter_'+gid).value;
			document.getElementById('modGradeid_'+row+'_'+col).value=gradeId;
			document.getElementById('modGradeLetter_'+row+'_'+col).value=gradeLetter;
		}
	}
}
</script>
