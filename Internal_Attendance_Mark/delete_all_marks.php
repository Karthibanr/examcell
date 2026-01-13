<?php
session_start();
include "../assets/db/config.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$ass  = $_POST['ass'];
$branch  = $_POST['branch'];
$sub  = $_POST['sub'];
$batch = $_POST['batch'];

$sql = "
DELETE ia
FROM internal_assessment AS ia
JOIN student_details AS sd
    ON sd.register_no = ia.register_no
WHERE ia.assessment_id = '$ass'
  AND sd.batch = '$batch'
  AND ia.course_id = '$sub'
  AND sd.branch_id = '$branch';";

if (!mysqli_query($conn, $sql)) {
    die("Delete failed: " . mysqli_error($conn));
}

$deleted = mysqli_affected_rows($conn);

echo "<script>
alert(" . json_encode("Deleted $deleted records successfully.") . ");
window.location.href = 'index.php';
</script>";
exit;
