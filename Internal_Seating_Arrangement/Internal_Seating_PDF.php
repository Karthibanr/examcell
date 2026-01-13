<?php
    include "../assets/db/config.php";
    $totBatches = $_GET['totBatches'];
    $totBranches = $_GET['totBranches'];
    $totHalls = $_GET['totHalls'];
    $selCapacity=$_GET['selectCap'];
    $studCount = $_GET['stc'];
    $batches=array();
    $branch_id=array(array());
    $reg_no=array();
    $output="";
    if ($studCount <= $_GET['selectCap'])
    {
        require_once('../TCPDF-main/tcpdf.php');  
        class PDF extends TCPDF{
            public function Header(){
                $imageFile= K_PATH_IMAGES.'SIETLogo.png';
                $this->Image($imageFile,70,15,25,'','PNG','','T',false,300,'',false,false,0,false,false,false);
                $this->Ln(2);
                $this->SetFont('helvetica','B',12);
                $this->Cell(289,5,'Sri Shakthi Institute of Engineering and Technology',0,1,'C');
                $this->SetFont('helvetica','',7);
                $this->Cell(289,5,'COIMBATORE - 62',0,1,'C');
                $this->Cell(289,3,'[An Autonomous Institution ]',0,1,'C');
                $this->SetFont('helvetica','B',11);
                $this->Ln(3);
                $this->Cell(289,5,'SEATING ARRANGEMENT',0,1,'C');
            }
        } 
        $obj_pdf = new PDF('l', 'mm', 'A4', true, 'UTF-8', false);
        $obj_pdf->SetCreator(PDF_CREATOR);  
        $obj_pdf->SetFont('dejavusans', '', 8);
        $obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $obj_pdf->SetTitle("Internal - Hall Allocation");  
        $obj_pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $obj_pdf->SetFont('times', '', 8); 

        for ($i = 1;$i <=$totBatches;$i++)
        {
            $j=1;
            $branchsql="select distinct br.branch_id bid
                        from branch br
                        join student_details s
                        on s.branch_id=br.branch_id
                        where s.batch=".($i).";";
            $branchexe=mysqli_query($conn,$branchsql);
            while($branchres=mysqli_fetch_array($branchexe))
            {
                $b_id=$branchres['bid'];
                if(isset($_GET['bid_'.$b_id.'_'.$i]) || isset($_GET['bat_'.($i).'_'.($i)]))
                {
                    $branch_id[($i)][$j]=$b_id;
                    if(in_array(($i),$batches)==false)
                        $batches[$i]=$i;
                    $j++;
                }
            }
        }
    
        //print_r($branch_id);
        foreach($branch_id as $key=> $values)
        {
                shuffle($branch_id[$key]);
                for($k=0;$k<sizeof($branch_id[$key]);$k++)
                {
                    $registerNumsql='select register_no reg,concat(upper(first_name),concat(" ",upper(last_name))) fn
                                    from student_details 
                                    where branch_id="'.$branch_id[$key][$k].'" and 
                                    batch="'.$batches[$key].'" and 
                                    status like "%active%" ;';
                    //echo $registerNumsql;
                    $registerNumexe=mysqli_query($conn,$registerNumsql);
                    while($registerNumres=mysqli_fetch_array($registerNumexe))
                    {
                        $regName=$registerNumres["reg"]." ".$registerNumres["fn"];
                        array_push($reg_no,$regName);
                    }
                }
        }
        //print_r($reg_no);
        $regindex1 = 0;
        $regindex2 = 0;
        $index=0;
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
            $rcsql = "select row,col,seatCapacity from hall where HallName='$h';";
            $rcres = mysqli_query($conn, $rcsql);
            while ($rcf = mysqli_fetch_array($rcres))
            {
                array_push($row, $rcf['row']);
                array_push($col, $rcf['col']);
                array_push($seatcapa, $rcf['seatCapacity']);
            }
        }
        $regindex2=array_sum($seatcapa);
	//$regindex2=($studCount/2)+1;	
	$count = count($hall);
        $max1=$max2=0;
        for($i=0;$i<$count;$i++)
        { 
            $output='<br><br><br><br><br><br><br><br>';
            $seat = 1;
            $output .= '<table border="0" cellpadding="4">
                        <tr>
                            <td><h3>Hall:'.$hall[$i].'</h3></td>
                        </tr>
                    </table>
                    <br>';
            $r = $row[$i];
            $c = $col[$i];
            $sc= $seatcapa[$i];
            $output.='<table border="1" cellpadding="2"  align="center">';
            $occount=0;
            for($lr=0;$lr<$r;$lr++)
            {
                $output.='<tr align="center">';
                for($lc=0;$lc<$c;$lc++)
                {
                    $output.='<td colspan="2">'.++$index.'</td>';
                }
                $output.='</tr>';
                if($sc!=($r*$c))
                {
                    $output.='<tr  align="center">';
                    if($lr==$r-1) 
                        $tempc=$sc%$c;
                    else
                        $tempc=$c;
                    for($lc=0;$lc<$tempc;$lc++)
                    {
			//if(isset($reg_no[$regindex1]) and $regindex1<=$studCount)    
				$output.='<td>'.$reg_no[$regindex1].'</td>';
			//else
			//	$output.='<td></td>';
                        if($max1<$regindex1)
				$max1=$regindex1;
		//	if(isset($regno[$regindex2]))
				$output.='<td>'.$reg_no[$regindex2].'</td>';
		//	else
		//		$output.='<td></td>';
                        if($max2<$regindex2)
                            $max2=$regindex2;
                        if($lc<($sc%$c))
                        {
                            $regindex1+=$r;
                            $regindex2+=$r;
                        }
                        else
                        {
                            $regindex1+=($r-1);
                            $regindex2+=($r-1);
                        }
                        $occount+=2;
                    }
                    $output.='</tr>';
                    if($lr==$r-1)
                    {
                        $regindex1=$sc;
                        $regindex2=$sc;                
                    }
                    else{
                        $regindex1+=($c-($sc%5));
                        $regindex1-=($r*$c)-1;
                        $regindex2+=($c-($sc%5));
                        $regindex2-=($r*$c)-1;
                    }
                }
                else
                {
                    $output.='<tr align="center">';
                    $tempc=$c;
                    for($lc=0;$lc<$tempc;$lc++)
                    { 
			//if($regindex1<$studCount)    
				$output.='<td>'.$reg_no[$regindex1].'</td>';
			//else
			//	$output.='<td></td>';
			$max1=$regindex1;
			$regindex1+=($r);
			$output.='<td>'.$reg_no[$regindex2].'</td>';
                        $max2=$regindex2;
                        $regindex2+=($r);
                        $occount+=2;
                    }
                    $output.='</tr>';
                    if($lr==$r-1)
                    {
                        $regindex1-=$r;
                        $regindex2-=$r;                
                    }
                    else{
                        $regindex1-=($r)*($c)-1;
                        $regindex2-=($r)*($c)-1;
                    }
                }
            }
            $output.='</table>';
            $regindex2=$max2+1;
            $regindex1=$max1+1;
            $index=0;
            $output.='<br>';
            $output .= '<br>
                        <table border="1" cellpadding="4">';
            $rcount=0;
            if($i==$count-1)
                $occount-=($selCapacity-$studCount);
            $output .= '<tr>
                        <td  style="width:45%">Total Number of Students:</td>
                        <td  style="width:5%">'.$occount.'</td>
                        </tr>
                        </table>
                        <table border="1" cellpadding="4">
                        <tr>
                            <td  style="width:20%">Total No. of students Present : </td>
                            <td  style="width:5%"></td>
                            <td  style="width:20%">Total No. of students Absent : </td>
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
            $obj_pdf->SetLeftMargin(10);
	    $obj_pdf->writeHTML($output);
	  //  echo $output;
        }
        ob_end_clean();
        $filename='Internal_Hall_Allocation.pdf';
	$obj_pdf->Output($filename, 'I');
    }
    else
    {
        echo '<script>
        alert("Halls inadquate for allocation.");
        window.location.href = "index.php";
        </script>';
    }
?>
