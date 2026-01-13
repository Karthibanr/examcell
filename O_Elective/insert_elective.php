<?php  
 include "../assets/db/config.php";// Use connection variable as $conn
 $succ=0;
 $total=$_POST['total'];
 $count=$_POST['count'];
 $query='insert into elective(regno,semno,subcode,eletype,batch,branch) values';
 for($i=1;$i<=$total;$i++){
	 for($j=1;$j<=$count;$j++){
		 $values='';
		if(isset($_POST['s_'.$i.'_'.$j]))
		{
		$values.='("'.trim($_POST['reg_'.$i]).'",'.trim($_POST['sem']).',"'.trim($_POST['s_'.$i.'_'.$j]).'","OE","'.trim($_POST['batch']).'","'.trim($_POST['branch']).'");';
		$sql=$query.$values;
		 $result = mysqli_query($conn, $sql);
		 //echo $sql;
			if(!empty($result)) 
				$succ++;
		}
	 }
 }


?>  
 <span class="success"><?php if(isset($succ)) { echo "<script type='text/javascript'>alert('".$succ." Records Updated.')</script>"; }?></span>
<?php 
header("Refresh:0; url=index.php");

 
					