<?php 
   include "../assets/db/config.php";
  $bcode=trim($_POST['ide']);
  $byear='';
  $batchyearsql='select BatchYear 
                    from batches
                    where BatchCode="'.$bcode.'";';
    $batchyearexe=mysqli_query($conn,$batchyearsql);
    if (mysqli_num_rows($batchyearexe) > 0 ){
        $row = mysqli_fetch_row($batchyearexe);
        $byear=$row[0];
    }
	$sql="update student_details set status='PASSED OUT'
			where batch=$bcode and status='ACTIVE';";
	
	if(mysqli_query($conn,$sql)==true)
	{
		echo '<script type="text/javascript">
			alert( "'.$byear.' Batch Updated as Passed Out Sucessfully");
			window.location.href = "index.php";
			</script>';
	}
	else{
		echo '<script type="text/javascript">
			alert("Unable to update the Batch as PassedOut");
			window.location.href = "index.php";
			</script>';
	}
   $conn->close();
?>