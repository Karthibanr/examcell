<?php  
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	//$toc=$_POST['toc'];
	$output='';
	$login = $batch.'_'.$ass.'_login.csv';
	$result = $batch.'_'.$ass.'_result.csv';
	$flogin = fopen($login, 'w');
	$fresult = fopen($result, 'w');
	

	if ($flogin === false or $fresult === false) {
	die('Error opening the file ' . $filename);
	}
	else{
     $excelsql="select distinct sd.nregister_no reg, 
					concat(sd.first_name,concat(' ',sd.last_name)) sname,
					sd.dob,r.regulation_name rn,ba.current_sem csem,
					concat(p.programme_name,concat(' ',branch_name)) bn,
					bc.semester_no sem,c.course_id cid,c.course_name cname,
					g.grade_letter,fa.result res
				from student_details sd
				join final_assessment fa
				on fa.register_no=sd.register_no
				join course c
				on c.course_id=fa.course_id
				join branch b
				on b.branch_id=sd.branch_id
				join programme p
				on p.programme_id=b.programme_id
				join batches ba
				on ba.batchcode=sd.batch
				join assessment assess
				on assess.assessment_id=fa.assessment_id
				join branch_course bc
				on bc.branch_id=sd.branch_id
				join regulation r
				on r.regulation_id=sd.regulation_id
				join grade g
				on g.grade_id=fa.grade_id
				where sd.batch=".$batch." and fa.assessment_id=".$ass.";";
//echo $excelsql;				
   $excelexe=mysqli_query($conn,$excelsql);
	 if(mysqli_num_rows( $excelexe)>0){
     
		
		$tempregno="";
		/*$loginoutput='<table border="1">
               <tr>
                    <th>Register Number</th>
					<th>Student Name</th>
                    <th>Date of Birth</th>
					<th>Regulation</th>
					<th>Current Semester</th>
					<th>Degree-Branch</th>
               </tr>';
		$resultoutput='<table border="1">
               <tr>
                    <th>Register Number</th>
					<th>Semester</th>
                    <th>Course ID</th>
					<th>Course Name</th>
					<th>Grade</th>
					<th>Result</th>
               </tr>';*/

     while($excelres=mysqli_fetch_array($excelexe))
     {
		 $loginoutput=array();
		 $resultoutput=array();
		 if($tempregno!=$excelres["reg"]){
			 $tempregno=$excelres["reg"];
			 array_push($loginoutput,$excelres["reg"],$excelres["sname"],
							$excelres["dob"],$excelres["rn"],
							$excelres["csem"],$excelres["bn"]);
			fputcsv($flogin, $loginoutput);
		 }
		 
		 
          array_push($resultoutput,$excelres["reg"],$excelres["sem"],
							$excelres["cid"],$excelres["cname"],
							$excelres["grade_letter"],$excelres["res"]);
			fputcsv($fresult, $resultoutput);
     }
    //$loginoutput.='</table>';
	 //$resultoutput.='</table>';
		}
	}
    // header("Content-type:   application/vnd.ms-excel; charset=utf-8");
    // header("Content-Disposition: attachment; filename=Result_".$aname."_".$bname.".xls");  
    // echo $output;
	fclose($flogin);
	fclose($fresult);
	header('Content-Type: application/pdf');
	header('Content-Disposition: attachment; filename="'.$login.'"');
	readfile($login);
	/*header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.$result.'"');
	readfile($result);*/

?>  
 
					
