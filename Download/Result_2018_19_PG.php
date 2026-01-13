<?php
include "../assets/db/config.php";// Use connection variable as $conn
$sql="select register_no from student_details 
	where batch in(8,9)and regulation_id in (7,8);";
$sqlres=mysqli_query($conn,$sql);
$filename = 'VIII_REsult_2019_PG.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}
if($sqlres->num_rows!=0){
while ($data1=mysqli_fetch_array($sqlres)){
//$data=array($data1['register_no'],$data1['dob'],$data1['Name']);
$sqlresult="Select distinct fa.register_no,semester_no,c.course_id,c.course_name,g.grade_letter,
			CASE
				WHEN fa.grade_id in (63,56) THEN 'FAIL'
				WHEN fa.grade_id in(64,57) THEN 'RA*'
				ELSE 'PASS'
			END result
			from final_assessment fa 
			join student_details sd on sd.register_no=fa.register_no
			join course c on c.course_id=fa.course_id 
			join branch_course bc on bc.course_id=c.course_id 
			join grade g on g.grade_id=fa.grade_id 
			where fa.register_no = '".$data1['register_no']."' and 
			bc.branch_id=sd.branch_id and assessment_id=11 order by semester_no;";
			$sqlexe=mysqli_query($conn,$sqlresult);
			while($data=mysqli_fetch_row($sqlexe)){
				fputcsv($f, $data);
			}
}
}
fclose($f);
?>