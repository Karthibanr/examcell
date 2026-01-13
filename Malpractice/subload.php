<?php
include "../assets/db/config.php";
$ass=$_POST['ass'];
$temp=$_POST['reno'];
$regno=explode('-',$temp)[0];
$sub=explode('-',$temp)[1];
$output='';
$subsql="select register_no regno,course_id cid, mark
			from dummy_number 
			where assessment_id='$ass' and register_no='$regno';";
			//echo $subsql;
	$subexe=mysqli_query($conn,$subsql);
	if($subexe->num_rows!=0)
	{
		$count=$subexe->num_rows;
		$output.='<table class="table progress-table text-center">
					<tr>
						<th>Register Number</th>
						<th>Subject Code</th>
						<th>Mark Out of 100</th>
					</tr>';
				$i=1;
		while($subres=mysqli_fetch_array($subexe))
		{
			if($i==1){
			$output.='<tr>';
			$output.='<td rowspan="'.$count.'" style="vertical-align : middle"><input class="form-control" value="'.$subres["regno"].'" disabled/></td>';
			if($sub!=$subres["cid"])
			{
			$output.='<td><input class="form-control" id="c_'.$i.'" name="c_'.$i.'" value="'.$subres["cid"].'" readonly /> </td>';
			}
			else
			{
				$output.='<td><input class="form-control" style="color:red" id="c_'.$i.'" name="c_'.$i.'" value="'.$subres["cid"].'" readonly /> </td>';
			}
			$output.='<td><input class="form-control" id="m_'.$i.'" name="m_'.$i.'" value="'.$subres["mark"].'"  /></td>';
			$output.='</tr>';
			
			}
			else
			{
				$output.='<tr>';
				if($sub!=$subres["cid"])
			{
			$output.='<td><input class="form-control" id="c_'.$i.'" name="c_'.$i.'" value="'.$subres["cid"].'" readonly /> </td>';
			}
			else
			{
				$output.='<td><input class="form-control" style="color:red" id="c_'.$i.'" name="c_'.$i.'" value="'.$subres["cid"].'" readonly /> </td>';
			}
			$output.='<td><input class="form-control" id="m_'.$i.'" name="m_'.$i.'" value="'.$subres["mark"].'"  /></td>';
			$output.='</tr>';
			}
			$i++;
		}
		$output.='</table>';
	}
	else
	{
		$output.='<p style="color:red;" align="center"> Final Marks are not Yet Generated</p>';
	}
	echo $output;
	
?>