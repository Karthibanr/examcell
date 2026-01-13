
                                <h4 class="header-title">Lack of Attendance</h4>
								 
                                <div class="single-table">
								<form action="lack_att.php" method="POST">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                                <label><b>Assessment</b></label>
                                                <?php
													include "../php/Assessment.php";
													?>
										  	
												</div>
												</td>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                                <label><b>Batch</b></label>
                                                <?php 
													include "../php/Batch.php";
													?>
										  	
												</div>
												</td> 
											<td>
												
                                                <label><b>Attendance percentage</b></label>
                                                <input type="text" name="min" id="min" class="form-control" >
										  	
												</td>
											</tr>
											</table>
											
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<table class="table table-hover progress-table text-center" id="myTable" form="s">
                                           <tbody align= "center" id="studlist">
										    
											
                                            </tbody>
                                        </table>
										
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="save" id="download" class="btn btn-primary" >Download</button>
                                            </div>
											
                                    </div>
									</form>
                                </div>
								
                            </div>
                     