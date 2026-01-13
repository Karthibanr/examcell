<h4 class="header-title">Relative Grading-Mark Upload</h4>
		<div class="single-table">
								<form action="Mark_upload.php" method="POST" enctype="multipart/form-data">
                                    <div class="table-responsive">
									    <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
												<label for="file" class="form-label">Assessment</label>
													<?php
													include "../php/Assessment.php";
													?>
												</div>
												</td>
											
													
													
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
												<label for="file" class="form-label">Select CSV File</label>
												<input class="form-control" type="file" id="file" name="file">
												</div>	
												</td>
												
											</tr>
											</table>
											
										
										<div class="modal-footer">
                                            <button type="submit" name="download" id="download" class="btn btn-primary" >Upload</button>
                                        </div>
											
                                    </div>
									</form>
                                </div>
								