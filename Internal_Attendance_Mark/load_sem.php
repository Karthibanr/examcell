<?php  
 //load_data.php  
  
 include "../assets/db/config.php";
 //$conn = mysqli_connect("localhost", "root", "", "zzz"); 

$RId  =$_POST['Reg_id'];
$RId=trim($RId);

//echo $sem;
 $output="";
 if(isset($_POST['Reg_id']))  
 {  
  $output .= '<select class="form-control" name="select2" id="select2" required >
					
	<option selected disabled hidden>Select Semester</option>
					';

       // $sql="SELECT t.PAPER_TITLE as title FROM tbl_uploads t,paper_status p WHERE t.id=p.id and p.Paper_id='".$_POST["paper_id"]."'";
	//$sql = "Select b.branch_id as bid,b.branch_name as bname from branch b,Course c where b.branch_id=c.BranchId and b.branch_id='".$RId."'";
      $sql= "SELECT current_sem as sem FROM batches WHERE BatchCode ='".$RId."'";
      
	  echo $sql;     
      
      $result = mysqli_query($conn, $sql);  
      while($row = mysqli_fetch_array($result))  
      {  
			
			//$response[] = array("value"=>$row['title'],"label"=>$row['id']);
           $output .= '<option value="'.$row['sem'].'">'.$row['sem'].'</option>';  
		   
      }  
       $output.= '</select>';
	  echo $output;
 }  
 ?>  
 
					
