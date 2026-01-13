<?php  
 include "../assets/db/config.php";

 $sub  =trim($_POST['sub']);
 $output="";
 if(isset($_POST['sub']))  
 {  
  $output .= '<select class="form-control" name="ctype" id="ctype" required >
				<option selected disabled hidden>Select Type of Course</option>';
  $checksubsql='select upper(type_of_course) toc from course 
			where course_id="'.$sub.'"';
  //echo $checksubsql;
  $toc="";
  $checksubexe=mysqli_query($conn,$checksubsql);
  while($checksubres=mysqli_fetch_array($checksubexe))
  {
	  $toc=trim($checksubres["toc"]);
	  if(strpos($toc, 'EMB')!==FALSE){
		   $output .= '<option value="THEORY">THEORY</option>
			  <option value="PRACTICAL">PRACTICAL</option>';  
	  }
	  else
	  {
		  $output .= '<option value="'.$toc.'">
		  '.$toc.'</option>';  
	  }
  }
  $output.= '</select>';
  $output.='<input type="text" name="typecourse" id="typecourse" value="'.$toc.'" hidden>';
  echo $output;
 }  
 ?>  
 
					