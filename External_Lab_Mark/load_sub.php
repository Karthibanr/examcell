<?php  
include "../assets/db/config.php";// Use connection variable as $conn
$RId  =$_POST['Reg_id'];
$RId=trim($RId);
$dept= $_POST['dept'];
$dept=trim($dept);
$ass=$_POST['ass'];
$ass=trim($ass);
//echo $sem;
 $output="";
 if(isset($_POST['Reg_id']))  
 {  
  $output .= '<select class="form-control" name="select2" id="select2" required >
					
					<option>Select Subject</option>
					';
	$sql = "SELECT distinct(c.course_id) as bid,course_name as bname 
			FROM exam_registration er
			join course c
			on er.course_id=c.course_id
			join branch_course bc 
			on c.course_id = bc.course_id 
			where bc.batch_code ='".$RId."' and 
			branch_id = '".$dept."'  and 
			er.assessment_id='$ass' and
			c.type_of_course not like '%theory%'";
      $result = mysqli_query($conn, $sql);  
      while($row = mysqli_fetch_array($result))  
      {  
           $output .= '<option value="'.$row['bid'].'">'.$row['bid'].'-'.$row['bname'].'</option>';  
		   
      } 

	  echo $output;
 }  
 ?>  
 
					