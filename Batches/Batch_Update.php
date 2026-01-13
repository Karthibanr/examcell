<?php 
   include "../assets/db/config.php";
   $batyear= $_POST['pid'];
   $batid=$_POST['pname'];
   $regid = $_POST['rid'];
   if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
   }
   $sql="UPDATE batches SET BatchCode=".$batid.", BatchYear='".$batyear."', RegulationId=".$regid." WHERE BatchCode=".$batid;
   if($conn->query($sql) == TRUE)
   { 
?>
<script type="text/javascript">
   alert("Record Updated Sucessfully");
   window.location.href = "index.php";
</script>
<?php
   }
   else{
?>
<script type="text/javascript">
   alert("Unable to update record");
   window.location.href = "index.php";
</script>
<?php 
   }
   $conn->close();
?>