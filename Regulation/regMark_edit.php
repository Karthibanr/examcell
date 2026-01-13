<?php
	include "../assets/db/config.php";
	$reguid  = $_POST['id'];
	$typeCourse  = trim($_POST['tc']);
	$sql = "select * from regulation 
			where regulation_id=".$reguid." and type_course='".$typeCourse."'";
	$courseTypeArray= array("Theory","Practical","Embedded_1043","Embedded_1022","Embedded_2023","Embedded_3024","Embedded_2044");
	$result=$conn->query($sql);
	if($result== TRUE)
	{ 
		$response="<table border='0' width='100%'>";
		while( $row = mysqli_fetch_array($result) ){											
			 $ri = $row['regulation_id'];
			 $rn = $row['regulation_name'];
			 $tc = $row['type_course'];
			 $inte = $row['internal'];
			 $exte = $row['external'];
			 $att = $row['attendance'];
			 $assign = $row['assignment'];
			 $pass = $row['pass'];
			 $min_inte = $row['min_internal'];
			 $min_exte = $row['min_external'];
			 $max_att = $row['max_attempts_int'];
			 $tot_credits = $row['total_credits'];
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Regulation id</b></label> <input type='text' class='form-control'  name='rid' id='rid' value=".$ri." readonly></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Regulation name  </b></label> <input type='text' class='form-control' name='rname' id='rname' value=".$rn." ></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Type of Course </b></label> 
							<select name='typeCourse' id='typeCourse' class='form-control'>
								<option value='".$typeCourse."'>".$typeCourse."</option>";
								foreach($courseTypeArray as $temptc)
								{
									if($temptc != $typeCourse)
									{
										$response.="<option value=$temptc>$temptc</option>";
									}
								}	
			$response .=  "</select>
							</br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Maximum Internal Mark</b></label> <input type='text' class='form-control'  name='inte' id='inte' value=".$inte." ></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Maximum External Mark</b></label> <input type='text' class='form-control'  name='exte' id='exte' value=".$exte." ></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Attendance Mark</b></label> <input type='text' class='form-control'  name='att' id='att' value=".$att." ></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Assignment Mark</b></label> <input type='text' class='form-control'  name='assign' id='assign' value=".$assign." ></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Total Pass Mark</b></label> <input type='text' class='form-control'  name='pass' id='pass' value=".$pass." ></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Minimum Internal Mark </b></label> <input type='text' class='form-control'  name='min_inte' id='min_inte' value=".$min_inte." ></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Minimum External Mark </b></label> <input type='text' class='form-control'  name='min_exte' id='min_exte' value=".$min_exte." ></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Maximum Attempts Internal </b></label> <input type='text' class='form-control'  name='max_att' id='max_att' value=".$max_att." ></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Total Credits </b></label> <input type='text' class='form-control'  name='tot_credits' id='tot_credits' value=".$tot_credits." ></br>";
			 $response .= "</tr>";
		}
		$response .= "</table>";
		echo $response;
		exit;
	}
	$conn->close();
?>