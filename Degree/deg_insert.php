<?php
include "../assets/db/config.php";// Use connection variable as $conn
if(isset($_POST['pid'])) 
{   
 $progid = $_POST['pid'];
 $progname = $_POST['pname'];
 $nosem = $_POST['nsem'];
   $sql="insert into `programme` values ('$progid','$progname','$nosem')";
  if (mysqli_query($conn, $sql)) {
?>
	<script type="text/javascript">
alert("Record Inserted Sucessfully");
window.location.href = "index.php";
</script>
<?php
 } 
 else {

    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}?>