<?php
include "../assets/db/config.php";// Use connection variable as $conn
$filename = 'InternalMarkDownload_Ass24.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}
$sqlresult="select sd.register_no,concat(first_name,concat(' ',last_name)),ia.course_id CourseID, ia.type,
	 ia.Phase1_Mark iat1,ia.Phase2_Mark iat2,ia.Phase3_Mark iat3,ia.Overall_internal20 FinalInternal 
	from student_details sd JOIN internal_assessment ia 
	on ia.register_no=sd.register_no where branch_id=104 and ia.assessment_id = 24 ;";

$sqlexe=mysqli_query($conn,$sqlresult);
while($data=mysqli_fetch_row($sqlexe)){
fputcsv($f, $data);
}
fclose($f);
?>