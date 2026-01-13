<?php  
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	//$handle = fopen($_FILES['file']['tmp_name'], "r");
	$success=0;
	$failure=0;
	if (isset($_POST["download"]))
	{

		if ($_FILES['file']['name'])
		{
			//echo "hi";
			$filename = explode(".", $_FILES['file']['name']);
			//echo $filename[1];
			if ($filename[1] == 'csv')
			{
				$handle = fopen($_FILES['file']['tmp_name'], "r");
				
				while ($data = fgetcsv($handle))
				{
					$query="UPDATE final_assessment set grade_id= 
						(select grade_id from grade where 
						grade_letter = '".$data[2]."' and 
						regulation_id in 
							(select distinct regulation_id from 
							student_details 
							where register_no ='".trim($data[0])."')
						)  
						WHERE assessment_id =  '$ass'
						and course_id ='".$data[1]."'  and 
						register_no='".trim($data[0])."'";
					//echo $query;
					if (mysqli_query($conn, $query) == true)
					{
						$success++;

					}
					else
					{
						$failure++;
					}
				}
			}
			fclose($handle);
		}
		echo "<script>alert('No.of records inserted ".$success.",No.of records failed ".$failure."');			window.location.href='../Relative_Grading' ;</script>";
	}

?>