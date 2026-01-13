<?php
include "../assets/db/config.php";// Use connection variable as $conn
$sql="select rev.register_no,rev.course_id from revaluation rev
	join student_details sd
	on sd.register_no=rev.register_no
	where batch in(1,3) and regulation_id in (1,2) and assessment_id=28;";
$sqlres=mysqli_query($conn,$sql);
$filename = 'Result_revaluation_Before_RG_2021_25.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}
if($sqlres->num_rows!=0){
while ($data1=mysqli_fetch_array($sqlres)){
//$data=array($data1['register_no'],$data1['dob'],$data1['Name']);
$sqlresult="Select distinct fa.register_no,semester_no,c.course_id,c.course_name,fa.total,g.grade_letter,fa.result,fa.assessment_id
			from final_assessment fa 
			join student_details sd on sd.register_no=fa.register_no
			join course c on c.course_id=fa.course_id 
			join branch_course bc on bc.course_id=c.course_id 
			join grade g on g.grade_id=fa.grade_id 
			where fa.register_no = '".$data1['register_no']."' and fa.course_id='".$data1['course_id']."' and
			bc.branch_id=sd.branch_id and assessment_id=28 order by semester_no;";
			$sqlexe=mysqli_query($conn,$sqlresult);
			while($data=mysqli_fetch_row($sqlexe)){
				fputcsv($f, $data);
			}
}
}
fclose($f);
?>
