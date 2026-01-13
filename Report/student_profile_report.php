
                                <h4 class="header-title">Student Profile Details</h4>
								 
                                <div class="single-table">
								<form action="../php/Student_Info_pdf.php" method="POST">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
										<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<label><b>Batch</b></label>
											<?php include "../php/Batch.php";?>
										</div>
									</td>
									<td>
										<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<label><b>Degree/Branch</b></label>

											<?php include "../php/Degree_Branch.php"; ?>
										</div>
									</td>
									<td>
										<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<label><b>Regulation</b></label>
											<?php include "../php/Regulation.php";?>
										</div>
									</td>
									<td>
										<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<label><b>Status</b></label>
											<?php include "../php/Status.php";?>
										</div>
									</td>
												
                                                
											</tr>
											</table>
											
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											
										
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="save" id="create_pdf" class="btn btn-primary" >Download</button>
                                            </div>
											
                                    </div>
									</form>
                                </div>
								
                            </div>
  