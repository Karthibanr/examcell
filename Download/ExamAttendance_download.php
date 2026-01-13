<?php
include "../assets/db/config.php";// Use connection variable as $conn
$filename = 'ExamAttendanceDownload_Nov22.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}
/*$sqlresult="select bc.batch_code,b.BatchYear,bc.semester_no,ea.course_id, 
	c.course_name,attendance,count(register_no) 
	from external_att ea 
	join course c on c.course_id=ea.course_id 
	join branch_course bc on c.course_id=bc.course_id 
	join batches b on b.BatchCode=bc.batch_code 
	where assessment_id=24 
	group by ea.course_id,attendance,bc.batch_code 
	order BY bc.semester_no,ea.course_id; ";*/
$sqlresult="select distinct (ea.course_id),c.course_name,attendance,count(ea.register_no) reg 
	from external_att ea 
	join course c 
	on ea.course_id=c.course_id 
	where assessment_id=24 
	group by ea.course_id,attendance 
	ORDER BY `ea`.`course_id`";

$sqlexe=mysqli_query($conn,$sqlresult);
while($data=mysqli_fetch_row($sqlexe)){
fputcsv($f, $data);
}
fclose($f);
?>