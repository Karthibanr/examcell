<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];	$sem=$_POST['sem'];	$sub=$_POST['sub'];	$total=$_POST['total'];
	$ctype=trim($_POST['ctype']); $type=trim($_POST['typecourse']);
	if(stripos($type,'EMB')===FALSE)
		$ctype='';
	$message=''; $countInsert=$countUpdate=0; $columns=$_POST['columns'];
	$ciatcolcount=$_POST['ciatnumcolumn'];
	$colSplit = explode(",", $columns);
	$count = count($colSplit);
	for($i=1;$i<=$total;$i++){
		$reg=$_POST['reg_'.$i];
		$query='';
		$values='';
		if(checkExistingEntry($conn,$reg,$sub,$ass,$ctype)){
			// Update internal marks and att
			for ($j = 0; $j < $count; $j++) {
				if(!empty($_POST['v_'.$i.'_'.($j+1)]))
					$values.= $colSplit[$j]."=".$_POST['v_'.$i.'_'.($j+1)].",";
			}
			$values = substr($values, 0, -1);
			$query="update internal_assessment set " . $values ."
			 where assessment_id='".$ass."' and course_id='".$sub."' and register_no='".$reg."' and type='".$ctype."'";
			if(queryEXE($conn,$query)) $countUpdate++;
		}
		else{
			// Insert internal marks and att
					$col='';
					for($k=0;$k<$count;$k++){
						if(!empty($_POST['v_'.$i.'_'.($k+1)])){
							$col.=$colSplit[$k].",";
							$values.="'".$_POST['v_'.$i.'_'.($k+1)]."',";
						}
					}
					$col = substr($col, 0, -1);
					$values = substr($values, 0, -1);	
					$query="insert into internal_assessment(type,semester_no,register_no,course_id,".$col.",assessment_id) 
					values('".$ctype."','".$sem."','".$reg."','".$sub."',".$values.",$ass)";
					if(queryEXE($conn,$query)) $countInsert++;
		}
	}
	function queryEXE($conn,$query){
			 return mysqli_query($conn,$query);
	}
	function checkExistingEntry($conn,$reg,$sub,$ass,$ctype){
		$checksql="select * from internal_assessment
					where register_no=".$reg." and course_id='".$sub."' 
					and assessment_id=".$ass." and (type='".$ctype."' or type is null or type='');";
		$checkexe=mysqli_query($conn,$checksql);
		if($checkexe->num_rows>0){
			return true;
		}
		return false;
	}
$message = "Number of Records Updated: $countUpdate\nNumber of Records Inserted: $countInsert";

echo "<script>
alert(" . json_encode($message) . ");
window.location.href = 'index.php';
</script>";
exit;
?>