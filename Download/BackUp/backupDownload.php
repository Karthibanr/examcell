<?php
include "../../assets/db/config.php";// Use connection variable as $conn
$tables=array();
$getTableNameSQL="SELECT TABLE_NAME tn
                    FROM INFORMATION_SCHEMA.TABLES
                    WHERE TABLE_TYPE = 'BASE TABLE' AND TABLE_SCHEMA='siet_coe';";
$getTableNameEXE=mysqli_query($conn,$getTableNameSQL);
while($getTableNameRES=mysqli_fetch_array($getTableNameEXE)){
    array_push($tables,$getTableNameRES['tn']);
}
foreach ($tables as $table) {
    $filename = $table.".csv";
    $f = fopen($filename, 'w');
    if ($f === false) {
        die('Error opening the file ' . $filename);
    }
    $sqlresult="select * from ".$table.";";
    $sqlexe=mysqli_query($conn,$sqlresult);
    while($data=mysqli_fetch_row($sqlexe)){
        fputcsv($f, $data);
    }
    fclose($f);
}
?>