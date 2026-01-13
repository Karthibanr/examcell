<?php
include "../../assets/db/config.php";// Use connection variable as $conn
$table=$_GET['tableName'];
$output='<table align="center">
        <tr>';
$sqlresult="select * from ".$table.";";
$sqlexe=mysqli_query($conn,$sqlresult);
while($fieldName=mysqli_fetch_field($sqlexe)){
    $output.='<td>'.$fieldName->name.'</td>';
}
$output.='</tr>';
while($data=mysqli_fetch_row($sqlexe)){
    $output.='<tr>';
    for($j=0;$j<mysqli_num_fields($sqlexe);$j++){
        $output.='<td>'.$data[$j].'</td>';
    }
    $output.='</tr>';
}
$output.='</table>';
header("Content-type:   application/x-msexcel; charset=utf-8");
header("Content-Disposition: attachment; filename=".$table."_Backup.xls");
echo $output;
?>