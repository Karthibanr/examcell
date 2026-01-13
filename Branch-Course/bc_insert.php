<?php 
	include "../assets/db/config.php";// Use connection variable as $conn

if(isset($_POST['batch'])) 
{   
 $branch = $_POST['branch'];
 $batch = $_POST['batch'];
 $sc = $_POST['sc'];
 $sem = $_POST['sem'];

  $sql="insert into `branch_course`(course_id,branch_id,batch_code,semester_no) values ('$sc','$branch','$batch','$sem');";
 
 if (mysqli_query($conn, $sql)) {
    echo '<script type="text/javascript">';
echo ' alert("Course and Branch mapped sucessfully")';  //not showing an alert box.
echo '</script>';
	header("Refresh:0; url=index.php");
 } 
 else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}
?>
