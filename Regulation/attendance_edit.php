<?php
include "../assets/db/config.php";
$response='';
$aid = trim($_POST['id']);
$sql = "select attendance_id,regulation_id,attendance_mark,
		start,end from attendance where attendance_id='".$aid."'";
$result=$conn->query($sql);
if( $result== TRUE)
{ 
		$response.="<table border='0' width='100%'>";
		while( $row = mysqli_fetch_array($result) ){										
			 $ai = $row['attendance_id'];
			 $ri = $row['regulation_id'];
			 $mark = $row['attendance_mark'];
			 $sr = $row['start'];
			 $er = $row['end'];
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Attendance id</b></label> <input type='text' class='form-control'  name='attendance_id' id='attendance_id' value=".$ai." readonly></br>";
			 $response .= "</tr>";

			 $response .= "<tr>";
			 $response .= "<label><b>Regulation id</b></label>";
				$sql = "SELECT regulation_id rid,regulation_name rn FROM regulation where regulation_id =".$ri;
								$result = mysqli_query($conn, $sql);
								
								while ($row = mysqli_fetch_array($result)) {
								$response.="<input class='form-control' id='rname' name='rname' value='".$row['rn']."' readonly>";
								$response.="<input class='form-control' type='hidden' id='rid' name='rid' value='".$row['rid']."'>";
								}
							$response.="</td>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Mark</b></label> <input type='text' class='form-control'  name='atte_mark' id='atte_mark' value=".$mark." ></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Start Range</b></label> <input type='text' class='form-control'  name='sran' id='sran' value=".$sr." ></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>End Range</b></label> <input type='text' class='form-control'  name='eran' id='eran' value=".$er." ></br>";
			 $response .= "</tr>";
			}
			$response .= "</table>";
echo $response;
}
?>