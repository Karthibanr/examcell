<?php
	error_reporting(0);
	include "../assets/db/config.php";// Use connection variable as $conn
	if (isset($_POST["gradesubmit"]))
	{
		if ($_FILES['grade']['name'])
		{
			$filename = explode(".", $_FILES['grade']['name']);
			if ($filename[1] == 'csv')
			{
				$handle = fopen($_FILES['grade']['tmp_name'], "r");
				$sql="select max(grade_id) mg from grade;";
				$sqlexe=mysqli_query($conn,$sql);
				while($sqlres=mysqli_fetch_array($sqlexe)){
					$grade_id=$sqlres['mg'];
				}
				$table="INSERT INTO `grade`(`grade_id`, `regulation_id`,
						`grade_letter`, `grade_value`, `start`, `end`) 
						values(";
				$success=0;
				$failure=0;
				while ($data = fgetcsv($handle))
				{
					$grade_id+=1;
					$values="'".$grade_id."',";
					for($i=0;$i<5;$i++){
						if(mysqli_real_escape_string($conn, $data[$i])!=''){
						$values.="'".mysqli_real_escape_string($conn, $data[$i])."'";
						if($i!=4){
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
		echo "<script>alert('No.of records inserted ".$success.",No.of records failed ".$failure."');
				window.location.href='../Regulation' ;</script>";
	}
?>
