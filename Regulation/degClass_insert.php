<?php
	include "../assets/db/config.php";
	// echo 'in degree';
	// echo $_POST['rid'];
	if(isset($_POST['rid'])) 
	{   
		 $deg_classid=$_POST['deg_classid'];
		 $rid=$_POST['rid'];
		 $degclass=$_POST['degclass'];
		 $min_cgpa=$_POST['min_cgpa'];
		 $max_cgpa=$_POST['max_cgpa'];
		 $attpt=$_POST['attpt'];
		 $no_of_assId=$_POST['no_of_assId'];
		 $sql="INSERT INTO degree_classification(`deg_classid`, `regulation_id`, `deg_classification`, 
		 			`min_cgpa`, `max_cgpa`, `attempts`, `no_of_assId`) 
					VALUES ('".$deg_classid."','".$rid."','".$degclass."','".$min_cgpa."',
					'".$max_cgpa."','".$attpt."','".$no_of_assId."')";
			// echo $sql;
		if (mysqli_query($conn, $sql)) 
		{
			echo '<script type="text/javascript">';
			echo ' alert("DegreeClassification added for Regulation successfully")';  
			echo '</script>';
			header("Refresh:0; url=reg_manage.php?rid=".$rid);
		} 
		else 
		{
			echo "Error: " . $sql . "<br>" . mysqli_error($conn);
		}
	}
?>



