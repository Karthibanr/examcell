<?php
	include "../assets/db/config.php"; // Use connection variable as $conn
	if (isset($_POST['Upload']))
	{
		$success=$failure=0;
		$allowTypes = array('jpg','jpeg','JPG','JPEG');
		$insertValuesSQL = '';
		$fileNames = array_filter($_FILES['folder']['name']);
		if (!empty($fileNames))
		{
			foreach ($_FILES['folder']['name'] as $key => $val)
			{
				$fileName = basename($_FILES['folder']['name'][$key]);
				$regno = explode(".", $fileName) [0];
			//	echo $regno;
				$fileType = pathinfo($fileName, PATHINFO_EXTENSION);
				//echo pathinfo($fileName)[0];
				if (in_array($fileType, $allowTypes))
				{
					//echo 'hiiii';
					//$sql="update student_details set photo='$filename' where register_no='$regno';";
					//echo $sql;
					if(mysqli_query($conn,"update student_details set photo='$fileName' where register_no='$regno';")){
						//$source="C:/Users/Administrator/Desktop/".$fileName;
						//$destination="C:/xampp/htdocs/coe/Testing/Photos/".$fileName;
						//echo $source;
						//echo $destination;
						//if(rename($fileName,$destination))
							//echo "Pass";
						//else
							//echo "Fail";
						$success++;
				}
					else{
						$failure++;
					}
				}
				else{
						$failure++;
					}
			}
		}
		echo '<script>alert("Uploaded photos:'.$success.' Unsucessfull uploads:'.$failure.'"); 
		window.location.href="index.php";
		</script>';
		//header('Location: ' . $_SERVER['HTTP_REFERER']);
	}
?>
