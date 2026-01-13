<?php  
 include "../assets/db/config.php";
$RId  =trim($_POST['Reg_id']);
$dept= trim($_POST['dept']);
$sem=trim($_POST['sem']);
$output="";
 if(isset($_POST['Reg_id']))  
 {  
  $output .= '<select class="form-control" name="select2" id="select2" required >
               <option>Select Subject</option>';
	$sql = "SELECT c.course_id as bid,course_name as bname FROM course c , 
               branch_course bc where c.course_id = bc.course_id and 
               bc.batch_code ='".$RId."' and branch_id = '".$dept."'  
               and semester_no in(".$sem.") and category not like '%elective%'";
     $output.=$sql;
      $result = mysqli_query($conn, $sql);  
      while($row = mysqli_fetch_array($result))  
      {  
           $output .= '<option value="'.$row['bid'].'">'.$row['bname'].'</option>';  
      } 
	$sql = "SELECT distinct(c.course_id) as bid,course_name as bname FROM course c , 
               elective bc where c.course_id = bc.subcode and bc.batch ='".$RId."' 
               and bc.branch = '".$dept."'  and semno in(".$sem.")";  
	$result = mysqli_query($conn, $sql); 
	 while($row = mysqli_fetch_array($result))  
      {  
           $output .= '<option value="'.$row['bid'].'">'.$row['bname'].'</option>';  
      }
       $output.= '</select>';
       echo $output;
     }  
 ?>  
 
					