<?php  
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	$batch=$_POST['batch'];
	$toc=$_POST['toc'];
	$where='';
	$allToc=explode(',',$toc);
	$filename = 'ResultPreview_'.$batch.'_'.$ass.'.csv';
	$f = fopen($filename, 'w');

	if ($f === false) {
	die('Error opening the file ' . $filename);
	}	
	if(count($allToc)==1){
		$where="c.type_of_course like '%".$toc."%'";
	}
	else{
		$i=1;
		foreach($allToc as $t){
			if($i==1){
				$where.="(c.type_of_course like '%".$t."%' or ";
			}
			else if($i==count($allToc)){
				$where.="c.type_of_course like '%".$t."%')";
			}
			else{
				$where.="c.type_of_course like '%".$t."%' or ";
			}	
			$i++;
		}
	}
	$output='';
	$excelsql="select sd.register_no reg, sd.nregister_no nreg_Num,
		  		c.course_id cid,c.course_name cname,
				concat(p.programme_name,concat(' ',branch_name)) bn,
					fa.final_internal inte,fa.external_outof80 ext80,total tot,
					c.type_of_course toc,
					result res,ba.batchyear bname,assessment_name aname
				from student_details sd
				join final_assessment fa
				on fa.register_no=sd.register_no
				join course c
				on c.course_id=fa.course_id
				join branch b
				on b.branch_id=sd.branch_id
				join programme p
				on p.programme_id=b.programme_id
				join batches ba
				on ba.batchcode=sd.batch
				join assessment assess
				on assess.assessment_id=fa.assessment_id
				where sd.batch=".$batch." and fa.assessment_id=".$ass."
				and ".$where.";";
				
	$excelexe=mysqli_query($conn,$excelsql);
	$header = ['Register Number','Course ID','Course Name','Degree-Branch', 'Internal', 'External', 'Total','Type of Course','Result','Batch', 'Assessment'];
	fputcsv($f, $header);
	while($data=mysqli_fetch_row($excelexe)){
		array_shift($data);
		fputcsv($f, $data);
	 } 
	      
/*	$excelexe=mysqli_query($conn,$excelsql);
    	$output.='<table border="1">
               <tr>
                    <th>Register Number</th>
					<th>Department</th>
                    <th>Course ID</th>
					<th>Course Name</th>
					<th>Type of Course</th>
					<th>Internal</th>
					<th>External</th>
					<th>Total</th>
					<th>RESULT</th>
					</tr>';
	$bname=$aname="";		
     while($excelres=mysqli_fetch_array($excelexe))
     {
		 $aname=$excelres["aname"];
		 $bname=$excelres["bname"];
          $output.='<tr>
                         <td>'.$excelres["nreg_Num"].'</td>
			 <td>'.$excelres["bn"].'</td>
                         <td>'.$excelres["cid"].'</td>
			 <td>'.$excelres["cname"].'</td>
			 <td>'.$excelres["toc"].'</td>
                         <td>'.$excelres["inte"].'</td>
			 <td>'.$excelres["ext80"].'</td>
			 <td>'.$excelres["tot"].'</td>
			 <td>'.$excelres["res"].'</td>
						 
						 
                    </tr>';
     }
     $output.='</table>';
    	*/
     //$fName = "Result_".$aname."_".$bname.".xls";
     //header('Content-type:   application/vnd.ms-excel; charset=utf-8');
     //header('Content-Disposition: attachment; filename = "'.$filename.'" ');  
     //echo $output;
     
     fclose($f);
     header('Content-Type: application/pdf');
     header('Content-Disposition: attachment; filename="'.$filename.'"');
     readfile($filename);
     
?>  					
