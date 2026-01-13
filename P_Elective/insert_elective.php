<?php  
 include "../assets/db/config.php";// Use connection variable as $conn
 $succ=0;
 $total=$_GET['total'];
 //echo $total;
// echo "";

 $count=$_GET['count'];
// echo $count;

 $query='insert into elective(regno,semno,subcode,eletype,batch,branch) values';
 for($i=1;$i<=$total;$i++){
	 for($j=1;$j<=$count;$j++){
		 $values='';
		if(isset($_GET['s_'.$i.'_'.$j]))
		{
		$values.='("'.trim($_GET['reg_'.$i]).'",'.trim($_GET['sem']).',"'.trim($_GET['s_'.$i.'_'.$j]).'","PE","'.trim($_GET['batch']).'","'.trim($_GET['dept']).'");';
		$sql=$query.$values;
	echo $sql;
		 $result = mysqli_query($conn, $sql);
			if(!empty($result)) 
				$succ++;
		}
	 }
 }
 

?>  
<span class="success">
<?php 
/*	if(isset($succ)) 
	{ 
		echo "<script type='text/javascript'>alert('".$succ." Records Updated.')</script>"; 
 }*/
?>
</span>
<?php 
//header("Refresh:0; url=index.php");
?>
 
					
