<?php
$type=$_GET['report'];
$sess=$_GET['sessd'];
$date=$_GET['start_dated'];
$ass=$_GET['assd'];
if($type==1){
echo '<script>
//console.log("Attendance_pdf.php?assd='.$ass.'&start_dated='.$date.'&sessd='.$sess.'");
window.location.href="Attendance_pdf.php?assd='.$ass.'&start_dated='.$date.'&sessd='.$sess.'";
</script>';

}
else{
	echo '<script>
//console.log("Attendance_pdf.php?assd='.$ass.'&start_dated='.$date.'&sessd='.$sess.'");
window.location.href="Attendance_Hall_pdf.php?assd='.$ass.'&start_dated='.$date.'&sessd='.$sess.'";
</script>';
}
?>

