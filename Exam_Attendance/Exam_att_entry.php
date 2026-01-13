<?php
include "../assets/db/config.php";// Use connection variable as $conn
?>
<h4 class="header-title">Exam Attendance Entry</h4>
<?php
if(isset($_GET['status']))
								echo "<div>".$_GET['status']."</div>";
								?>
                                <div class="single-table">
								<form action="update_attendance.php" method="POST">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
					
																	echo '<select class="form-control" name="ass" id="ass" required >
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
												<div><input class="form-control" type="Date" name="start_date" id="start_date"></div>
											</td>
											<td>
												<div><select name="sess" id="sess" class="form-control">Choose Session
												<option>Choose Session
												<option value="FN">FN
												<option value="AN">AN
											</select>
											</div>
											</td>

												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
												<select class="form-control" name="sub" id="sub" required >
					                      
													</div>	
												</td>
												
											</tr>
											</table>
											<table class="table table-hover progress-table text-center" id="myTable" form="s">
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                           <tbody align= "center" id="studlist" name="studlist">
										    
											
                                            </tbody>
                                        </table>
										
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="update" id="update" class="btn btn-primary" >Update</button>
                                            </div>
											
                                    </div>
									</form>
                                </div>
								
                            </div>
							<script>
							      $('#sess').change(function(){ 
	        var ass = $('#ass').val(); 
            var start_date = $('#start_date').val();
			var sess= $('#sess').val();
				   
           $.ajax({  
                url:"load_Sub.php",  
                method:"GET",  
                data:{ass:ass,sess:sess,start_date:start_date},  
                success:function(response){ 
							console.log(response);			
                     $('#sub').html(response);  
					 
                }  
				
           });  
      });
	  
      $('#sub').change(function(){ 
	        var ass = $('#ass').val(); 
            var start_date = $('#start_date').val();
			var sess= $('#sess').val();
			var sub=$('#sub').val();
				   
           $.ajax({  
                url:"load_stud.php",  
                method:"POST",  
                data:{ass:ass,sess:sess,start_date:start_date,sub:sub},  
                success:function(response){ 
	                  $('#studlist').html(response);  
					 
                }  
				
           });  
      });
							</script>
