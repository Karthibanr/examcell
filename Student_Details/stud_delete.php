<?php
	include "../assets/db/config.php";
	$regno=trim($_POST['regno']);
	$regulation=trim($_POST['regulation']);
	$batch=trim($_POST['batch']);
	$response='';
	$sql="delete from student_details where
			register_no='".$regno."' and batch='".$batch."' 
			and regulation_id='".$regulation."'";
	if(mysqli_query($conn,$sql)){
	$response='<script>alert("Register Number :'.$regno .' Deleted Successfully");</script>';
	}
	else{
	$response='<script>alert("NO");</script>';	
	}
				
	//echo $response;
	echo $response;
?>