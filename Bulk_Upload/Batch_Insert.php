<?php
	error_reporting(0);
	include "../assets/db/config.php";// Use connection variable as $conn
	if (isset($_POST["batchsubmit"]))
	{
		if ($_FILES['batch']['name'])
		{
			$filename = explode(".", $_FILES['batch']['name']);
			if ($filename[1] == 'csv')
			{
				$handle = fopen($_FILES['batch']['tmp_name'], "r");
				$sql="select max(BatchCode) mb from batches;";
				$sqlexe=mysqli_query($conn,$sql);
				while($sqlres=mysqli_fetch_array($sqlexe)){
					$batchCode=$sqlres['mb'];
				}
				$table="INSERT INTO `batches`(`BatchCode`,`BatchYear`,
				`RegulationId`, `current_sem`)VALUES (";
				$success=0;
				$failure=0;
				while ($data = fgetcsv($handle))
				{
					$batchCode+=1;
					$values="'".$batchCode."',";
					for($i=0;$i<3;$i++){
						if(mysqli_real_escape_string($conn, $data[$i])!=''){
						$values.="'".mysqli_real_escape_string($conn, $data[$i])."'";
						if($i!=2){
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
				window.location.href='../Batche' ;</script>";
	}
?>
