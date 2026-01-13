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
  $output .= '<input class="form-control"';       
	//$sql = "Select b.branch_id as bid,b.branch_name as bname from branch b,Course c where b.branch_id=c.BranchId and b.branch_id='".$RId."'";
      $sql= "SELECT current_sem as sem FROM batches WHERE BatchCode ='".$RId."'";
      
	  //echo $sql;     
      
      $result = mysqli_query($conn, $sql);  
      while($row = mysqli_fetch_array($result))  
      {  
           $output .= 'value="'.$row['sem'].'" readonly>';    
      }  
	  echo $output;
 }  
 ?>  
 
					