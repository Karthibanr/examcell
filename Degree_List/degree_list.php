<?php
	include "../assets/db/config.php";
	$ass=$_POST['ass'];
	//Degree Eligible List
	$output='';
	$atpt='';
	$output.='<h3 align="center">Degree Eligible List</h3>';
	$output.='<table id="subCount" class="table table-hover progress-table text-center">
				<tr>
                    <th>SL.No</th>
                    <th>Register No.</th>
                    <th>Name of the Candidate</th>
                    <th>Degree</th>
                    <th>Branch</th>
                    <th>CGPA</th>
                    <th>Attempt</th>
                    <th>Classification</th>
                    <th>Gender</th>
                    <th>Aadhar</th>
                    <th>Regulation</th>
                    <th>DOB</th>
                    <th>Photo</th>
                </tr>';
	$sno=1;
	$degreesql="select distinct (register_no) regno,
		upper(concat(first_name,concat(' ',last_name))) fn,
		concat(p.programme_name,concat('-',b.branch_name)) pb,
		sd.gender g,sd.aadhaar_no ano,
		right(r.regulation_name,4) regul,
		r.regulation_id rid,sd.branch_id,sd.batch,
		sd.dob, sd.photo
		from student_details sd
		join regulation r
		on r.regulation_id=sd.regulation_id
		join branch b
		on b.branch_id=sd.branch_id
		join programme p
		on p.programme_id=b.programme_id
		where register_no in 
		(
			SELECT register_no FROM `student_details` 
			where status like '%passed%'
			and register_no not in 
				(
					select distinct(register_no) 
					from final_assessment where register_no in 
						(SELECT register_no FROM `student_details` where status like '%passed%')
				)
		)
		and status like '%passed%' 
		order by register_no;";
	//$output.=$degreesql;

	$degreeexe=mysqli_query($conn,$degreesql);
	while($degreeres = mysqli_fetch_array($degreeexe))
		{
			$conssql='select register_no from consolidated c
						join assessment a
						on a.assessment_id = c.assessment_id
						where register_no="'.$degreeres["regno"].'" 
						group by register_no
						having max(assessment_order)=
						(select assessment_order from assessment 
						where assessment_id='.$ass.');';
			//echo $conssql;
			$consqlexe=mysqli_query($conn,$conssql);
			if(mysqli_num_rows($consqlexe)>0)
			{
			$batcharray = array();
			$regarray= array();
			array_push($batcharray,$degreeres["batch"]);
			array_push($regarray,$degreeres["regno"]);

			$rid=$degreeres["rid"];
			$regnum=$degreeres["regno"];
			$output.='<tr><td>'.$sno.'</td>';
			$output.='<td>'.$regnum.'</td>';
			$output.='<td>'.$degreeres["fn"].'</td>';
			list($degree, $branch) = explode('-', $degreeres["pb"], 2);
            $output.='<td>'.$degree.'</td>';
            $output.='<td>'.$branch.'</td>';

			// Get the batch and old_regNum for debarred students 
			$debarBatchsql='SELECT batch,register_no nreg FROM student_details
			where Old_New_regno = "'.$degreeres["regno"].'" 
			and status like "%debarred%";';
			//$output.=$debarBatchsql;
			$debarBatchexe=mysqli_query($conn,$debarBatchsql);
			if(mysqli_num_rows($debarBatchexe)>0)
			{
				while($debarBatchres=mysqli_fetch_array($debarBatchexe))
				{
					array_push($regarray,$debarBatchres["nreg"]);
					array_push($batcharray,$debarBatchres["batch"]);

				}

			}
			
			
			$atptsql="SELECT c.course_id,count(c.register_no)
						FROM consolidated c 
						where c.register_no ='".$degreeres["regno"]."'
						group by course_id
						having count(register_no)>1;";
				$atptexe=mysqli_query($conn,$atptsql);
				
				if(mysqli_num_rows($atptexe)>0)
				{
					$atpt="YES";
				}
				else{
						$atpt="NO";
					}
			
			//Calculating CGPA and attempt(No history or Not)
			$atptcgpasql="SELECT distinct c.register_no, 
						sum(g.grade_value),sum(co.credits),
						sum(co.credits* g.grade_value)/sum(co.credits) cgpa
						FROM `consolidated` c 
						join course co 
						on co.course_id=c.course_id 
						join grade g 
						on g.grade_id=c.grade_id
						join branch_course bc
						on c.course_id=bc.course_id
						where c.register_no in (".implode(',',$regarray).")
						and g.grade_value!=0 and bc.branch_id='".$degreeres['branch_id']."'
						and bc.batch_code in (".implode(',',$batcharray).") GROUP BY c.register_no ;";
			//$output.= $atptcgpasql;
//echo $atptcgpasql;
			$atptcgpaexe=mysqli_query($conn,$atptcgpasql);
//echo $atptcgpaexe;
			while($atptcgpares=mysqli_fetch_array($atptcgpaexe))
			{
				$cgpa=$atptcgpares["cgpa"];
				//$atpt=$atptcgpares["attempt"];
				// Classification of CGPA
				if(is_null($cgpa)!=1)
				{
				$cgpa=round($cgpa,2);
				
					$asscount="select count(distinct assessment_id) caid
									from consolidated
									where register_no='".$degreeres['regno']."'
									group by register_no";
					$assexe=mysqli_query($conn,$asscount);
					$assres=mysqli_fetch_row($assexe);
				
				
				// Class Classification based on regulation,attempt and CGPA
				$cgpasql="select upper(deg_classification) from degree_classification
									where regulation_id=$rid and attempts='$atpt' 
									and no_of_assId >=$assres[0]   
									and min_cgpa <= '$cgpa' and max_cgpa >'$cgpa'";
									
				$cgpaexe=mysqli_query($conn,$cgpasql);
				$output.='<td>'.$cgpa.'</td>';
				$output.='<td>'.$atpt.'</td>';
				if(mysqli_num_rows($cgpaexe)>0)
					{
						$cgparestemp=mysqli_fetch_row($cgpaexe);
						$cgpares=$cgparestemp[0];
					}
					else{
						$cgpares='SECOND CLASS';
					}
				$output.='<td>'.$cgpares.'</td>';
				}
				else{
				$output.='<td></td>';
				$output.='<td></td>';
				$output.='<td></td>';
				}
			}
			
			
			$output.='<td>'.$degreeres["g"].'</td>';
			$output.='<td>'.$degreeres["ano"].'</td>';
			$output.='<td>'.$degreeres["regul"].'</td>';
			// Format DOB as DD-MM-YYYY
            $dob = date('d-m-Y', strtotime($degreeres["dob"]));
            $output.='<td>'.$dob.'</td>';
            // Show photo as filename
  			$output.='<td><img src="../Photos/'.$degreeres["photo"].'" width="50"></td>';
            $output.='</tr>';
			$sno++;
		}
		}
	$output.='</table>';
	echo $output;
?>
