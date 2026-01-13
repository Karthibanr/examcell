<?php
include "../assets/db/config.php"; // Use connection variable as $conn

$ass = $_GET['ass'];
$date = $_GET['date'];
$sess = $_GET['sess'];
$totHalls = $_GET['totHalls'];
$selstud = "select distinct(register_no) r from exam_registration where sess='$sess' and date='$date' and assessment_id='$ass' order by register_no;";
$selres = mysqli_query($conn, $selstud);
$reg = array();
$studCount = $_GET['studCount'];
$tempc=0;
if ($studCount <= $_GET['selectCap'])
{
    while ($res = mysqli_fetch_assoc($selres))
    {
        array_push($reg, $res['r']);
    }
    $regindex = 0;
    $hall = array();
    $row = array();
    $col = array();
	$seatcapa = array();
    for ($i = 1;$i <= $totHalls;$i++)
    {
        if (isset($_GET['s_' . $i]))
        {
            array_push($hall, $_GET['hallNum_' . $i]);
        }
    }
    shuffle($hall);
    foreach ($hall as $h)
    {
        $rcsql = "select `row`,`col`,seatCapacity from hall where HallName='$h';";
        $rcres = mysqli_query($conn, $rcsql);
        while ($rcf = mysqli_fetch_array($rcres))
        {
            array_push($row, $rcf['row']);
            array_push($col, $rcf['col']);
			array_push($seatcapa, $rcf['seatCapacity']);
        }

    }
    $count = count($hall);
    for ($cycle = 0;$cycle < 2;$cycle++)
    {
        if ($cycle % 2 == 0)
        {
            for ($i = 0;$i < $count;$i++)
            {
                $r = $row[$i];
                $c = $col[$i];
				$sc= $seatcapa[$i];
                ${$hall[$i]} = array();
                for ($j = 0;$j < $r;$j++)
                {
					if($j==$r-1){
							$tempc=$c-(($r*$c)-$sc);
						}
					else{
							$tempc=$c;
						}
                    if ($j % 2 == 0)
                    {
                        for ($k = 0;$k < $tempc;$k += 2)
                        {
                            if (isset($reg[$regindex]))
                            {
                                ${$hall[$i]}[$j][$k] = $reg[$regindex];
								$hallsql="update exam_registration set hall_no='".$hall[$i]."'
											Where register_no='".$reg[$regindex]."' and date='$date' 
											and sess='$sess' and assessment_id='$ass';";
								mysqli_query($conn,$hallsql);
                                //echo $j.$k."=".$reg[$regindex]."<br>";
                                $regindex += 1;
                            }
                            else
                            {
                                ${$hall[$i]}[$j][$k] = '-';
                            }
                        }
                    }
                    else
                    {
                        for ($k = 1;$k < $tempc;$k += 2)
                        {
                            if (isset($reg[$regindex]))
                            {
                                ${$hall[$i]}[$j][$k] = $reg[$regindex];
								$hallsql="update exam_registration set hall_no='".$hall[$i]."'
											Where register_no='".$reg[$regindex]."' and date='$date' 
											and sess='$sess' and assessment_id='$ass';";
								mysqli_query($conn,$hallsql);
                                //echo $j.$k."=".$reg[$regindex]."<br>";
                                $regindex += 1;
                            }
                            else
                            {
                                ${$hall[$i]}[$j][$k] = '-';
                            }
                        }
                    }
                }
            }

        }
        else
        {
            for ($i = 0;$i < $count;$i++)
            {
                $r = $row[$i];
                $c = $col[$i];
				$sc= $seatcapa[$i];
                for ($j = 0;$j < $r;$j++)
                {
					if($j==$r-1){
							$tempc=$c-(($r*$c)-$sc);
						}
					else{
							$tempc=$c;
						}
                    if ($j % 2 == 0)
                    {
                        for ($k = 1;$k < $tempc;$k += 2)
                        {
                            if (isset($reg[$regindex]))
                            {
                                ${$hall[$i]}[$j][$k] = $reg[$regindex];
								$hallsql="update exam_registration set hall_no='".$hall[$i]."'
											Where register_no='".$reg[$regindex]."' and date='$date' 
											and sess='$sess' and assessment_id='$ass';";
								mysqli_query($conn,$hallsql);
                                //echo $j.$k."=".$reg[$regindex]."<br>";
                                $regindex += 1;
                            }
                            else
                            {
                                ${$hall[$i]}[$j][$k] = '-';
                            }
                        }
                    }
                    else
                    {
                        for ($k = 0;$k < $tempc;$k += 2)
                        {
                            if (isset($reg[$regindex]))
                            {
                                ${$hall[$i]}[$j][$k] = $reg[$regindex];
								$hallsql="update exam_registration set hall_no='".$hall[$i]."'
											Where register_no='".$reg[$regindex]."' and date='$date' 
											and sess='$sess' and assessment_id='$ass';";
								mysqli_query($conn,$hallsql);
                                //echo $j.$k."=".$reg[$regindex]."<br>";
                                $regindex += 1;
                            }
                            else
                            {
                                ${$hall[$i]}[$j][$k] = '-';
                            }
                        }
                    }
                }
            }
        }
    }

    require_once('../TCPDF-main/tcpdf.php');  
    class PDF extends TCPDF{
        public function Header(){
            $imageFile= K_PATH_IMAGES.'SIETLogo.png';
             $this->Image($imageFile,70,15,25,'','PNG','','T',false,300,'',false,false,0,false,false,false);
             $this->Ln(2);
             $this->SetFont('helvetica','B',13);
             $this->Cell(289,5,'Sri Shakthi Institute of Engineering and Technology',0,1,'C');
             $this->SetFont('helvetica','',8);
             $this->Cell(289,5,'COIMBATORE - 62',0,1,'C');
             $this->Cell(289,3,'[An Autonomous Institution ]',0,1,'C');
             $this->SetFont('helvetica','B',12);
             $this->Ln(3);
             $this->Cell(289,5,'SEATING ARRANGEMENT',0,1,'C');
        }
     } 
    $obj_pdf = new PDF('l', 'mm', 'A4', true, 'UTF-8', false);
    $obj_pdf->SetCreator(PDF_CREATOR);  
    $obj_pdf->SetFont('dejavusans', '', 10);
    $obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
    $obj_pdf->SetTitle("Hall Allocation");  
    $obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
    $obj_pdf->SetFont('times', '', 10); 

    for ($k = 0;$k < $count;$k++)
    {
		
		//$occount =count(${$hall[$k]}) ;
        $output='<br><br><br><br><br><br><br><br>';
        $seat = 1;
		$tempdate=explode("-",$date);
        $output .= '<table border="0" cellpadding="4">
					<tr>
						<td>Date:' . $tempdate[2].'-'.$tempdate[1].'-'.$tempdate[0].'</td>
						<td>Session:' .$sess . '</td>
						<td>Hall:' . $hall[$k] . '</td>
					</tr>
				</table>
                <br>
				
                <table border ="1"  cellpadding="4"  align="center" >';
        $dept = array();
        $r = $row[$k];
        $c = $col[$k];
	$sc= $seatcapa[$k];
	$occount=0;
	for ($i = 0;$i < $r;$i++)
        {

			if($i==$r-1){
				$tempc=$c-(($r*$c)-$sc);
				}
				else{
					$tempc=$c;
				}
			//$t=array_count_values(${$hall[$k]}[$i]);
			//print_r( $t);
			//$occount +=count(${$hall[$k]}[$i])-$t['-'];
			//$occount +=count(${$hall[$k]}[$i]);
			//print_r(${$hall[$k]}[0]);
			//echo '';
			//$occount +=count(${$hall[$k]}[$i])-$tempc;
			
            $output .= '<tr>';
            for ($j = 0;$j < $c;$j++)
            {
		    if($j<$tempc){
			    $nregNosql='select nregister_no nregNo from student_details where register_no="'.${$hall[$k]}[$i][$j].'"';
			    $nregNoexe=mysqli_query($conn,$nregNosql);
			    $nregNores=mysqli_fetch_row($nregNoexe);
	        	    $output .= '<td style="width:3%">' . $seat . '</td>';
			    //  $output.=' <td style="width:10%">' . ${$hall[$k]}[$i][$j] . '</td>';
			    $output .='<td style="width:10%">'.$nregNores[0].'</td>';
				if(${$hall[$k]}[$i][$j] != "-"){
				$deptsql = 'select concat(p.programme_name,concat("-",b.branch_name)) pbn,nregister_no nRegNo from student_details s 
							join branch b on b.branch_id=s.branch_id join programme p on p.programme_id=b.programme_id 
							where register_no = "' . ${$hall[$k]}[$i][$j] . '";';
		
		//echo $deptsql;
                $resexe = mysqli_query($conn, $deptsql);
                $row1 = mysqli_fetch_row($resexe);
                //echo $row1[0];
		if (isset($dept[$row1[0]]))
                {
                    $dept[$row1[0]] += 1;
                }
                else
                {
                    $dept[$row1[0]] = 1;
                }
				}
		}
				else{
					$output .= '<td style="width:3%">' . $seat . '</td>
                            <td style="width:10%">' ."-" . '</td>';
				}
                $seat++;
            }
            //echo '<br>';
            $output .= '</tr>';
        }
        $output .= '</table>
                    <br><br>
                    <table border="1" cellpadding="4">';
		$rcount=0;
        foreach ($dept as $de => $co)
        {
			$rcount++;
			//$output .= '<tr>';
            if ($de != '' and $rcount%2==0) 
                $output .= '<td  style="width:30%"> '.$de.' </td>
                            <td  style="width:3%"> '.$co.' </td></tr>';
			else
				$output .= '<tr>
							<td  style="width:30%"> '.$de.' </td>
                            <td  style="width:3%"> '.$co.' </td>';
			$occount+=$co;
        }
		if ($rcount%2!=0)
			$output.='</tr>';
        $output .= '<tr>
                    <td  style="width:63%">Total Number of Students:</td>
                    <td  style="width:3%">' . $occount . '</td>
                    </tr>
                    </table>
                    <br><br>
                    <table border="1" cellpadding="4">
                    <tr>
                        <td  style="width:45%">Total No. of students Present : </td>
                        <td  style="width:5%"></td>
                    </tr>
                    <tr>
                        <td  style="width:45%">Total No. of students Absent : </td>
                        <td  style="width:5%"></td>
                    </tr>
                    </table>
                    <br><br><br>
                    <table>
                    <tr>
                    <td>Signature of the Chief Superintendent</td>
                    <td>Signature of the Hall Superintendent</td>
                    </tr>
                    </table>';
        $obj_pdf->AddPage();
        $obj_pdf->SetLeftMargin(25);
        $obj_pdf->writeHTML($output);
    }


	ob_end_clean();
	$filename=$date.'_'.$sess.'.pdf';
	//$obj_pdf->Output($Hall_Allocation.$filename, 'F');
	$obj_pdf->Output($filename, 'I');
	    echo '<script>
			alert("Seating Arrangement Downloaded Successfully.");
			window.location.href = "index.php";
		</script>';
}
else
{
    echo '<script>
			alert("Halls inadquate for allocation.");
			window.location.href = "index.php";
		</script>';
}
?>
