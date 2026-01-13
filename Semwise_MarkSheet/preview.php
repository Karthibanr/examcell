
                                <h4 class="header-title">Generate Semester-wise Marksheet - Preview</h4>
								 
                                <div class="single-table">
								<form action="generate_marksheet_preview.php" method="POST">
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
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                                <label><b>Degree/Branch</b></label>
                                                <?php
													include "../php/Degree_Branch.php";
													?>
												</div>
												</td>
											                                               
											</tr>
											</table>
											<table class="table table-hover progress-table text-center" id="myTable" form="s">
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                           <tbody align= "center" id="studlist">
										    
											
                                            </tbody>
                                        </table>
										
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="save" id="generate" class="btn btn-primary" >Generate</button>
                                            </div>
											
                                    </div>
									</form>
                                </div>
								
                            </div>
                     