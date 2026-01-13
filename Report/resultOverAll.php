<h4 class="header-title">Result - Before Revaluation</h4>
<div class="single-table">
		<form action="result_final_pdf.php" method="POST">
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
                                                <label><b>Branch</b></label>
                                                <?php 
													include "../php/Degree_Branch.php";
													?>
										  	
												</div>
												</td>
												<td>
													<input name="clickCheck" id="clickCheck" value="1" hidden>
												</td>
												<td>
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											 <label><b>Action</b></label>
											 <br>
                                            <button type="submit" name="download" id="download" class="btn btn-primary" >Download</button>
                                        </div>
										</td>
											</tr>
											</table>
											<table class="table table-hover progress-table text-center" id="myTable" form="s">
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                          </table>
										  </div>
									</form>
                                
								
                            </div>
                        </div>