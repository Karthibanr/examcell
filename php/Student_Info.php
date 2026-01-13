<?php
	include "../assets/db/config.php"; // Use connection variable as $conn
	session_start();
    if(!isset($_SESSION["name"])){
   	header("Location:../Login/login.html");
    }
	$check="";
	$where="";
	$batch=$_POST['batch_id'];
	$rid=$_POST['rid'];
	$branch=$_POST['branch_id'];
	$status=$_POST['status'];
		if (stripos($status, 'select')===false) {
		if($check==""){
			$check.=" s.status='".$status."'";
		}
		else
		{
			$check.=" and s.status='".$status."'";
		}
	}
	if (stripos($batch, 'select')===false) {
		if($check==""){
			$check.=" s.batch=".$batch;
		}
		else
		{
			$check.=" and s.batch=".$batch;
		}
	}
	if (stripos($rid, 'select')===false) {
		if($check==""){
			$check.=" s.regulation_id=".$rid;
		}
		else
		{
			$check.=" and s.regulation_id=".$rid;
		}
	}
	if (stripos($branch, 'select')===false) {
		if($check==""){
			$check.=" s.branch_id=".$branch;
		}
		else
		{
			$check.=" and s.branch_id=".$branch;
		}
	}
	if($check==""){
		$where.=" where 1";
	}
	else{
		$where.=" where".$check;
	}
	$stuinfosql = "SELECT distinct register_no,photo,
						concat(p.programme_name,concat(' ',b.branch_name)) as dept,
					upper(concat(first_name,concat(' ',last_name))) fn,
					dob,gender,ba.BatchYear batch,s.batch b,
					entry,r.regulation_name rn,s.regulation_id rid,
					status 
					FROM student_details s
					join branch b
					on b.branch_id=s.branch_id
					join batches ba
					on ba.BatchCode=s.batch
					join regulation r
					on r.regulation_id=s.regulation_id
					join programme p
					on p.programme_id=b.programme_id".$where."
					order by register_no;";
	//echo $stuinfosql;
	$result = mysqli_query($conn, $stuinfosql);
	$index = 1;
	$response='';
									   $response.='<table id="dataTable2" class="text-center" width="100%">
									  <thead class="text-capitalize">
										 <tr>
											<th width="1%">S.no</th>
											<th width="8%">Register_no</th>
											<th width="15%">Full Name</th>
											<th width="30%">Degree</th>
											<th width="5%">Regulation</th>
											<th width="5%">Batch</th>
											<th width="10%">L / R</th>
											<th width="5%">Status</th>
											<th width="10%">Photo</th>
											<th>Action</th>
										 </tr>
									  </thead>
									  <tbody>';
										 
									  
	if ($result->num_rows > 0)
	{
		while ($row = $result->fetch_assoc())
		{
			$response.= "<tr>
					<td> " . $index . "</td>
					<td id=reg_" . $index . "> " . $row['register_no'] . "</td>
					<td align='left'> " . $row['fn'] . "</td> 
					<td align='left'> " . $row['dept'] . "</td> 
					<td>
						<input id='regulation_".$index."' value='".$row['rid']."' hidden/> 
						" . $row['rn'] . "
					</td> 
					<td>
						<input id='batch_".$index."' value='".$row['b']."' hidden/> 
						" . $row['batch'] . "
					</td>
					<td> " . $row['entry'] . "</td> 
					<td> " . $row['status'] . "</td> 
					<td>
						<img src='../Photos/".$row['photo']."' alt='PHOTO' width='40%' height='40%'> 
						
					</td>
					<td>
						<ul class='d-flex justify-content-center'>
							<li class='mr-3'>
								<a href='#' class='icon-container manage' id='ed_" . $index ."'data-toggle='tooltip'  title='Click here to Edit'>
									<i class='ti-pencil'></i>
								</a>
							</li>
							<li>
								<a href='#' class='icon-container manage' id='del_" . $index . "'data-toggle='tooltip'  title='Click here to Delete'>
									<i class='ti-trash'></i>
								</a>
							</li>
						</ul>
					</td>
				</tr>";
			$index++;
		}
	}
	$conn->close();
	$response.='</tbody>
				</table>
				<script type="text/javascript" src="Student_Details.js" ></script>';
				 include "../php/Scripts.php";
	echo $response;
	
?>