<?php
include "../assets/db/config.php";
$response='';
$gid = $_POST['id'];
$gid=trim($gid);
$sql = "select grade_id,regulation_id,grade_letter,grade_value,
		start,end from grade where grade_id='".$gid."'";
$result=$conn->query($sql);
if( $result== TRUE)
{ 
		$response.="<table border='0' width='100%'>";
		while( $row = mysqli_fetch_array($result) ){										
			 $gi = $row['grade_id'];
			 $ri = $row['regulation_id'];
			 $gl = $row['grade_letter'];
			 $gv = $row['grade_value'];
			 $sr = $row['start'];
			 $er = $row['end'];
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Grade id</b></label> <input type='text' class='form-control'  name='gradeid' id='gradeid' value=".$gi." readonly></br>";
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
			 $response .= "<label><b>Grade Letter</b></label> <input type='text' class='form-control'  name='glet' id='glet' value=".$gl." ></br>";
			 $response .= "</tr>";
			 
			 $response .= "<tr>";
			 $response .= "<label><b>Grade Value</b></label> <input type='text' class='form-control'  name='gval' id='gval' value=".$gv." ></br>";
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