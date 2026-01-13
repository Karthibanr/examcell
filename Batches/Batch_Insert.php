<?php 
	include "../assets/db/config.php";
if(isset($_POST['byear'])) 
{   
 $batch_year = $_POST['byear'];
 $batch_code = $_POST['bcode'];
 $regulation = $_POST['rid'];
 
  $sql="insert into `batches`(BatchYear,BatchCode,RegulationId) values ('$batch_year','$batch_code','$regulation')";
 
 if (mysqli_query($conn, $sql)) {
    echo '<script type="text/javascript">';
echo ' alert("New batches added successfully")';
echo '</script>';
	header("Refresh:0; url=index.php");
 } 
 else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}
$conn->close();
?>