<?php
	error_reporting(0);
	include "../assets/db/config.php";// Use connection variable as $conn
	if (isset($_POST["submit"]))
	{
		if ($_FILES['reg']['name'])
		{
			$filename = explode(".", $_FILES['reg']['name']);
			if ($filename[1] == 'csv')
			{
				$handle = fopen($_FILES['reg']['tmp_name'], "r");
				$sql="select max(regulation_id) mr from regulation;";
				$sqlexe=mysqli_query($conn,$sql);
				while($sqlres=mysqli_fetch_array($sqlexe)){
					$reg_id=$sqlres['mr'];
				}
				$table="insert into `regulation`(`regulation_id`, 
						`regulation_name`,`internal`, `external`,
						`attendance`, `assignment`, `pass`, 
						`min_internal`, `min_external`,
						`max_attempts_int`, `total_credits`) 
						values(";
				$success=0;
				$failure=0;
				while ($data = fgetcsv($handle))
				{
					$reg_id+=1;
					$values="'".$reg_id."',";
					for($i=0;$i<10;$i++){
						if(mysqli_real_escape_string($conn, $data[$i])!=''){
						$values.="'".mysqli_real_escape_string($conn, $data[$i])."'";
						if($i!=9){
							$values.=',';
						}
					}
					}
					$values.=');';
					//echo $query;
					$query = $table.$values;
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
