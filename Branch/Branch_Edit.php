<?php
   include "../assets/db/config.php";
   $branchid  = $_POST['id'];
   $sql = "select branch_id,branch_name,p.programme_name na,
			b.programme_id pi from branch b 
			join programme p 
			on b.programme_id=p.programme_id 
			where branch_id=".$branchid;
   $result=$conn->query($sql);
   if( $result== TRUE)
   { 
	   $response="<table border='0' width='100%'>";
	   while( $row = mysqli_fetch_array($result) ){
		   $prgid = $row['pi'];
		   $branchid = $row['branch_id'];
		   $prgname = $row['na'];
		   $branchname = $row['branch_name'];
		   $response .= "<tr>";
		   $response .= "<label>
							<b>Branch Id</b>
						</label>
						<input type='text' class='form-control'  name='branchid' id='branchid' value=".$branchid." readonly='readonly'>
						</br>";
		   $response .= "</tr>";
		   $response .= "<tr>";
		   $response .= "<label>
							<b>Programme Name  </b>
						</label>
						<select class='form-control' name='prgid' id='prgid' required >
							<option value=".$prgid.">".$prgname."</option>";
		   $sql = "SELECT programme_id,programme_name FROM programme 
					where programme_id !=".$prgid;
		   $result = mysqli_query($conn, $sql);
		   while ($row = mysqli_fetch_array($result)) {
				$response.="<option value='".$row['programme_id']."'>".$row['programme_name']."</option>";
		   }
		   $response.="</select>
			`			</td>
			</tr>";
	   }
	   $response .= "<tr>
					<td>";
	   $response .= "<label>
						<b>Branch Name</b>
					</label>
					<input type='text' class='form-control' name='branchname' id='branchname' value='".$branchname."'></input>
					</td>";
	   $response .= "</tr>";
   }
   $response .= "</table>";
   echo $response;
   $conn->close();
?>