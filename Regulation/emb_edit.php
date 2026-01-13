<?php
include "../assets/db/config.php";
$response='';
$rid=trim($_POST['id']);
$courseType=trim($_POST['ct']);
$courseTypeCat = [
    "Embedded_1022",
	"Embedded_1043",
	"Embedded_2023",
	"Embedded_2044",
	"Embedded_3024"
];


$sql = "SELECT course_type, internal_lab, internal_theory,
		external_lab, external_theory, pass 
		FROM embedded_split 
		where regulation_id=".$rid." and course_type = '".$courseType."'";
$result=$conn->query($sql);
if( $result== TRUE)
{ 
		$response.="<table border='0' width='100%'>";
		while( $row = mysqli_fetch_array($result) ){										
			 $response .= "<tr>";
			 $response .= "<label><b>Regulation Name</b></label>";
								$sql = "SELECT distinct regulation_id rid,regulation_name rn FROM regulation where regulation_id =".$rid;
								$result = mysqli_query($conn, $sql);
								
								while ($res = mysqli_fetch_array($result)) {
								$response.="<input class='form-control' id='rname' name='rname' value='".$res['rn']."' readonly>";
								$response.="<input class='form-control' type='hidden' id='rid' name='rid' value='".$res['rid']."' hidden>";
								}
							$response.="</td>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Course Type</b></label><input type='text' class='form-control'  name='ct' id='ct' value=".$row['course_type']." readonly></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Lab Internal Percentage</b></label> <input type='text' class='form-control'  name='labint' id='labint' value=".$row['internal_lab']." ></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Theory Internal Percentage</b></label> <input type='text' class='form-control'  name='theint' id='theint' value=".$row['internal_theory']." ></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Lab External Percentage</b></label> <input type='text' class='form-control'  name='labext' id='labext' value=".$row['external_lab']." ></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Theory External Percentage</b></label> <input type='text' class='form-control'  name='theext' id='theext' value=".$row['external_theory']." ></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Pass</b></label> <input type='text' class='form-control'  name='pass' id='pass' value=".$row['pass']." ></br>";
			 $response .= "</tr>";
			}
			$response .= "</table>";
echo $response;
}
?>