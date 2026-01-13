<?php
    include "../assets/db/config.php";
    require_once('../TCPDF-main/tcpdf.php');  
    class PDF extends TCPDF{
        public function Header(){
			 $imageFile= K_PATH_IMAGES.'SIETLogo.png';
             $this->Image($imageFile,15,15,25,'','PNG','','T',false,300,'',false,false,0,false,false,false);
             $this->Ln(2);
             $this->SetFont('helvetica','B',13);
             $this->Cell(275,5,'SRI SHAKTHI INSTITUTE OF ENGINEERING AND TECHNOLOGY',0,1,'C');
             $this->SetFont('helvetica','',8);
             $this->Cell(275,5,'COIMBATORE - 62',0,1,'C');
             $this->Cell(275,3,'[An Autonomous Institution ]',0,1,'C');
             $this->SetFont('helvetica','B',10);
             $this->Cell(275,5,'OFFICE OF THE CONTROLLER OF EXAMINATIONS',0,1,'C');
             $this->SetFont('helvetica','B',12);
             $this->Cell(275,5,'RESULT STATEMENT',0,1,'C');
        }
     } 
     $obj_pdf = new PDF('l', 'mm', 'A4', true, 'UTF-8', false);
     $obj_pdf->SetCreator(PDF_CREATOR);  
     $obj_pdf->SetTitle("RESULT STATEMENT REPORT");  
     $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
     $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
     $obj_pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
     $obj_pdf->SetMargins(PDF_MARGIN_LEFT-7, PDF_MARGIN_TOP+17, PDF_MARGIN_RIGHT+3);
     $obj_pdf->SetAutoPageBreak(TRUE, 12);  
     $obj_pdf->SetFont('times', '', 7);

    $batch=$_POST['batch'];
    $ass=$_POST['ass'];
    $branch=$_POST['branch'];
    $output='';
    $rno=0;
    $scount=0;
    $regName=$assName=$pName=$batchName='';
    $output='';
     $outputI='';
    $outputH='<table cellspacing="0" cellpadding="2">
                <tr style="text-align:center;font-weight:bold;">
                    <th style="width:7%">Register Number</th>
                    <th style="width:6%">Subject Code</th>
                    <th>Int.</th>
                 <th>Ext.</th>
                    <th>Total</th>
                    <th>Grade</th>
                    <th style="width:6%">Subject Code</th>
                    <th>Int.</th>
                    <th>Ext.</th>
                    <th>Total</th>
                    <th>Grade</th>
                    <th style="width:6%">Subject Code</th>
                    <th>Int.</th>
                    <th>Ext.</th>
                    <th>Total</th>
                    <th>Grade</th>
                    <th style="width:6%">Subject Code</th>
                    <th>Int.</th>
                    <th>Ext.</th>
                    <th>Total</th>
                    <th>Grade</th>
                </tr>';
    $subMarkSQL="SELECT distinct fa.course_id cid,c.course_name cn,fa.Final_internal fint,
                fa.External_outof80 fext,fa.Total tot,fa.register_no regno,sd.nregister_no nregno,
                b.branch_name branch,g.grade_letter gl,ba.BatchYear byear,
                r.regulation_name rn,p.programme_name pn,assm.assessment_name aname
                FROM `final_assessment` fa
                join course c
                on c.course_id=fa.course_id
                join student_details sd
                on sd.register_no=fa.register_no
                join branch b
                on b.branch_id=sd.branch_id
                join grade g
                on g.grade_id=fa.grade_id
                join regulation r
                on r.regulation_id=sd.regulation_id
                join batches ba
                on ba.BatchCode=sd.batch
                join programme p
                on p.programme_id =b.programme_id 
                join assessment assm
                on assm.assessment_id=fa.assessment_id
                where fa.assessment_id='".$ass."' and 
                sd.batch='".$batch."' and sd.branch_id='".$branch."'
                order by fa.register_no,fa.course_id; ";
        //echo $subMarkSQL;
    $subMarkEXE=mysqli_query($conn,$subMarkSQL);
    if($subMarkEXE->num_rows>0){
        
        while($subMarkRes=mysqli_fetch_array($subMarkEXE)){
            $regName=$subMarkRes['rn'];
            $assName=$subMarkRes['aname'];
            $pName=$subMarkRes['pn'].$subMarkRes['branch'];
            $batchName=$subMarkRes['byear'];
            if($rno!=$subMarkRes['regno']){
                if($rno==0){
                    $output.='<tr style="text-align:center;">';
                }
                else{
                    $output.='</tr><tr><td></td></tr>
                            <tr style="text-align:center;">';
                    $scount=0;
                }
                $output.='<td>'.$subMarkRes['nregno'].'</td>';
                $rno=$subMarkRes['regno'];
            }
        if($scount==4){
                $scount=1;
                $output.='</tr><tr style="text-align:center;"><td></td>';
                $output.='<td>'.$subMarkRes['cid'].'</td>';
                $output.='<td>'.$subMarkRes['fint'].'</td>';
                $output.='<td>'.$subMarkRes['fext'].'</td>';
                $output.='<td>'.$subMarkRes['tot'].'</td>';
                $output.='<td>'.$subMarkRes['gl'].'</td>';
            }
        else if($scount<4){
            $output.='<td>'.$subMarkRes['cid'].'</td>';
            $output.='<td>'.$subMarkRes['fint'].'</td>';
            $output.='<td>'.$subMarkRes['fext'].'</td>';
            $output.='<td>'.$subMarkRes['tot'].'</td>';
            $output.='<td>'.$subMarkRes['gl'].'</td>';
            $scount++;
        }
       
    }
}
    $output.='</tr></table>';
    $outputI='<table><tr style="text-align:center;font-weight:bold;">
                    <td><h2>'.$pName.'</h2></td>
                    <td><h2> Batch:'.$batchName.'</h2></td>
                    <td><h2> Regulation : '.$regName.'</h2></td>
                    <td><h2> Assessment :'.$assName.'</h2></td>
                    </tr>
                    </table><br><br>';
    $sign='<br><br><br><br><br><br>
            <table>
                <tr style="text-align:center;font-weight:bold;">
                    <td>Controller of Examinations</td>
                    <td>Principal</td>
                    <td>University Representative</td>
                </tr>
            </table>';
    $output=$outputI.$outputH.$output.$sign;

    $obj_pdf->AddPage();
	$obj_pdf->writeHTML($output); 
	$output='<br><br>';
	$obj_pdf->Output($ass, 'I');

	ob_end_clean();
    // echo $output;
?>
