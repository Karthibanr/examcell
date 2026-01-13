<?php 
	include "../assets/db/config.php";// Use connection variable as $conn
if(isset($_POST['scode'])) 
{   
 $scode = $_POST['scode'];
 $sname = $_POST['sname'];
 $credit = $_POST['credit'];
 $ctype = $_POST['ctype'];
 $cmode = $_POST['cmode'];
 $rid = $_POST['rid'];
 $scategory = $_POST['scategory'];
 
  $sql="insert into `course`(category,course_id,course_name,regulation_id,credits,type_of_course,mode_of_course) values 
        ('".$scategory."','".$scode."','".$sname."','".$rid."','".$credit."','".$ctype."','".$cmode."')";
 
 if (mysqli_query($conn, $sql)) {
    echo '<script type="text/javascript">';
echo ' alert("New courss added successfully")';  //not showing an alert box.
echo '</script>';
	header("Refresh:0; url=index.php");
 } 
 else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}
?>