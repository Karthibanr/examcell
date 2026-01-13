<?php  
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	//$batch=$_POST['batch'];
	//$toc=$_POST['toc'];
	$output='';
	//$login = $batch.'_'.$ass.'_login.csv';
	$result = $ass.'_revaluation_Result.csv';
	// echo $result;
	//$flogin = fopen($login, 'w');
	$fresult = fopen($result, 'w');
	

	if ($fresult === false) {
	die('Error opening the file ' . $filename);
	}
	else{
     $excelsql="select sd.register_no reg,
					bc.semester_no sem,c.course_id cid,c.course_name cname,
					case 
						when (N_grade_id=A_grade_id) then 'NC'
						else g.grade_letter 
					end grade,fa.N_total total
				from student_details sd
				join revaluation fa
				on fa.register_no=sd.register_no
				join course c
				on c.course_id=fa.course_id
				join branch b
				on b.branch_id=sd.branch_id
				join branch_course bc
				on bc.branch_id=sd.branch_id
				join grade g
				on g.grade_id=fa.N_grade_id
				where bc.course_id=fa.course_id and bc.batch_code=sd.batch and fa.assessment_id=".$ass.";";
				
     $excelexe=mysqli_query($conn,$excelsql);
	 if(mysqli_num_rows( $excelexe)>0){
     
		
		$tempregno="";
		
     while($excelres=mysqli_fetch_array($excelexe))
     {
		 
		 $resultoutput=array();
		  array_push($resultoutput,$excelres["reg"],$excelres["sem"],
							$excelres["cid"],$excelres["cname"],
							$excelres["grade"],$excelres["total"]);
							//$excelres["res"]);
			fputcsv($fresult, $resultoutput);
     }
    //$loginoutput.='</table>';
	 //$resultoutput.='</table>';
		}
	}
	fclose($fresult);
    header("Content-type:   application/vnd.ms-excel; charset=utf-8");
	header('Content-Disposition: attachment; filename="'.$result.'"');
    // header("Content-Disposition: attachment; filename='".$result."'");  
    readfile($result);
	// fclose($flogin);
	 
?>  
 
					
