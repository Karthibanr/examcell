<?php
include "../assets/db/config.php";// Use connection variable as $conn
$sql="select register_no from student_details 
	where batch in (17)and regulation_id=4;";
$sqlres=mysqli_query($conn,$sql);
$filename = 'Result_31.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}
if($sqlres->num_rows!=0){
while ($data1=mysqli_fetch_array($sqlres)){
//$data=array($data1['register_no'],$data1['dob'],$data1['Name']);
$sqlresult="Select distinct fa.register_no,semester_no,c.course_id,c.course_name,g.grade_letter,fa.result,1 as status,fa.assessment_id 
			from final_assessment fa 
			join student_details sd on sd.register_no=fa.register_no 
			join course c on c.course_id=fa.course_id 
			join branch_course bc on bc.course_id=c.course_id 
			join grade g on g.grade_id=fa.grade_id 
			join batches b on b.BatchCode=sd.batch 
			where fa.register_no = '".$data1['register_no']."' and
			bc.branch_id=sd.branch_id and bc.batch_code=sd.batch and 
			assessment_id=32 order by semester_no;";
			$sqlexe=mysqli_query($conn,$sqlresult);
			while($data=mysqli_fetch_row($sqlexe)){
				fputcsv($f, $data);
			}
}
}
fclose($f);
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="'.$filename.'"');
readfile($filename);
?>
