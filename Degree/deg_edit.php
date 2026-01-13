<?php
include "../assets/db/config.php";// Use connection variable as $conn
$progrmmeId  = $_POST['id'];
$sql = "select * from programme where programme_id=".$progrmmeId;
$result=$conn->query($sql);
if( $result== TRUE)
{ 
	$response="<table border='0' width='100%'>";
	while( $row = mysqli_fetch_array($result) ){
 $pid = $row['programme_id'];
 $pname = $row['programme_name'];
 $nos = $row['no_of_Semester'];
 $response .= "<tr>";
 $response .= "<label><b>Progrmme Id</b></label> <input type='text' class='form-control'  name='pid' id='pid' value=".$pid." readonly='readonly'></br>";
 $response .= "</tr>";

 $response .= "<tr>";
 $response .= "<label><b>Programme Name  </b></label> <input type='text' class='form-control' name='pname' id='pname' value=".$pname."></br>";
 $response .= "</tr>";

 $response .= "<tr>";
 $response .= "<label><b>Number of Semester</b></label><input type='text' class='form-control' name='nos' id='nos' value=".$nos."></input></td>";
 $response .= "</tr>";
				}
	$response .= "</table>";
echo $response;
exit;
}
$conn->close();
?><?php
include "../assets/db/config.php"; // Use connection variable as $conn
$progrmmeId = $_POST["id"];
$sql = "select * from programme where programme_id=" . $progrmmeId;
$result = $conn->query($sql);
if ($result == true) {
    $response = "<table border='0' width='100%'>";
    while ($row = mysqli_fetch_array($result)) {
        $pid = $row["programme_id"];
        $pname = $row["programme_name"];
        $nos = $row["no_of_Semester"];
        $response .= "<tr>";
        $response .=
            "<label><b>Progrmme Id</b></label> <input type='text' class='form-control'  name='pid' id='pid' value=" .
            $pid ." readonly='readonly'></br>";
        $response .= "</tr>";
        $response .= "<tr>";
        $response .= "<label><b>Programme Name  </b></label> <input type='text' class='form-control' name='pname' id='pname' value=" .
            $pname ."></br>";
        $response .= "</tr>";
        $response .= "<tr>";
        $response .=
            "<label><b>Number of Semester</b></label><input type='text' class='form-control' name='nos' id='nos' value=" .
            $nos ."></input></td>";
        $response .= "</tr>";
    }
    $response .= "</table>";
    echo $response;
    exit();
}
$conn->close();
?>
