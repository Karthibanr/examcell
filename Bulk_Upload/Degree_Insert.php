<?php
	error_reporting(0);
	include "../assets/db/config.php";// Use connection variable as $conn
	if (isset($_POST["degreesubmit"]))
	{
		if ($_FILES['degree']['name'])
		{
			$filename = explode(".", $_FILES['degree']['name']);
			if ($filename[1] == 'csv')
			{
				$handle = fopen($_FILES['degree']['tmp_name'], "r");
				$sql="SELECT max(programme_id) mp FROM `programme`;";
				$sqlexe=mysqli_query($conn,$sql);
				while($sqlres=mysqli_fetch_array($sqlexe)){
					$p_id=$sqlres['mp'];
				}
				$table="INSERT INTO `programme`(`programme_id`,
				`programme_name`, `no_of_Semester`) VALUES (";
				$success=0;
				$failure=0;
				while ($data = fgetcsv($handle))
				{
					$p_id+=1;
					$values="'".$p_id."',";
					for($i=0;$i<2;$i++){
						if(mysqli_real_escape_string($conn, $data[$i])!=''){
						$values.="'".mysqli_real_escape_string($conn, $data[$i])."'";
						if($i!=1){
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
				window.location.href='../Degree' ;</script>";
	}
?>
