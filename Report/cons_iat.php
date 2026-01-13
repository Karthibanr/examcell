<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$dept=$_POST['branch'];
	require_once('../TCPDF-main/tcpdf.php');
		
	$obj_pdf = new TCPDF('l', 'mm', 'A4', true, 'UTF-8', false);
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetFont('dejavusans', '', 10);
	$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
	$obj_pdf->SetTitle("Consolildated Internal Marks");  
	$obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
	$obj_pdf->SetFont('times', '', 7);
$obj_pdf->SetMargins(10, 20, 22,true);	
	$outputT='';
	$outputL='';
	$obj_pdf->AddPage();
	if (isset($_POST['save']))
	{
		$register_no=array();
		$sublist='select distinct register_no r from student_details where
					branch_id="'.$dept.'" and batch='.$batch.';';
		$subexe=mysqli_query($conn,$sublist);
		while($subres=mysqli_fetch_array($subexe)){
			array_push($register_no,$subres['r']);
		}
		
		$subsql='SELECT distinct ia.course_id cid, c.course_name cname, 
					trim(upper(type_of_course)) toc
					FROM internal_assessment ia 
					join course c 
					on ia.course_id=c.course_id 
					WHERE c.course_id in 
						(select course_id from internal_assessment 
						where register_no in ('.implode(",",$register_no).') 
						and assessment_id='.$ass.') 
						order by ia.course_id';
			//echo $subsql;
		$subexe=mysqli_query($conn,$subsql);
		$subject=array();
		$toc=array();
		$sno=1;
		if(mysqli_num_rows($subexe)>0)
		{
			$output='<table border="0" ><tr><td align="center">
					<h1>Sri Shakthi Institute of Engineering and Technology</h1>
					<h2>An Autonomous Institution</h2>
					<h3>Proforma 3 - Consolidated Internal Marks</h3>
					</td></tr>
				</table>';
			$outputL.='<table border="1" cellpadding="3" >
						<tr>
							<td align="center" style="width:4%">S.No</td>
							<td align="center" style="width:100px">Register Number</td>';
			$outputT.='<table border="1" cellpadding="3" >
						<tr>
							<td rowspan="2" align="center" style="width:3%">S.No</td>
							<td rowspan="2" align="center" style="width:75px">Register Number</td>';
			
			while($subres=mysqli_fetch_array($subexe))
			{
				array_push($subject,$subres['cid']);
				array_push($toc,$subres['toc']);
				if($subres['toc']=="THEORY"){
					$outputT.='<td colspan="4" align="center" style="width:12%">'.$subres["cid"].'-'.$subres["cname"].'</td>';
						//$outputT.='<td colspan="3" align="center" style="width:9%">'.$subres["cid"].'</td>';
				}
				else if($subres['toc']=="PRACTICAL"){
					//$outputL.='<td align="center" style="width:9%">'.$subres["cid"].'</td>';
					$outputL.='<td align="center" style="width:12%" >'.$subres["cid"].'-'.$subres["cname"].'</td>';
				}
				else
				{
					$outputT.='<td colspan="4" align="center" style="width:12%">'.$subres["cid"].'-'.$subres["cname"].'</td>';
					$outputL.='<td colspan="3" align="center" style="width:12%" >'.$subres["cid"].'-'.$subres["cname"].'</td>';
				}
				
			}
			$outputL.='</tr>
								<tr>
								<td> </td>
								<td> </td>';
			$outputT.='</tr>
								<tr>';
					
			foreach ($toc as $t) {	
				if($t != 'PRACTICAL' ){
					
				$outputT.='<td align="center">IAT1</td>
						<td align="center">IAT2</td>
						<td align="center">IAT3</td>
						<td align="center">Assignment</td>';
				if($t != 'THEORY')	
				{					
				$outputL.='<td align="center">IAT1</td>
						<td align="center">IAT2</td>
						<td align="center">IAT3</td>';
				}
						
				}
				else
				{
					$outputL.='<td> </td>';	
				}
				
			}
			
			$outputL.='</tr>';
			$outputT.='</tr>';
			
			//$output.='<tr>';
			$regsql='select sd.register_no reg from student_details sd
						where batch="'.$batch.'" and branch_id='.$dept.' 
						and status like "%active%";';
			$regexe=mysqli_query($conn,$regsql);
			if(mysqli_num_rows($regexe)>0){
				while($regres=mysqli_fetch_array($regexe)){
					$outputL.='<tr>
								<td align="center">'.$sno.'</td>
								<td align="center" style="width:100px">
									'.$regres["reg"].'
								</td>';
					$outputT.='<tr>
								<td  align="center">'.$sno.'</td>
								<td align="center" style="width:75px">
									'.$regres["reg"].'
								</td>';
					$sno++;
					foreach ($subject as $sub){
						$marksql='Select phase1_mark p1,phase2_mark p2,
									phase3_mark p3,
									trim(upper(type_of_course)) toc,
									total_assignment ta,type t
									from internal_assessment ia
									join course c
									on c.course_id=ia.course_id
									where register_no ='.$regres["reg"].'
									and ia.course_id="'.$sub.'" and assessment_id='.$ass.';';
						$markexe=mysqli_query($conn,$marksql);
						if(mysqli_num_rows($markexe)>0){
							while($markres=mysqli_fetch_array($markexe)){
								if($markres["p1"] !="")
									$mp1=$markres["p1"];
								else
									$mp1='-';
								
								if($markres["p2"] !="")
									$mp2=$markres["p2"];
								else
									$mp2='-';
								
								if($markres["p3"] !="")
									$mp3=$markres["p3"];
								else
									$mp3='-';
								if($markres["toc"] =="PRACTICAL" )
									$outputL.='<td align="center">'.$mp3.'</td>';
								else if($markres["t"] =="PRACTICAL")
								{
									$outputL.='<td align="center">'.$mp1.'</td>
											<td align="center">'.$mp2.'</td>
											<td align="center">'.$mp3.'</td>';
								}
								else{								
								$outputT.='<td align="center">'.$mp1.'</td>
											<td align="center">'.$mp2.'</td>
											<td align="center">'.$mp3.'</td>
											<td align="center">'.$markres["ta"].'</td>';
								}
							}
						}
						else{
							$outputT.='<td align="center"></td>
											<td align="center"></td>
											<td align="center"></td>
											<td align="center"></td>';
						}
					}
						/*$output.='<td align="center"></td>
									<td align="center"></td>
									<td align="center"></td>';					*/
					$outputT.='</tr>';
					$outputL.='</tr>';
				}
				
				$outputT.='</table>';
			$outputL.='</table>';
			$obj_pdf->writeHTML($output.$outputT);
			$obj_pdf->AddPage();
			$obj_pdf->writeHTML($output.$outputL);
			ob_end_clean();
			$obj_pdf->Output('Consolidated_Internal_'.$ass.'.pdf', 'I'); 
			}
			else{
				//echo 'No student Found';
			}
			//$output.='</tr>';
			
		}
		else
		{
			echo '<script>
					alert("Internal Marks are not entered");
					window.location.href="pre_assessment_index.php";
			</script>';
		}
	}
?>