<?php
include "../assets/db/config.php";// Use connection variable as $conn
$batch=$_POST['batch'];
$ass=$_POST['ass'];
$reg=$_POST['rid'];
$filename = 'Result_'.$batch.'_'.$ass.'.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}

$sqlresult="SELECT fa.register_no, sd.nregister_no,
			bc.semester_no,fa.course_id,
			c.course_name,g.grade_letter,fa.result,fa.assessment_id 
			FROM final_assessment fa 
			join student_details sd 
			on sd.register_no=fa.register_no 
			join grade g 
			on g.grade_id=fa.grade_id 
			join course c 
			on c.course_id=fa.course_id 
			join branch_course bc 
			on sd.batch=bc.batch_code 
			where sd.batch='".$batch."' and sd.regulation_id='".$reg."' 
			and fa.assessment_id='".$ass."' and bc.batch_code='".$batch."' 
			and sd.branch_id=bc.branch_id and fa.course_id=bc.course_id 
			order by fa.register_no,bc.semester_no;";
			$sqlexe=mysqli_query($conn,$sqlresult);
			while($data=mysqli_fetch_row($sqlexe))
			{
				array_shift($data);
				fputcsv($f, $data);
			}


fclose($f);
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="'.$filename.'"');
readfile($filename);
?>
