<?php
	error_reporting(0);
	include "../assets/db/config.php";// Use connection variable as $conn
	if (isset($_POST["submit"]))
	{
		if ($_FILES['file']['name'])
		{
			$filename = explode(".", $_FILES['file']['name']);
			if ($filename[1] == 'csv')
			{
				$handle = fopen($_FILES['file']['tmp_name'], "r");
				$table="insert into student_details(
							register_no,branch_id,first_name,
							last_name,dob,gender,batch,entry,regulation_id,
							aadhaar_no,status,photo) values(";
				$success=0;
				$failure=0;
				while ($data = fgetcsv($handle))
				{
					$values='';
					for($i=0;$i<12;$i++){
						if(mysqli_real_escape_string($conn, $data[$i])!=''){
						$values.="'".mysqli_real_escape_string($conn, $data[$i])."'";
						if($i!=11){
							$values.=',';
						}
					}
					}
					$values.=');';
					$query = $table.$values;
					echo $query;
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
		/*echo "<script>alert('No.of records inserted ".$success.",No.of records failed ".$failure."');
				window.location.href='../Student_Details' ;</script>";*/
	}
?>
