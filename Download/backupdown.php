<?php
include "../assets/db/config.php";// Use connection variable as $conn
$sql='select * from final_assessment';
$sqlres=mysqli_query($conn,$sql);
$filename = 'finalassessment_backup_nov_25_2023.csv';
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
?>