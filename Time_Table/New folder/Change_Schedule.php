<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$odate=$_POST['exist_date'];
	$osess=$_POST['exist_sess'];
	$sub=$_POST['sub'];
	$ndate=$_POST['new_date'];
	$nsess=$_POST['new_sess'];
	if($sub==1){
		$updatesql="update exam_registration set date='".trim($ndate)."',sess='$nsess'
					where date='".trim($odate)."' and sess='$osess' and assessment_id='$ass';";
		if(mysqli_query($conn,$updatesql)){
			echo '<script>
						alert("Date Changed Successfully");;
					</script>';
		}
		else{
			echo '<script>
						alert("Unable to Change the date");;
					</script>';
		}
	}
	else{
		$updatesql="update exam_registration set date='".trim($ndate)."',sess='$nsess'
					where date='".trim($odate)."' and sess='$osess' and course_id='$sub' and assessment_id='$ass';";
		if(mysqli_query($conn,$updatesql)){
			echo '<script>
						alert("Date Changed Successfully for the subject Code '.$sub.'");
					</script>';
		}
		else{
			echo '<script>
						alert("Unable to Change the date");
					</script>';
		}
	}
	$conn->close();
	echo '<script>
				window.location.href = "index.php";
			</script>';
?>				