<?php 
   include "../assets/db/config.php";
  $bcode=trim($_POST['ide']);
  $response="";
  $checksql="select BatchYear year,current_sem cs 
  			from batches 
  			where BatchCode='$bcode';";
  $checkexe =mysqli_query($conn,$checksql);
  while($checkres = mysqli_fetch_array($checkexe))
  {
	$start_year=explode("-",$checkres['year'])[0];
	$end_year=explode("-",$checkres['year'])[1];
	if($end_year-$start_year<=4 && $checkres['cs']==8)
		$response='Unable to update Current Sem for '.$checkres['year'].' batch - exceeding 8';
	else if ($end_year-$start_year<=2 && $checkres['cs']==4)
		$response='Unable to update Current Sem for '.$checkres['year'].' batch exceeding 4';
  }
  if($response!=""){
		echo '<script type="text/javascript">
		alert("'.$response.'");
		window.location.href = "index.php";
		</script>';
  }
  else{
	  $sql="update batches set current_sem=current_sem+1 
	  where BatchCode=$bcode";
	  if(mysqli_query($conn,$sql))
	  {
		  echo '<script type="text/javascript">
		  alert("Semester Updated Sucessfully");
		  window.location.href = "index.php";
		  </script>';
		}
		else{
			echo '<script type="text/javascript">
			alert("Unable to update the semester record");
			window.location.href = "index.php";
			</script>';
		}
	}
	$conn->close();
?>