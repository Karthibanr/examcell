
                                <h4 class="header-title">Grade Analysis Report</h4>
								 
                                <div class="single-table">
								<form action="gradeAnalysisReport_pdf.php" method="POST">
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
												<label><b>Semester</b></label>
													<select class="form-control" name="sem" id="sem" required >
														<option value="1">1</option>
														<option value="2">2</option>
														<option value="3">3</option>
														<option value="4">4</option>
														<option value="5">5</option>
														<option value="6">6</option>
														<option value="7">7</option>
														<option value="8">8</option>
											
												</div>
												</td>	
											</tr>
											</table>
											
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<table class="table table-hover progress-table text-center" id="myTable" form="s">
                                           <tbody align= "center" id="Checklist">
										    
											
                                            </tbody>
                                        </table>
										
										<div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                               
                                                <button type="submit" name="genExtEntry" id="genExtEntry" class="btn btn-primary" >Generate</button>
                                            </div>
											
                                    </div>
									</form>
                                </div>
<!-- <script type="text/javascript" src="gradeAnalysisSemload.js" ></script> 								 -->
                   

		