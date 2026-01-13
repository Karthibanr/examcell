<?php
//ini_set('memory_limit', '1G');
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
             $this->Cell(275,5,'Grade Distribution Report',0,1,'C');
        }

        public function Footer() {
            // Position at 15 mm from bottom
            $this->SetY(-10);
            // Set font
            $this->SetFont('helvetica', 'I', 8);
            // Page number
            $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            $this->SetY(-25);
            $this->SetFont('Times', 'B', 12);
            $this->MultiCell(90, 1, 'Controller of Examinations', 0, 'L', 0, 0, '', '', true);
            $this->MultiCell(80, 1, 'Principal', 0, 'C', 0, 0, '', '', true);
            $this->MultiCell(70, 1, 'University Nominee', 0, 'R', 0, 0, '', '', true);
            // $this->Cell(0, 10,'CoE', 0, false, 'L', 0, '', 0, false, 'T', 'M');
            // $this->Cell(0, 11,'Principal', 0, false, 'C', 0, '', 0, false, 'T', 'M');
            // $this->Cell(0, 12,'Univ', 0, false, 'R', 0, '', 0, false, 'T', 'M');
        }
    }
      
     $obj_pdf = new PDF('l', 'mm', 'A4', true, 'UTF-8', false);
     $obj_pdf->SetCreator(PDF_CREATOR);  
     $obj_pdf->SetTitle("GRADE REPORT");  
     $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
     $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
     $obj_pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
     $obj_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
     $obj_pdf->SetAutoPageBreak(TRUE, 10);  
     $obj_pdf->SetFont('times', '', 10);

    $batch=$_POST['batch'];
    $ass=$_POST['ass'];
    $sem=$_POST['sem'];
    $sno=1;
    $countRow=$gradeCount=0;
    $regName=$bName='';
    $dept=$output1=$cid=$output='';
    $gradeArray=array();
    $output='<br><br><br><br><br>';
    
    $gradeListSQL="select distinct g.grade_id gid, grade_letter gl,upper(g.result) re,
                    r.regulation_name rn,b.BatchYear byear
                    from grade g
                    join regulation r
                    on r.regulation_id=g.regulation_id
                    join batches b
                    on b.RegulationId=r.regulation_id
                    WHERE b.BatchCode=".$batch."
                    order by cast(grade_id as unsigned);";
//echo $gradeListSQL;
    $gradeListEXE=mysqli_query($conn,$gradeListSQL);
    if($gradeListEXE->num_rows>0){
        $gradeCount=$gradeListEXE->num_rows;
        $output1.='<tr>
                    <td style="width:5%;text-align:center";> <b> S No</b> </td>
                    <td style="text-align:center";> <b> Subject Code</b> </td>
                    <td style="width:45%;text-align:center";> <b> Subject Name</b> </td>';
        while($gradeListRes=mysqli_fetch_array($gradeListEXE)){
            $output1.='<td style="width:5%;text-align:center";><b>'.$gradeListRes["gl"].'<br>'.$gradeListRes["re"].'</b></td>';
            array_push($gradeArray,$gradeListRes["gid"]);
            $regName=$gradeListRes['rn'];
            $bName=$gradeListRes['byear'];
        }
        $output1.='</tr>';
    }
    $output2='<table>
                <tr style="text-align:center";>
                <td ><h4>Regulation :'.$regName.'</h4></td>
                <td ><h4>Batch :'.$bName.'</h4></td>
                
                </tr>
                </table>';
    $gradeReportSQL="select c.course_name cName,a.assessment_name aName,branch_name,
                        fa.course_id cid,grade_letter gl,fa.grade_id gid,
                        count(distinct fa.register_no) c,count( distinct fa.assessment_id) assid
                        from final_assessment fa
                        join grade g
                        on g.grade_id=fa.grade_id
                        join student_details sd
                        on sd.register_no=fa.register_no
                        join branch b
                        on b.branch_id=sd.branch_id
                        join assessment a
                        on a.assessment_id=fa.assessment_id
                        join course c
                        on c.course_id=fa.course_id
						join branch_course bc
						on bc.course_id=c.course_id
                        WHERE fa.assessment_id='".$ass."' 
                        and bc.branch_id=b.branch_id
                        and sd.batch='".$batch."' and bc.semester_no='".$sem."'
                        group by sd.branch_id,fa.course_id,fa.grade_id
                        having assid=1
                        order by b.branch_id,fa.course_id,cast(g.grade_id as unsigned);";
    $gradeReportEXE=mysqli_query($conn,$gradeReportSQL);
    if($gradeReportEXE->num_rows>0){
        $i=$j=0;
        $k=-1;
        // if(count($gradeArray)%2!=0)
        // $span=(count($gradeArray)/2)+1;
        // else
        $span=(count($gradeArray)/2)+1;
        while($gradeReportRes=mysqli_fetch_array($gradeReportEXE)){
           
            if($dept!=$gradeReportRes['branch_name']){
                if($i!=0){
                    for($countRow;$gradeCount>$countRow;$countRow++)   {
                        $output.='<td style="text-align:center";>0</td>';
                    } 
                    $countRow=0;
                    $output.='</tr></table>
                    <br><br><br><br><br><br>';
                    // $output.='<table>
                    //         <tr style="text-align:center;font-weight:bold;">
                    //             <td>Controller of Examinations</td>
                    //             <td>Principal</td>
                    //             <td>University Nominee</td>
                    //         </tr>
                    //     </table>'; 
                    $obj_pdf->AddPage();
                    $obj_pdf->writeHTML($output); 
                    $output='<br><br><br><br><br>'; 

                    $sno=1; 
                    $j=0;  
                }
                $i=0;
                $dept=$gradeReportRes['branch_name'];
                $output.=$output2.'<br><br><table border="1" cellspacing="0" cellpadding="2">
                            <tr style="text-align:center";>
                                <td colspan="'.$span.'" ><b> Department Name :</b>'.$gradeReportRes["branch_name"].'</td>
                                <td colspan="'.$span.'"><b>Assessment : </b>'.$gradeReportRes["aName"].'</td>
                            </tr>
                            '.$output1;

                if($cid!=$gradeReportRes['cid']){

                    if($j!=0){
                        // for($row=$k;$row<count($gradeArray);$row++)
                        // $output.='<td>0</td>';  
                        for($countRow;$gradeCount>$countRow;$countRow++)   {
                            $output.='<td style="text-align:center";>0</td>';
                        } 
                        $countRow=0;
                        $output.='</tr>';    
                        $j=0;
                        $k=-1;
                    }
                       
                    $output.='<tr>
                                <td style="text-align:center";>'.$sno.'</td>
                                <td style="text-align:center";><b>'.$gradeReportRes["cid"]."</b></td>
                                <td><b>".$gradeReportRes["cName"].'</b></td>';
                    $cid=$gradeReportRes['cid'];
                    $sno++;
                }
                    $index=array_search($gradeReportRes['gid'],$gradeArray);
                    //echo $index;
                    for($temp=$k;$temp<$index-1;$temp++){
                        $output.='<td style="text-align:center;">0</td>';  
                        $countRow++;    
                    }
                    $output.='<td style="text-align:center;">'.$gradeReportRes["c"].'</td>';
                    $k=$index;
                    $j++;   
                    $countRow++;              
            }
            else{
                if($cid!=$gradeReportRes['cid']){
                    if($j!=0){
                        // $output.='<td>'.$k.'</td>';
                        // for($row=$k;$row<count($gradeArray);$row++)
                        // $output.='<td>0</td>';
                        // echo $countRow;
                        for($countRow;$gradeCount>$countRow;$countRow++)   {
                            $output.='<td style="text-align:center";>0</td>';
                        }
                        $countRow=0;
                        $output.='</tr>';    
                        $output.='<tr>
                                <td style="text-align:center";>'.$sno.'</td>
                                <td style="text-align:center";><b>'.$gradeReportRes["cid"]."</b></td>
                                <td><b>".$gradeReportRes["cName"].'</b></td>';
                        $j=0;
                        $k=-1;
                        $sno++;
                    }   
                    $cid=$gradeReportRes['cid'];
                }
                
                $index=array_search($gradeReportRes['gid'],$gradeArray);
                //echo $index;
                for($temp=$k;$temp<$index-1;$temp++)
		{
                    $output.='<td style="text-align:center;">0</td>';  
                    $countRow++;  
		}
	 
		$output.='<td style="text-align:center;">'.$gradeReportRes["c"].'</td>';
                $k=$index;
                    $j++;
                    $countRow++;  

	    }
	    
            $i++;   
	}
        for($countRow;$gradeCount>$countRow;$countRow++)   {
            $output.='<td style="text-align:center";>0</td>';
	}
       $output.='</tr>
            </table>
            <br><br><br><br><br><br>';
            // $output.='<table>
            //     <tr style="text-align:center;font-weight:bold;">
            //         <td>Controller of Examinations</td>
            //         <td>Principal</td>
            //         <td>University Nominee</td>
            //     </tr>
            // </table>'; 
    }
    $obj_pdf->AddPage();
    $obj_pdf->writeHTML($output); 
    $output='<br><br>';
    $obj_pdf->Output($ass, 'I');
    ob_end_clean();
    //echo $output;
?>
