<?php  
 //load_data.php  
  
 include "../assets/db/config.php";
 //$conn = mysqli_connect("localhost", "root", "", "zzz"); 

$RId  =$_POST['Reg_id'];
$RId=trim($RId);
$dept= $_POST['dept'];
$dept=trim($dept);
$sem=$_POST['sem'];
$sem=trim($sem);
//echo $sem;
 $output="";
 if(isset($_POST['Reg_id']))  
 {  
  $output .= '<select class="form-control" name="select2" id="select2" required >
					
					<option>Select Subject</option>
					';

       // $sql="SELECT t.PAPER_TITLE as title FROM tbl_uploads t,paper_status p WHERE t.id=p.id and p.Paper_id='".$_POST["paper_id"]."'";
	//$sql = "Select b.branch_id as bid,b.branch_name as bname from branch b,Course c where b.branch_id=c.BranchId and b.branch_id='".$RId."'";
	$sql = "SELECT c.course_id as bid,course_name as bname FROM course c , branch_course bc where c.course_id = bc.course_id and bc.batch_code ='".$RId."' and branch_id = '".$dept."'  and semester_no in(".$sem.") and category not like '%elective%'";
     // $sql= "SELECT course_id as bid ,course_name as bname FROM course WHERE regulation_id='".$RId."' and BranchId='".$dept."' and Semester=".$sem."";
      
	  //echo $sql;     
      
      $result = mysqli_query($conn, $sql);  
      while($row = mysqli_fetch_array($result))  
      {  
			
			//$response[] = array("value"=>$row['title'],"label"=>$row['id']);
           $output .= '<option value="'.$row['bid'].'">'.$row['bname'].'</option>';  
		   
      } 
	$sql = "SELECT distinct(c.course_id) as bid,course_name as bname FROM course c , elective bc where c.course_id = bc.subcode and bc.batch ='".$RId."' and bc.branch = '".$dept."'  and semno in(".$sem.")";  
	$result = mysqli_query($conn, $sql); 
	 while($row = mysqli_fetch_array($result))  
      {  
			
			//$response[] = array("value"=>$row['title'],"label"=>$row['id']);
           $output .= '<option value="'.$row['bid'].'">'.$row['bname'].'</option>';  
		   
      }
       $output.= '</select>';
	  echo $output;
 }  
 ?>  
 
					