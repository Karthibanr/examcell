<?php
include "../assets/db/config.php";// Use connection variable as $conn
?>
<h4 class="header-title">Exam Attendance Download</h4>
								<form action="Direct.php" method="GET" target="_blank">
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
					
																	echo '<select class="form-control" name="assd" id="assd" required >
																	<option>Select Assessment</option>';
																	 
																	$sql = "SELECT assessment_id,assessment_name FROM assessment";
																	$result = mysqli_query($conn, $sql);
																	
																	while ($row = mysqli_fetch_array($result)) {
																		$selected = ( $row['assessment_id']=="id_for_compare" ? ' selected' : '' );
																	echo '<option value="'.$row['assessment_id'].'">'.$row['assessment_name'].'</option>';
																	
																	
																	}
																	 echo $selected;
																	echo '</select>';
																	
																?>
										  	
												</div>
												</td>
											<td>
												<div><input class="form-control" type="Date" name="start_dated" id="start_dated"></div>
											</td>
											<td>
												<div><select name="sessd" id="sessd" class="form-control">
												<option>Choose Session
												<option value="FN" >FN
												<option value="AN">AN
											</select>
											</div>
											</td>
											<td>
												<div><select name="report" id="report" class="form-control">
												<option>Choose download category
												<option value="1" >Based on subject
												<option value="2">Based on Hall
											</select>
											</div>
											</td>
												<td>
													<button class="btn btn-primary" name="submit" id="submit">Download</button>
												</td>
											</tr>
											</thead>
											</table>
										
								</form>
