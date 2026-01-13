<?php
	include "../assets/db/config.php";// Use connection variable as $conn
	$Error_data='';
	echo "<script>alert('HIIII');</script>";
	if (isset($_GET["import"])) {
    
    $fileName = $_FILES["file"]["tmp_name"];
    
    if ($_FILES["file"]["size"] > 0) {
        
        $file = fopen($fileName, "r");
        
        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            
            $userId = "";
            if (isset($column[0])) {
                $userId = mysqli_real_escape_string($conn, $column[0]);
            }
            $userName = "";
            if (isset($column[1])) {
                $userName = mysqli_real_escape_string($conn, $column[1]);
            }
            $password = "";
            if (isset($column[2])) {
                $password = mysqli_real_escape_string($conn, $column[2]);
            }
            $role = "";
            if (isset($column[3])) {
                $firstName = mysqli_real_escape_string($conn, $column[3]);
            }
                       
            $sqlInsert = "INSERT into login (userId,userName,password,role)
                   values ( $userId,$userName,$password,$role)";
            $insertId = mysqli_query($conn,$sqlInsert);
            if (! empty($insertId)) {
				echo "<script>alert('CSV Data Imported into the Database');</script>";
            } else {
                $Error_data.=" $userId,$userName,$password,$role";
            }
        }
    }
	echo  $Error_data;
}


?>