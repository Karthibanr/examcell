<?php  
	include "../assets/db/config.php";
	$batch=$_POST['batch'];
	$dept=$_POST['branch'];
	$sub=$_POST['sub'];
	$sem=$_POST['sem'];
	$ass=$_POST['ass'];
	$output='';
     $excelsql='SELECT distinct(fa.register_no) reg,fa.course_id cid,Total mark 
               FROM final_assessment fa 
               join student_details s 
               on fa.register_no=s.register_no 
               join branch_course bc 
               on s.batch=bc.batch_code 
               join course c 
               on c.course_id=bc.course_id 
               WHERE bc.branch_id=s.branch_id and s.branch_id="'.$dept.'" 
               and fa.course_id="'.$sub.'" and bc.semester_no in ('.$sem.') 
               and status="active" and assessment_id='.$ass.' and s.batch='.$batch.' 
               and fa.result="pass"; ';
     $excelexe=mysqli_query($conn,$excelsql);
     $output.='<table border="1">
               <tr>
                    <th>Register Number</th>
                    <th>Course Code</th>
                    <th>Mark</th>
               </tr>';
     while($excelres=mysqli_fetch_array($excelexe))
     {
          $output.='<tr>
                         <td>'.$excelres["reg"].'</td>
                         <td>'.$excelres["cid"].'</td>
                         <td>'.$excelres["mark"].'</td>
                    </tr>';
     }
     $output.='</table>';
     header("Content-type:   application/vnd.ms-excel; charset=utf-8");
     header("Content-Disposition: attachment; filename=RG_".$dept."_".$batch."_".$sub."_".$sem."_".$ass.".xls");  
     echo $output;
?>  
 
					