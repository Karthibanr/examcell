<?php
include "../assets/db/config.php"; // Use connection variable as $conn

$subca = [
    "Humanity Social Science",
    "Humanity Social Science-Elective",
    "Basic Science",
    "Engineering Science",
    "Professional Core",
    "Professional Elective",
    "Open Elective",
    "Employability Enhancement Course",
];
$subcaSF = [
    "HS",
    "HS-Elective",
    "BS",
    "ES",
    "PC",
    "Professional Elective",
    "Open Elective",
    "EEC",
];

$subcp = [0, 1, 2, 3, 4, 6, 12];
$subct = ["Theory", "Parctical", "EMBEDDED_3024", "EMBEDDED_2023"];
$subcm = ["Internal", "External"];
global $sc, $c, $toc, $moc;

$scode = trim($_POST["id"]);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT category sc,course_id ci,course_name cn,r.regulation_id as rid,r.regulation_name as re,credits as c,
		type_of_course as toc,mode_of_course as moc 
		FROM course b 
		join regulation r 
		on r.regulation_id=b.regulation_id 
		where course_id='$scode'";
$result = $conn->query($sql);
if ($result == true) {
    $response = "<table border='0' width='100%'>";
    while ($row = mysqli_fetch_array($result)) {
        //$id = $row['id'];
        $sc = $row["sc"];
        $ci = $row["ci"];
        $cn = $row["cn"];
        $re = $row["re"];
        $c = $row["c"];
        $toc = $row["toc"];
        $moc = $row["moc"];
        $rid = $row["rid"];

        $response .= "<tr>";
        $response .= "<label><b>Subject Code</b></label> <input type='text' class='form-control'  name='scode' id='scode' value=" . $ci . "  readonly='readonly'></br>";
        $response .= "</tr>";
        $response .= "<tr>";
        $response .= "<label><b>Subject Name  </b></label> <input type='text' class='form-control' name='sn' id='sn' value='" . $cn . "'></br>";
        $response .= "</tr>";
        $response .= "<tr>";
        $response .= "<label><b>Regulation</b></label>
 						<select class='form-control' name='re' id='re' required >
						<option value=" . $rid . ">" . $re ."</option>";
        $sql ="SELECT distinct regulation_id,regulation_name FROM regulation where regulation_id !=" . $rid;
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_array($result)) {
            $response .= "<option value='" . $row["regulation_id"] . "'>" . $row["regulation_name"] . "</option>";
        }
        $response .= "</select></td><br>";
        $response .= "</tr>";
    }
	$response .= "<tr>";
    $response .= "<label><b>Subject Category</b></label>
 					<select class='form-control' name='sc' id='sc' required >
					<option value='" . $sc . "' >" . $sc . "</option>";
    foreach ($subca as $tempsc) {
        if ($tempsc != $sc) {
            $key=array_search($tempsc, $subca);
            $response .= "<option value='".$subcaSF[$key]."' >".$tempsc."</option>";
        }
    }
    $response .= "</select></td></tr><br>";
    $response .= "<tr>";
    $response .= "<label><b>Course Type</b></label>
 					<select class='form-control' name='ct' id='ct' required >
					<option value='" . $toc . "' >" . $toc . "</option>";
    foreach ($subct as $tempct) {
        if ($tempct != $toc) {
            $response .= "<option value='".$tempct."' >".$tempct."</option>";
        }
    }
    $response .= "</select></td></tr><br>";
    $response .= "<tr>";
    $response .= "<label><b>Credit Point</b></label>
 					<select class='form-control' name='cp' id='cp' required >
					<option value='" . $c . "' >" . $c . "</option>";
    foreach ($subcp as $tempcp) {
        if ($tempcp != $c) {
            $response .= "<option value= '".$tempcp."' >".$tempcp."</option>";
        }
    }
    $response .= "</select></td></tr><br>";
    $response .= "<tr>";
    $response .= "<label><b>Course Mode</b></label>
 					<select class='form-control' name='cm' id='cm' required >
					<option value= '".$moc."' >" . $moc . "</option>";
    foreach ($subcm as $tempcm) {
        if ($tempcm != $moc) {
            $response .= "<option value= '".$tempcm."' >".$tempcm."</option>";
        }
    }
    $response .= "</select></td></tr><br>";
    $response .= "</table>";
    echo $response;
    exit();
}
$conn->close();
?>
