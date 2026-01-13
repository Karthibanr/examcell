<?php
include "../assets/db/config.php";// Use connection variable as $conn
if(isset($_POST['uname'])) 
{   
 $uid = $_POST['uid'];
 $uname = $_POST['uname'];
 $pwd = $_POST['pwd'];
 $role = $_POST['role'];
 
  $sql="insert into `login`(user_id,user_name,password,role) values ('$uid','$uname','$pwd','$role')";
 //echo $sql;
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