<?php
include "../assets/db/config.php";
$response="<table class='table table-hover progress-table text-center'>
   <thead>
      <td>Degree - Branch</td>
      <td>Batch</td>
      <td>Assessment</td>
      <td>Action</td>
   </thead>
   <tbody>";
      
		
         if(is_dir($hallTicket)){
         	if($dh=opendir($hallTicket)){
				//$index=1;
         		while(($file=readdir($dh))!==false){
					if($file!='.' and $file!='..'){
         			$res=explode('_',$file);
					$dept=$res[0];
					$batch=$res[1];
					$ass=explode('.',$res[2])[0];
					$response.="<tr>
							<td style='text-align:left'>";
					$degreesql="select concat(programme_name,Concat('-',branch_name)) pb from branch b join programme p
								on b.programme_id=p.programme_id
								where branch_id='$dept'";
					$degreeexe=mysqli_query($conn,$degreesql);
					while($deptres=mysqli_fetch_array($degreeexe)){
						$response.=$deptres['pb']."</td><td>";
					}
					
					$batchsql="select BatchYear boy from batches where BatchCode='$batch'";
					$batchexe=mysqli_query($conn,$batchsql);
					while($batchres=mysqli_fetch_array($batchexe)){
						$response.=$batchres['boy']."</td><td>";
					}
					
					$asssql="select assessment_name an from assessment where assessment_id='$ass'";
					$assexe=mysqli_query($conn,$asssql);
					while($assres=mysqli_fetch_array($assexe)){
						$response.=$assres['an']."</td>";
					}					
					$response.="
							<td><a href='".$hallTicket.$file."'>Open</a></td>
							</tr>";
					}
         		}
         		closedir($dh);
         	}
         }
		 
         
   $response.="</tbody>
</table>";
echo $response;
?>