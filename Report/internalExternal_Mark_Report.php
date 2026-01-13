<div class="card">
                                <h4 class="header-title">Internal External Mark Report</h4>
								 
                                <div class="single-table">
								<form action="internalExternalMarkReport_pdf.php" method="POST">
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
								
                            </div>
         </div>            
		 <!-- <script type="text/javascript" src="ExtEntryReport.js" ></script> -->