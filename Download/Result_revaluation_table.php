<?php
include "../assets/db/config.php";// Use connection variable as $conn
$filename = 'revaluationTable_2021-2025_24.csv';
$f = fopen($filename, 'w');

if ($f === false) {
die('Error opening the file ' . $filename);
}

//$data=array($data1['register_no'],$data1['dob'],$data1['Name']);
$sqlresult="Select * from revaluation where assessment_id=24 and register_no like '714021%';";
			$sqlexe=mysqli_query($conn,$sqlresult);
			while($data=mysqli_fetch_row($sqlexe)){
				fputcsv($f, $data);
			}
fclose($f);
?>