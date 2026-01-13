<?php  
include "../assets/db/config.php";

#$regu=$_POST['rid'];
$ass=$_POST['ass'];
$batch=$_POST['batch'];
$dept=$_POST['branch'];
$issue_date=$_POST['issue_date'];
$publish_date=$_POST['publish_date'];
$publish_date=strtotime($publish_date);
require_once('../TCPDF-main/tcpdf.php');  
    
     $obj_pdf = new TCPDF('p', 'mm', 'A4', true, 'UTF-8', false);

     $obj_pdf->SetCreator(PDF_CREATOR);  
     $obj_pdf->SetTitle("Marksheet");  
     $obj_pdf->SetFont('helvetica', 'B', 9);
	 $obj_pdf->SetPrintHeader(false);	 
	 $obj_pdf->SetPrintFooter(false);
	 $obj_pdf->SetAutoPageBreak(TRUE, 0);	 

$output='';
$output='<br><br><br><br><br><br><br>';
$index=0;
$assnsql="select left(assessment_name,8) ass from assessment where assessment_id='$ass'";
$assnexe=mysqli_query($conn,$assnsql);
$assnres=mysqli_fetch_row($assnexe);
// Basic active and passed out student details for a particular department and batch 
$marksql="SELECT distinct register_no reg,nregister_no newreg,upper(concat(first_name,concat(' ',last_name))) fn,
			DATE_FORMAT(dob,'%d - %b - %Y') dob,upper(gender) gender,right(r.regulation_name,4) rn,
			sd.regulation_id rid, umis_no umis,
			concat(p.programme_name,concat(' - ',b.branch_name)) pb,photo,
			p.programme_name pn
			FROM `student_details` sd
			join regulation r
			on r.regulation_id=sd.regulation_id
			join branch b
			on b.branch_id=sd.branch_id
			join programme p
			on b.programme_id=p.programme_id 
			where batch='$batch' and sd.branch_id='$dept' and 
			(status='active' or status like '%passed%' or status like 'debar%' or status like 'trans%')";
//echo $marksql;
$markexe=mysqli_query($conn,$marksql);
if($markexe->num_rows!=0){
	while($markres=mysqli_fetch_array($markexe)){
				// Check there is data in consolidated or not
		$chksql="select * from consolidated 
				where assessment_id=$ass and register_no='".$markres['reg']."'";
		$chkexe=mysqli_query($conn,$chksql);
		if($chkexe->num_rows!=0){
	$index++;
	$output.='<table border="0" cellpadding="3" cellspacing="0" style="color:black;" >
			<tr>
				<td colspan="7" style="height:10px"></td>
			</tr>
			<tr>
				<td colspan="2" style="width:26%"></td>
				<td align="left" ><h2>'.$markres["pn"].'</h2></td>
				<td colspan="4" style="width:46%"></td>
			</tr>';
	//Folio Number - Generation
	$checkfoliosql="select register_no,sem_folio_no sfn from sem_folio
					where register_no = '".$markres['reg']."' 
					and assessment_id='$ass'";
	$checkfolioexe=mysqli_query($conn,$checkfoliosql);
	if(mysqli_num_rows($checkfolioexe)!=0)
	{
		while($checkfoliores=mysqli_fetch_array($checkfolioexe))
		{
			$folio_num=$checkfoliores["sfn"];			
		$output.='<tr>
					<td colspan="7"></td>
					<td align="right" style="font-size:11px;">'.$folio_num.'</td>
				  </tr>';
		}
	}
	else
	{
		$countZero=0;
		if($dept < 1000)
		{
			$foliosql="select cast(right(sem_folio_start,4) as unsigned) sfno,
					left(sem_folio_start,3) serias,
					right(left(sem_folio_start,4),1) salpha 
					from folio_number 
					where branch_id=$dept";
			$countZero=4;
		}
		else
		{
			$foliosql="select cast(right(sem_folio_start,3) as unsigned) sfno,
					left(sem_folio_start,4) serias,
					right(left(sem_folio_start,5),1) salpha 
					from folio_number 
					where branch_id=$dept";
			$countZero=3;		
		}
					//$output.=$foliosql;
		$folioexe=mysqli_query($conn,$foliosql);
		while($foliores=mysqli_fetch_array($folioexe))
		{
			$fstart=$foliores['serias'];
			$salpha=$foliores['salpha'];
			$temp=$foliores['sfno']+1;
			if($temp>9999){
				$temp=1;
				$salpha++;
			}
			$num=(string)$temp;
			$slen=strlen($num);
			if($slen!=4)
			for($i=0;$i<$countZero-$slen;$i++)
			{
				$num="0".$num;
				//$output.=$num;
			}
			$folio_num=$fstart.$salpha.$num;

			$output.='<tr>
						<td colspan="7" ></td>
						<td align="left" style="font-size:11px;">'.$folio_num.'</td>
					</tr>';
			$insfoliosql="insert into sem_folio(register_no,assessment_id,sem_folio_no) values('".$markres['reg']."',$ass,'$folio_num');";
			//$output.=$insfoliosql;				
			$insfolioexe=mysqli_query($conn,$insfoliosql);
			//need to include code for Check insert
			$updfoliosql="update folio_number set sem_folio_start = '$folio_num' where branch_id='$dept'";
			$updfolioexe=mysqli_query($conn,$updfoliosql);
			//need to include code for Check update
		}
	}
	if($markres['rn']==2021){
		$output.='
			<tr>
				<td style="width:12%;"></td>
				<td style="width:45%;" colspan=3>'.$markres["fn"].'</td>
				<td style="width:14%;"></td>
				<td style="width:14%;" colspan=2>'.$markres["newreg"].'</td>
				<td rowspan="4" style="width:17%" align="center"><img src= "../Photos/'.$markres["photo"].'" width="60" height="60"/></td>
			</tr>
			<tr>
				<td style="width:12%;"></td>
				<td style="width:45%;" colspan=3>'.$markres["dob"].'</td>
				<td style="width:14%;"></td>
				<td style="width:14%;" colspan=2>'.$markres["gender"].'</td>
			</tr>
			<tr>
				<td style="width:12%;"></td>
				<td style="width:45%;" colspan=3>'.$assnres[0].'</td>
				<td style="width:14%;"></td>
				<td style="width:14%;" colspan=2>'.date("d-M-y",$publish_date).'</td>
			</tr>
			<tr>
				<td style="width:12%;"></td>';
				if(strlen($markres["pb"])>45)
				$output.='<td style="width:45%; font-size:8.5px" colspan=3>'.$markres["pb"].'</td>';
				else
				$output.='<td style="width:45%;" colspan=3>'.$markres["pb"].'</td>';
				$output.='<td style="width:14%;"></td>
				<td style="width:14%;" colspan=2>'.$markres["rn"].'</td>
			</tr>
			
		</table>';
	}
	else{
	$output.='
			<tr>
				<td style="width:12%;"></td>
				<td style="width:73%;" colspan=6>'.$markres["fn"].'</td>
				<td rowspan="4" style="width:17%" align="center"><img src= "../Photos/'.$markres["photo"].'" width="60" height="60"/></td>
			</tr>
			<tr>
				<td style="width:12%;"></td>
				<td style="width:23%;" colspan=2>'.$markres["newreg"].'</td>
				<td style="width:15%;"></td>
				<td style="width:15%;" align="center">'.$markres["rn"].'</td>
				<td style="width:10%;"></td>
				<td style="width:10%;">'.date("d-M-y",$publish_date).'</td>
			</tr>
			<tr>
				<td style="width:12%;"></td>
				<td style="width:17%;">'.$markres["dob"].'</td>
				<td style="width:12%;"></td>
				<td style="width:15%;">'.$markres["gender"].'</td>
				<td style="width:15%;"></td>
				<td style="width:14%;" colspan=2>'.$assnres[0].'</td>
			</tr>
			<tr>
				<td style="width:12%;"></td>
				<td style="width:68%;"colspan=7>'.$markres["pb"].'</td>
			</tr>
		</table>';
	}
		$output.='<table border="0" cellpadding="3" cellspacing="0" style="color:black;"   >
			<tr>
				<th style="width:4%;height:27px"></th>
				<th style="width:14%"></th>
				<th colspan=3 style="width:58%"></th>
				<th style="width:6%"></th>
				<th style="width:6%"></th>
				<th style="width:6%"></th>
				<th style="width:8%"></th>
			</tr>';
			
			$regarray=array();
			$batcharray=array();
			array_push($batcharray,$batch);
			array_push($regarray,$markres["reg"]);

			// Get the batch and old_regNum for debarred students 
			$debarBatchsql='SELECT batch,register_no nreg FROM student_details
								where Old_New_regno = "'.$markres["reg"].'" 
								and status like "%debarred%";';
			//$output.=$debarBatchsql;
			$debarBatchexe=mysqli_query($conn,$debarBatchsql);
			if(mysqli_num_rows($debarBatchexe)>0)
			{
				while($debarBatchres=mysqli_fetch_array($debarBatchexe))
				{
					array_push($regarray,$debarBatchres["nreg"]);
					array_push($batcharray,$debarBatchres["batch"]);
				
				}
				
			}
			//Sem-wise marks for regular and debarred students (included in selected batch)
			
			$asssql="select distinct upper(co.course_id) cid,upper(c.course_name) cn,bc.semester_no,
						c.credits,LPAD(bc.semester_no,2,0) sem,
						co.grade_id gid,g.grade_letter gl,
						g.grade_value gv,upper(result) result from consolidated co
						join course c
						on co.course_id=c.course_id
						join branch_course bc
						on bc.course_id=c.course_id
						join grade g
						on g.grade_id=co.grade_id
						WHERE co.assessment_id=$ass and bc.branch_id=$dept 
						and co.register_no in (".implode(',',$regarray).")
						and bc.batch_code in (".implode(',',$batcharray).")
						order by bc.semester_no;";
		//	echo $asssql;
			//$output.=$asssql;
			$countsub=0;
			$subprint=0;
			$assexe=mysqli_query($conn,$asssql);
			$subcount=mysqli_num_rows($assexe);
			while($assres=mysqli_fetch_array($assexe)){
				$countsub++;
				$subprint++;
			if($countsub%21!=0 or $countsub==0){
			$output.='<tr style="font-size:7px;">
				<td style="width:4%" align="center">'.$assres["sem"].'</td>
				<td style="width:14%" align="center">'.$assres["cid"].'</td>
				<td colspan=3 style="width:57%" >'.$assres["cn"].'</td>
				<td style="width:6%" align="center" >'.$assres["credits"].'</td>
				<td style="width:6%" align="center" >'.$assres["gl"].'</td>
				<td style="width:6%" align="center">'.$assres["gv"].'</td>
				<td style="width:8%" align="center">'.$assres["result"].'</td>
			</tr>';
			}
			else{
				$output.='<tr style="font-size:6px;"><td colspan = "7" align="center" >*** Continued.. ***</td></tr>';	
			for ($i=0;$i<(24-$countsub);$i++)
			{
				$output.='<tr style="font-size:7px;"><td></td></tr>';	
			}
			$output.='</table>';
			$output.='<table border="0" cellpadding="4" cellspacing="0" style="color:black;"   >
			<tr>
				<th style="width:22%"></th>
				<td style="width:10%"></td>
				<td style="width:10%"></td>
				<td style="width:10%"></td>
				<td style="width:10%"></td>
				<td style="width:9%"></td>
				<td style="width:9%"></td>
				<td style="width:9%"></td>
				<td style="width:9%"></td>
			</tr>';
			$output.='<tr><td colspan="9"></td></tr>
				<tr><td colspan="9"></td></tr>
				<tr><td colspan="9"></td></tr>
				<tr><td colspan="9"></td></tr>
				<tr><td colspan="9"></td></tr>
				<tr><td colspan="9"></td></tr>
				<tr>
				<td colspan="6"></td>
				<td rowspan="2" colspan="3" align="center" ><img src= "../TCPDF-main/examples/images/CoE_Sign.png" /></td>
			</tr>
			<tr>
				<td style="width:24%;font-size:8px;" align="center">'.date("d-m-Y", strtotime($issue_date)).'</td>
				<td colspan="3"></td>
				
			</tr>';
		$output.='</table>';
		$obj_pdf->AddPage();
		$obj_pdf->writeHTML($output);
		$output='<br><br><br><br><br><br><br>';
		$output.='<table border="0" cellpadding="3" cellspacing="0" style="color:black;"   >
			<tr>
				<td colspan="7" style="height:10px"></td>
			</tr>
			<tr>
				<td colspan="2"></td>
				<td align="left"><h2>'.$markres["pn"].'</h2></td>
				<td colspan="4"></td>
			</tr>';
			$output.='<tr>
						<td colspan="6" ></td>
						<td align="left" style="font-size:12px;">'.$folio_num.'</td>
					</tr>';
					if($markres['rn']==2021){
						$output.='
							<tr>
								<td style="width:12%;"></td>
								<td style="width:45%;" colspan=3>'.$markres["fn"].'</td>
								<td style="width:14%;"></td>
								<td style="width:14%;" colspan=2>'.$markres["newreg"].'</td>
								<td rowspan="4" style="width:17%" align="center"><img src= "../Photos/'.$markres["photo"].'" width="60" height="60"/></td>
							</tr>
							<tr>
								<td style="width:12%;"></td>
								<td style="width:45%;" colspan=3>'.$markres["dob"].'</td>
								<td style="width:14%;"></td>
								<td style="width:14%;" colspan=2>'.$markres["gender"].'</td>
							</tr>
							<tr>
								<td style="width:12%;"></td>
								<td style="width:45%;" colspan=3>'.$assnres[0].'</td>
								<td style="width:14%;"></td>
								<td style="width:14%;" colspan=2>'.date("d-M-y",$publish_date).'</td>
							</tr>
							<tr>
								<td style="width:12%;"></td>';
								if(strlen($markres["pb"])>45)
								$output.='<td style="width:45%; font-size:8.5px" colspan=3>'.$markres["pb"].'</td>';
								else
								$output.='<td style="width:45%;" colspan=3>'.$markres["pb"].'</td>';
								$output.='<td style="width:14%;"></td>
								<td style="width:14%;" colspan=2>'.$markres["rn"].'</td>
							</tr>
							
						</table>';
					}
					else{
					$output.='
							<tr>
								<td style="width:12%;"></td>
								<td style="width:73%;" colspan=6>'.$markres["fn"].'</td>
								<td rowspan="4" style="width:17%" align="center"><img src= "../Photos/'.$markres["photo"].'" width="60" height="60"/></td>
							</tr>
							<tr>
								<td style="width:12%;"></td>
								<td style="width:23%;" colspan=2>'.$markres["newreg"].'</td>
								<td style="width:15%;"></td>
								<td style="width:15%;" align="center">'.$markres["rn"].'</td>
								<td style="width:10%;"></td>
								<td style="width:10%;">'.date("d-M-y",$publish_date).'</td>
							</tr>
							<tr>
								<td style="width:12%;"></td>
								<td style="width:17%;">'.$markres["dob"].'</td>
								<td style="width:12%;"></td>
								<td style="width:15%;">'.$markres["gender"].'</td>
								<td style="width:15%;"></td>
								<td style="width:14%;" colspan=2>'.$assnres[0].'</td>
							</tr>
							<tr>
								<td style="width:12%;"></td>
								<td style="width:68%;"colspan=7>'.$markres["pb"].'</td>
							</tr>
						</table>';
					}
		$output.='<table border="0" cellpadding="3" cellspacing="0"  style="color:black;"  >
			<tr>
				<th style="width:4%;height:27px"></th>
				<th style="width:14%"></th>
				<th colspan=3 style="width:58%"></th>
				<th style="width:6%"></th>
				<th style="width:6%"></th>
				<th style="width:6%"></th>
				<th style="width:8%"></th>
			</tr>';
			$countsub=0;
			$output.='<tr style="font-size:7px;">
				<td style="width:4%" align="center">'.$assres["sem"].'</td>
				<td style="width:14%" align="center">'.$assres["cid"].'</td>
				<td colspan=3 style="width:57%" >'.$assres["cn"].'</td>
				<td style="width:6%" align="center" >'.$assres["credits"].'</td>
				<td style="width:6%" align="center" >'.$assres["gl"].'</td>
				<td style="width:6%" align="center">'.$assres["gv"].'</td>
				<td style="width:8%" align="center">'.$assres["result"].'</td>
			</tr>';
			$countsub++;
			
			
			
			}
			}
			
			
			if($subprint==$subcount){
				$output.='<tr style="font-size:8px;"><td colspan = "7" align="center">*** End of statement ***</td></tr>';
			if($markres['umis']!=NULL)
				$output.='<tr style="font-size:10px;"><td colspan = "7" align="center">UMIS NUMBER: '.$markres["umis"].'</td></tr>';
			for ($i=0;$i<(23-$countsub-1);$i++)
			{
				$output.='<tr style="font-size:7px;"><td></td></tr>';	
			}
			$output.='</table>';
			}
			
			$output.='<table border="0" cellpadding="4" cellspacing="0" style="color:black;"   >
			<tr>
				<th style="width:24%; height:21px;"></th>
				<td style="width:10%"></td>
				<td style="width:10%"></td>
				<td style="width:10%"></td>
				<td style="width:10%"></td>
				<td style="width:9%"></td>
				<td style="width:9%"></td>
				<td style="width:9%"></td>
				<td style="width:9%"></td>
			</tr>';
		// credits registered	
		$crsql="select SUM(c.credits) s,bc.semester_no sem 
				from consolidated co 
				join course c
				on co.course_id=c.course_id
				join branch_course bc
				on bc.course_id=c.course_id
				WHERE co.assessment_id=$ass and register_no in (".implode(',',$regarray).") 
				and bc.branch_id=$dept 
				and bc.batch_code in (".implode(',',$batcharray).")
				group by bc.semester_no order by bc.semester_no";
				
				//echo $crsql;
				$output.='<tr >
							<th style="width:22%"></th>';
						
				$crexe=mysqli_query($conn,$crsql);
				$i=1;
				$semarr=array(0,0,0,0,0,0,0,0);
				while($crres=mysqli_fetch_array($crexe)){
					while($i<=8){
						if($i==$crres['sem']){
							$semarr[$i-1]=1;
							$output.='<td align="center">'.$crres['s'].'</td>';
							$i++;
							break;
						}
						else{
							$output.='<td></td>';
						}
						$i++;
					}
				}
				
				for($i;$i<=8;$i++){
					$output.='<td></td>';
				}
				$output.='</tr>';
		// credits earned
		$cegsql="select sum(c.credits) ce, sum(g.grade_value) gpe,sum(c.credits*g.grade_value) sumcg
				,bc.semester_no sem 
				from consolidated co 
				join course c 
				on co.course_id=c.course_id 
				join branch_course bc 
				on bc.course_id=c.course_id 
				join grade g
				on g.grade_id=co.grade_id
				WHERE co.assessment_id=$ass and co.register_no in (".implode(',',$regarray).")
				and bc.branch_id=$dept 
				and g.grade_value!=0 and bc.batch_code in (".implode(',',$batcharray).")
				group by bc.semester_no 
				order by bc.semester_no";
		
		$output.='<tr >
				<th style="width:22%"></th>';
		$cegexe=mysqli_query($conn,$cegsql);
		
		$ceval=array(0,0,0,0,0,0,0,0);
		$gpeval=array(0,0,0,0,0,0,0,0);
		$gpaval=array(0,0,0,0,0,0,0,0);
		$cearr=array(0,0,0,0,0,0,0,0);
		
				while($cegres=mysqli_fetch_array($cegexe)){
					
					$cearr[$cegres['sem']-1]=1;
					
					$ceval[$cegres['sem']-1]=$cegres['ce'];
					$gpeval[$cegres['sem']-1]=$cegres['gpe'];
					$gpaval[$cegres['sem']-1]=$cegres['sumcg'];
				}
				for($k=0;$k<=7;$k++)
				{
					if($cearr[$k]==$semarr[$k] and $cearr[$k]==0 and $semarr[$k]==0)
					{
						$output.='<td></td>';
					}
					else if($cearr[$k]==$semarr[$k])
					{
						$output.='<td align="center">'.$ceval[$k].'</td>';
					}
					else{
						$output.='<td align="center">0</td>';
					}
						
				}
				for($i;$i<=8;$i++){
					$output.='<td></td>';
				}
				$output.='</tr>';
				
			$output.='<tr >
				<th style="width:22%"></th>';
			
				for($k=0;$k<=7;$k++)
				{
					if($cearr[$k]==$semarr[$k] and $cearr[$k]==0 and $semarr[$k]==0)
					{
						$output.='<td></td>';
					}
					else if($cearr[$k]==$semarr[$k])
					{
						$output.='<td align="center">'.$gpeval[$k].'</td>';
					}
					else{
						$output.='<td align="center">0</td>';
					}
						
				}
				for($i;$i<=8;$i++){
					$output.='<td></td>';
				}
				$output.='</tr>';
				
			$output.='<tr >
			<th style="width:22%"></th>';
			
				for($k=0;$k<=7;$k++)
				{
					
					if($cearr[$k]==$semarr[$k] and $cearr[$k]==0 and $semarr[$k]==0)
					{
						$output.='<td></td>';
					}
					else if($cearr[$k]==$semarr[$k])
					{
						if ($ceval[$k]==0){
							$gpa=0;
						}
						else{
							$gpa=$gpaval[$k]/$ceval[$k];
						}
						$output.='<td align="center">'.round($gpa,2).'</td>';
					}
					else{
						$output.='<td align="center">0</td>';
					}
						
				}
				for($i;$i<=8;$i++){
					$output.='<td></td>';
				}
			// To Calculate Sum of credits
			$ccesql="select sum(co.credits) ce,sum(g.grade_value) gpe,
						sum(co.credits*g.grade_value) sumcg,
						round(sum(co.credits*g.grade_value)/sum(co.credits),2) gpa 
						from assessment a 
						join consolidated c 
						on c.assessment_id=a.assessment_id 
						join course co 
						on co.course_id=c.course_id 
						join grade g 
						on g.grade_id=c.grade_id
						where g.grade_value !=0 and c.register_no in (".implode(',',$regarray).") 
						and a.assessment_order <= (
							SELECT assessment_order from assessment 
							WHERE assessment_id=$ass
							)  
						ORDER BY `co`.`course_name` ASC;";

//echo $ccesql;
			$cceexe=mysqli_query($conn,$ccesql);
			$output.='</tr><tr >
				<th style="width:22%"></th>';
			while($cceres=mysqli_fetch_array($cceexe)){
				$output.='<td style="width:10%" align="center">'.$cceres["ce"].'</td>';
				$output.='<td style="width:10%"></td>
				<td style="width:29%" colspan=3></td>';
				$output.='<td style="width:9%" align="center">'.$cceres["gpa"].'</td>';
			}
			$output.='<td style="width:18%" colspan=2></td>
			</tr>';
			/*
			$cgpasql="select sum(c.credits) ce, sum(g.grade_value) gpe,sum(c.credits*g.grade_value) sumcg 
					from consolidated co 
					join course c 
					on co.course_id=c.course_id 
					join branch_course bc 
					on bc.course_id=c.course_id 
					join grade g 
					on g.grade_id=co.grade_id 
					WHERE co.register_no='".$markres['reg']."' and bc.branch_id=$dept 
					and bc.batch_code=$batch
					and g.grade_value!=0";
			$cgpaexe=mysqli_query($conn,$cgpasql);
			$output.='<td style="width:10%"></td>
				<td style="width:29%" colspan=3></td>';
			while($cgpares=mysqli_fetch_array($cgpaexe)){
					$cgpa=$cgpares["sumcg"]/$cgpares["ce"];
					$output.='<td style="width:9%" align="center">'.round($cgpa,2).'</td>';
			}
				$output.='<td style="width:18%" colspan=2></td>
			</tr>*/
			$output.='<tr>
				<td colspan="6"></td>
				
			</tr>
			<tr>
				<td colspan="4"></td>
				<td rowspan="2" colspan="2" align="center"><img src= "../TCPDF-main/examples/images/CoE_Sign.png"/></td>
			</tr>
			<tr>
				<td style="width:24%;font-size:8px;" align="center" >'.date("d-m-Y", strtotime($issue_date)).'</td>
				<td colspan="3"></td>
				
			</tr>';
		$output.='</table>';
			$obj_pdf->AddPage();
			$obj_pdf->writeHTML($output); 
			$output='<br><br><br><br><br><br><br>';
		}
}
}
	if($index==0){
	echo '<script>
						alert("Data not yet moved to generate marksheet");
						window.location.href = "index.php";
			</script>';
}
else{
	echo $output;
	ob_end_clean();
	 $filename=$dept.'_'.$batch.'_'.$ass.'.pdf';
	 $obj_pdf->Output($filename, 'I');
	 	 echo '<script>
						alert("Marksheet Downloaded Successfully");
						window.location.href = "index.php";
			</script>';
}
?>
