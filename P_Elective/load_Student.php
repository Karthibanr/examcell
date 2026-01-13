<?php  
include "../assets/db/config.php";// Use connection variable as $conn
$sublist=array();
$bid  =trim($_POST['batch_id']);
$dept= trim($_POST['dept']);
$numpe=trim($_POST['numpe']);
$sem=trim($_POST['sem']);
$output='';
$sql="select c.course_id co,c.course_name con,concat(c.course_id,concat('-',c.course_name)) as cn from branch_course bc join course c on c.course_id=bc.course_id where branch_id=$dept and semester_no in($sem) and batch_code=$bid and c.category like '%professional Elective%';";
$res=mysqli_query($conn,$sql);
$count=$res->num_rows;
if($count>=$numpe){
$output.='<tr><th scope="col">RegisterNo</th><th scope="col">Name</th>';
$head_index=1;
while($r=$res->fetch_assoc()){
$output.="<th scope='col'>".$r['cn']."<br>
			<input type='checkbox' name='sel_$head_index' id='sel_$head_index' class='sel''/>  Select All
			</th>";
array_push($sublist,$r['co']);
$head_index++;
}                                                                                              
$output.='</tr>';
if(isset($_POST['batch_id']) && isset($_POST['dept']) && isset($_POST['numpe']))  
 {  
 
	$sql1="select register_no r,concat(first_name,concat(' ',last_name)) as fn from student_details WHERE batch=$bid and branch_id=$dept and status='active';";
	$result = mysqli_query($conn, $sql1);  
  
	  $index=0;
      if ($result->num_rows > 0) {
	
	  while($row = $result->fetch_assoc()) {
			$index++;
           $output .=  '<tr align= "center"><td><input class="form-control" type="text" id=reg_'.$index.' name=reg_'.$index.' value=  '.$row['r'].' readonly=readonly ></td> <td> ' . $row['fn'].' </td>';
		   for($i=1;$i<=$count;$i++){
			   //Check Eletive Already Selected
			   $elsql="Select * from elective where regno='".$row['r']."' and subcode='".$sublist[$i-1]."' and semno='".$sem."' and eletype='PE';";
			   echo $elsql;
			   $elexe=mysqli_query($conn,$elsql);
			   if($elexe->num_rows!=0){
				   $output.='<td><input type="checkbox" class="sel_'.$i.'" id=s_'.$index.'_'.$i.' name=s_'.$index.'_'.$i.' value=  '.$sublist[$i-1].' checked disabled></td>';
			   }
			   else{
				   $output.='<td><input type="checkbox" class="sel_'.$i.'" id=s_'.$index.'_'.$i.' name=s_'.$index.'_'.$i.' value=  '.$sublist[$i-1].'></td>';
			   }
		   
		   }
		   
		   
		   $output.='</tr><br>';	   
		   
      }  
	  }
	  else{
	  $output .=  '<tr align= "center"><td><P style="color:red">No Students records found.</td>   </tr><br>';	   
	  }
       $output.= '<tr><td id="totalsum" align= "left">The total student is '.$index.'</td>';
	   $output.='<td><input type="hidden" value='.$index.' name="total" id="total"></td></tr>';
	   $output.='<td><input type="hidden" value='.$count.' name="count" id="count"></td></tr>';
	  
    }
}
else if($count==0)
{
	$output .=  '<tr align= "center"><td><P style="color:red">No Electives mapped for this batch students.</td></tr><br>';
}
else
{
	$output .=  '<tr align= "center"><td><P style="color:red">Number of Electives must be lesser than total number of electives in the semester</td></tr><br>';
}
echo $output;
 ?> 

 <script>
$(document).ready(function(){  
	$('.sel').click(function(){
	var src = $(this).attr('id');
			//alert(src);  
    if(this.checked) {
        $('.'+src).each(function() {
            this.checked = true;                        
        });
    } else {
        $('.'+src).each(function() {
            this.checked = false;                       
        });
    }

 });
 
  
});
// To disable check boxes in row wise
/*
 $(".sel_1").click(function(){
    var currentObj = $(this).attr('id');
	var numpe=document.getElementById('numpe').value;
		for(var i=1;i<=numpe;i++){
    $(this)
        .closest("tr")
        .find(".sel_2").attr("disabled","disabled");
    $(currentObj).removeAttr("disabled");
	alert(i);
		}
});*/
 </script>

					