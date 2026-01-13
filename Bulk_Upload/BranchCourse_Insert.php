<?php
	error_reporting(0);
	include "../assets/db/config.php";// Use connection variable as $conn
	if (isset($_POST["branch_coursesubmit"]))
	{
		if ($_FILES['branch_course']['name'])
		{
			$filename = explode(".", $_FILES['branch_course']['name']);
			if ($filename[1] == 'csv')
			{
				$handle = fopen($_FILES['branch_course']['tmp_name'], "r");
				$table="INSERT INTO `branch_course`(`course_id`, `branch_id`,
				`batch_code`, `semester_no`) VALUES (";
				$success=0;
				$failure=0;
				while ($data = fgetcsv($handle))
				{
					$values="";
					for($i=0;$i<5;$i++){
						if(mysqli_real_escape_string($conn, $data[$i])!=''){
						$values.="'".mysqli_real_escape_string($conn, $data[$i])."'";
						if($i!=3){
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
				window.location.href='../Branch-Course' ;</script>";
	}
?>
