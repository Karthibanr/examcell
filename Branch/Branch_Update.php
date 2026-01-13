<?php
   include "../assets/db/config.php";
   $branchid= $_POST['branchid'];
   $prgid=$_POST['prgid'];
   $branchname=$_POST['branchname'];
   $sql="UPDATE branch SET branch_id=".$branchid.", programme_id=".$prgid.", 
			branch_name='".$branchname."' 
			WHERE branch_id=".$branchid;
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