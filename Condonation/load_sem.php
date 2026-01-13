<?php  
include "../assets/db/config.php";
$RId  =$_POST['Reg_id'];
$RId=trim($RId);
$output="";
 if(isset($_POST['Reg_id']))  
 {  
  $output .= '<select class="form-control" name="select2" id="select2" required >
					
					<option>Select Semester</option>
					';
$sql= "SELECT current_sem as sem FROM batches WHERE BatchCode ='".$RId."'";
   $result = mysqli_query($conn, $sql);  
      while($row = mysqli_fetch_array($result))  
      {  
			
			$output .= '<option value="'.$row['sem'].'">'.$row['sem'].'</option>';  
		   
      }  
       $output.= '</select>';
	  echo $output;
 }  
 ?>  
 
					