<?php 
   include "../assets/db/config.php";
   $batchc  = $_POST['id'];
   if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
   }
   else{
	   $sql = "select BatchYear,BatchCode,r.regulation_id rd,r.regulation_name ren from batches  b join regulation r on b.RegulationId=r.regulation_id where BatchCode=".$batchc;
	   $result=$conn->query($sql);
	   if( $result== TRUE)
	   {
		   $response="<table border='0' width='100%'>";
		   while( $row = mysqli_fetch_array($result) ){
				$by = $row['BatchYear'];
				$bc = $row['BatchCode'];
				$rn = $row['ren'];
				$rid=$row['rd'];
				$response .= "<tr>";
				$response .= "<label>
								<b>Batch Year</b>
							</label> 
							<input type='text' class='form-control' name='pid' id='pid' value=".$by." required/>
							</br>";
				$response .= "</tr>";
				$response .= "<tr>";
				$response .= "<label>
								<b>Batch Code</b>
							</label>
							<input type='text' class='form-control' name='pname' id='pname' value=".$bc." readonly>
							</br>";
				$response .= "</tr>";
				$response .= "<tr>";
				$response .= "<label>
								<b>Regulation</b>
							</label>
							<select class='form-control' name='rid' id='rid' required >
								<option value=".$rid.">".$rn."</option>";
				$sql = "SELECT regulation_id,regulation_name FROM regulation where regulation_id !=".$rid;
				$result = mysqli_query($conn, $sql);
				while ($row = mysqli_fetch_array($result)) {
					$response.="<option value='".$row['regulation_id']."'>".$row['regulation_name']."</option>";
				}
				$response.="</select></td>";
				$response .= "</tr>";
			}
			$response .= "</table>";
			echo $response;
	   }
	   $conn->close();
   }
 ?>