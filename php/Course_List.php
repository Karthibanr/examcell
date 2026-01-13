<?php
	include "../assets/db/config.php";
	$sql = "SELECT distinct category sc,course_id ci,course_name cn,
			r.regulation_name as re,credits as c,
			type_of_course as toc,mode_of_course as moc 
			FROM course b 
			join regulation r 
			on r.regulation_id=b.regulation_id";
	$result = $conn->query($sql);
	$index = 0;
	$response='';
	if ($result->num_rows > 0)
	{
		while ($row = $result->fetch_assoc())
		{
			$response.="<tr>
					<td> " . $row['re'] . "</td>" . " 
					<td id=td_" . $index . "> " . $row['ci'] . "</td> 
					<td align='left'> " . $row['cn'] . "</td>
					<td> " . $row['sc'] . "</td>
					<td> " . $row['c'] . "</td>
					<td> " . $row['toc'] . "</td>
					<td> " . $row['moc'] . "</td> 
					<td>
						<ul class='d-flex justify-content-center'>
							<li class='mr-3'><a href='#' class='icon-container manage' id=ed_" . $index . "><i class='ti-pencil'></i></a></li>
							<li>
								<a href='#' class='icon-container manage' id=del_" . $index . ">
									<i class='ti-trash'></i>
								</a>
							</li>
						</ul>
					</td>
				</tr>";
			$index++;
		}
	}
	echo $response;
?>
