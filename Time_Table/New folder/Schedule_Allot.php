<h4 class="header-title">Schedule allotment</h4>
<div class="single-table">
<form action="assign.php" method="GET">
<div class="table-responsive">
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr>
											<td><label><b>Pick a Date</b></label><input class="form-control" type="Date" name="start_date" id="start_date"></td>
											<td><label><b>Select Session</b></label><select name="sess" id="sess" class="form-control">Choose Session
												<option value="FN" >FN
												<option value="AN">AN
											</select></td>
											<td>
											<label><b>Select Subject Code</b></label>
													<?php
													include "../assets/db/config.php";
														
														echo '<input list="sublist" name="sub" id="sub" class="form-control" autocomplete="off" required>
																<datalist id="sublist">';
														//$output.="<option value=".$ans['c'].">";
														 echo '<option>Select</option>';
														 $sql = "SELECT DISTINCT(course_name) ci,er.course_id c FROM exam_registration er join course c on c.course_id=er.course_id where sess is null;";
														//$sql = "SELECT DISTINCT(concat(er.course_id,concat('-',course_name))) ci,er.course_id c FROM exam_registration er join course c on c.course_id=er.course_id where sess is null;";
														$result = mysqli_query($conn, $sql);
														
														while ($row = mysqli_fetch_array($result)) {
															
														echo '<option value="'.$row['c'].'">'.$row['ci'].'</option>';
														
														
														}
														 //echo $selected;
														 echo "</datalist>";
														//echo '</select><br>';
														
													?>
											</td>
											</tr>
											</thead>
											</table>
											
										<div id="status" name="status"></div>
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="allot" id="allot" class="btn btn-primary">Allot</button>
                                            </div>
											
                                    </div>
									</form>
                                </div>
								
                           

							
							<script>
							      $('#sub').change(function(){ 
	        var sess = $('#sess').val(); 
            var start_date = $('#start_date').val();
			var sub = $('#sub').val(); 	 
//console.log(sub)			;
           $.ajax({  
                url:"allot.php",  
                method:"GET",  
                data:{sess:sess,start_date:start_date,sub:sub},  
                success:function(response){ 
							//console.log(response);			
                     $('#status').html(response);  
					 
                }  
				
           });  
      });
							</script>
							
