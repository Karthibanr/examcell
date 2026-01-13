<h4 class="header-title">Consolidated Marksheet Preview</h4>
								 
                                <div class="single-table">
								<form action="generate_marksheet_preview.php" method="POST">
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
													<?php include "../php/Degree_Branch.php";?>
										  	
												</div>
												</td>
                                               <!-- <td>
                                                    <label><b>Date of Issue</b></label>
                                                    <input class="form-control" type="Date" name="issue_date" id="issue_date">
                                                </td> -->
											</tr>
										<!--	<tr>
												<td colspan="3">
												<input class="form-control" type="text" name="note" id="note" placeholder="Type the additional note to be printed">
												</td>
											</tr>  -->
											</table>
											
										
										    <div class="modal-footer">
										        <input type="reset" value="Reset" class="btn btn-secondary">
                                                <button type="submit" name="save" id="generate" class="btn btn-primary" >Generate</button>
                                            </div>
											
                                    </div>
									</form>
                                </div>
