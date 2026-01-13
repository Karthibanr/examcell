<?php
	error_reporting(0);
	include "../assets/db/config.php";// Use connection variable as $conn
	if (isset($_POST["coursesubmit"]))
	{
		if ($_FILES['course']['name'])
		{
			$filename = explode(".", $_FILES['course']['name']);
			if ($filename[1] == 'csv')
			{
				$handle = fopen($_FILES['course']['tmp_name'], "r");
				$table="INSERT INTO `course`(`course_id`, `regulation_id`, 
				`course_name`, `credits`, `type_of_course`, `mode_of_course`,
				`category`) VALUES (";
				$success=0;
				$failure=0;
				while ($data = fgetcsv($handle))
				{
					$values="";
					for($i=0;$i<8;$i++){
						if(mysqli_real_escape_string($conn, $data[$i])!=''){
						$values.="'".mysqli_real_escape_string($conn, $data[$i])."'";
						if($i!=6){
							$values.=',';
						}
					}
					}
					$values.=');';
					$query = $table.$values;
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
		echo "<script>alert('No.of records inserted ".$success.",No.of records failed ".$failure."');
				window.location.href='../Course' ;</script>";
	}
?>
