<?php
include "../assets/db/config.php";// Use connection variable as $conn
$sql='select distinct nregister_no, DATE_FORMAT(dob,"%Y-%m-%d"),
	concat(first_name,concat(" ",last_name)) as name,
	concat(p.programme_name,concat(" ",b.branch_name)) as branch,
	right(r.regulation_name,4) reg,1 as sem from student_details sd 
	join branch b on b.branch_id=sd.branch_id 
	join regulation r on r.regulation_id=sd.regulation_id 
	join programme p on b.programme_id=p.programme_id
	where status="Active" and register_no like "714024%";';
$sqlres=mysqli_query($conn,$sql);
$filename = 'Student_login_2023.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}
if($sqlres->num_rows!=0){
while ($data=mysqli_fetch_row($sqlres)){
//$data=array($data1['register_no'],$data1['dob'],$data1['Name']);
fputcsv($f, $data);
}
}
fclose($f);
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="'.$filename.'"');
readfile($filename);
?>
