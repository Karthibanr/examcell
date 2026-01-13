<?php
include "../assets/db/config.php";// Use connection variable as $conn
$filename = 'Final_assessment_backup_Nov-26.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}
$sqlresult="select * from final_assessment";
$sqlexe=mysqli_query($conn,$sqlresult);
while($data=mysqli_fetch_row($sqlexe)){
fputcsv($f, $data);
}
fclose($f);
?>