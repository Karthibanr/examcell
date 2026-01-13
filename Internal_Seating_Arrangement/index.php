<?php 
   include "../assets/db/config.php";
   session_start();
   if(!isset($_SESSION["name"]))
   {
   	header("Location:../Login/login.html");
   }
   if ($conn->connect_error){
   		die("Connection failed: " . $conn->connect_error);
   }
   ?>
<!doctype html>
<html class="no-js" lang="en">
   <head>
      <?php include "../php/CSS.php";?>
   </head>
   <body>
   <div id="preloader">
        <div class="loader"></div>
    </div>
   
      <div class="page-container">
<?php include "../php/Menu.php";?> 
         <div class="main-content">
            <?php include "../assets/master/Header.php";?>
            <div class="page-title-area">
               <div class="row align-items-center">
                  <div class="col-sm-6">
                     <ul class="breadcrumbs pull-left">
					 
                        <li><a href="../index.php?id=1"><h5>Home</h5></a></li>
                        <li><span><h5>Internal - Seating Arrangement</h5></span></li>
						
                     </ul>
					 
                  </div>
				  <div class="col-sm-6">
				      <ul class="breadcrumbs pull-right">
                     <p style="text-align:right"><h5><?php echo "<b>Logged in as </b>". $_SESSION["role"]; ?></h5></p>
                  </ul>
				  </div>
               </div>
            </div>
			<div class="main-content-inner">
                <div class="row">
                    <div class="col-12 mt-5">
                        <div class="card">
							<div class="card-body">
								<h4 class="header-title">Internal - Seating Arrangement</h4>
								<form action="Internal_Seating_PDF.php" method="GET" target="_blank">
                                <table class="table table-hover progress-table text-center" style="width:100%">
                                            <thead class="text-uppercase">
											<tr align= "center">
												<th style="width:15%">Batch</th>
												<th style="width:40%">Branch</th>
												<th style="width:8%">Student Count</th>
												<th style="width:27%">Select Halls</th>
												<th style="width:10%">Selected Capacity</th>
											</thead>
											</tr>
											<?php
												$output='';
   $sno=1;
   $index=0;
												$batchsql='SELECT BatchYear Byear,BatchCode bc FROM batches';
												$batchexe=mysqli_query($conn,$batchsql);
												$batchCount=mysqli_num_rows($batchexe);
                                                $branchCount=0;
												while($batchres=mysqli_fetch_array($batchexe))
												{
                                                    $batchActive=0;
													$output.='<tr>';
                                                    $batch=$batchres["Byear"];
													$bCode=$batchres["bc"];
                                                    $studCountBatchsql='select count(register_no) creg from student_details 
						    where batch='.$bCode.' and status like "%Active%";';
                                                    $studCountBatchexe=mysqli_query($conn,$studCountBatchsql);
                                                    $studCountBatch=mysqli_fetch_row($studCountBatchexe)[0];
                                                  //  if($studCountBatch>0)
						   // {
                                                        $batchActive++;
						    if($studCountBatch==0)
							    $output.='<td style="visibility: hidden;"></td>';
						    else{	    
						    $output.='<td>';
                                                        $output.='<input type="checkbox" id="bat_'.$bCode.'_'.$sno.'" name="bat_'.$bCode.'_'.$sno.'" value="'.$studCountBatch.'" class="bat_'.$sno.'" class="form-check-input" onchange="studCount(this)">';
                                                        $output.='<label for="bat_'.$bCode.'_'.$sno.'">'.$batch.' ('.$studCountBatch.')'.'</label>';
                                                        //$output.='<label for="'.$bCode.'">'.$batch.'</label>';
							$output.='</td>';
						    }
                                                        $branchsql='select distinct programme_name pn,branch_name b,br.branch_id bid
                                                                    from branch br
                                                                    join student_details s
                                                                    on s.branch_id=br.branch_id
                                                                    join  programme p
                                                                    on p.programme_id=br.programme_id
                                                                    where s.batch='.$batchres["bc"].';';
                                                        $branchexe=mysqli_query($conn,$branchsql);
                                                        $output.='<td align="left">';
                                                        while($branchres=mysqli_fetch_array($branchexe))
                                                        {
                                                            $branchCount++;
                                                            $studCountsql='select count(register_no) creg from student_details 
							    		   where batch='.$bCode.' and status like "%Active%" 
									   and branch_id="'.$branchres["bid"].'";';
                                                            $studCountexe=mysqli_query($conn,$studCountsql);
                                                            $studCount=mysqli_fetch_row($studCountexe)[0];
                                                            if($studCount>0)
                                                            {
                                                                $progBranch = $branchres['pn'].' - '.strtoupper($branchres['b']);
                                                                $output.='<input type="checkbox" id="bid_'.$branchres["bid"].'_'.$sno.'" name="bid_'.$branchres["bid"].'_'.$sno.'" class="bid_'.$sno.'" value="'.$studCount.'" class="form-check-input" onchange="studCount(this)">';
                                                                $output.='<label for="bid_'.$branchres["bid"].'_'.$sno.'">'.$progBranch.' ('.$studCount.')'.'</label>';
                                                                //$output.='<label for="'.$branchres["bid"].'">'.$progBranch.'</label>';
                                                                $output.='<br>';
                                                            }
                                                        }
                                                        $output.='</td>';
                                                        if($sno==1)
                                                        {
                                                            $output.='<td rowspan='.$batchCount.'><input type="text" id="stc" name="stc" value="0" class="form-control" readonly></td>';
                                                            $selhalls="select HallName hn,seatCapacity sc,row,col from hall";
                                                            $hallsexe=mysqli_query($conn,$selhalls);
                                                            $index=0;
                                                            $output.='<td rowspan='.$batchCount.'>';
                                                            while($hallres=mysqli_fetch_array($hallsexe)){
                                                                $index++;
                                                                $output.="<div style='display:flex'><input class='form-control' name='hallNum_".$index."' id='hallNum_".$index."' value='".$hallres['hn']."' style='width:25%' readonly />";
                                                                $output.='<input style="width:20%" type="checkbox" class="form-control" id="s_'.$index.'" name="s_'.$index.'" onchange="studHallCount(this)" value='.$hallres['sc'].'>';		
                                                                $output.=$hallres['sc']."</div>";
                                                            }
                                                            $output.="</td>
                                                            <td rowspan='.$batchCount.'>
                                                            <input class='form-control' name='selectCap' id='selectCap' value='0' readonly />
                                                            </td>
                                                            </tr>";    
                                                        }
                                               // }
							$output.='</tr>';
                                                    $sno++;
                                                    
												}
                                                $output.='<input type="hidden" class="form-control" id="totBatches" name="totBatches" value="'.$batchCount.'">';
                                                $output.='<input type="hidden" class="form-control" id="totBranches" name="totBranches" value="'.$branchCount.'">';
                                                $output.='<input type="hidden" class="form-control" id="totHalls" name="totHalls" value="'.$index.'">';
												echo $output;		
                                                ?>
												
											</table>
										<button class="btn btn-primary" name="submit" id="submit">Download</button>			
										</form>
								
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			</div>
			<?php include "../assets/master/Footer.php";?>
        </div>
    <script src="../assets/js/vendor/jquery-2.2.4.min.js"></script>

    <?php include "../php/Scripts.php";?>
   </body>
   <script type="text/javascript" src="Internal_Seating.js" ></script>
</html>
