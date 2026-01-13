<h4 class="header-title">Relative Grading-Mark Download</h4>
                                <div class="single-table">
								<form action="Mark_download.php" method="POST">
                                    <div class="table-responsive">
									    <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													<?php
													include "../php/Assessment.php";
													?>
												</div>
												</td>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													<?php 
													include "../php/Batch.php";
													?>
										  	
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
													include "../php/Degree_Branch.php";
													?>
										  	
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6" name="semester" id="semester">
												<select class="form-control" name="sem" id="sem" required >
                                                <option>Select Semester</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                                <option value="7">7</option>
                                                <option value="8">8</option>
                                                </select>
												</div>
												</td>
												
													
													
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
												<select class="form-control" name="sub" id="sub" required >
					                                <option>Select Subject</option>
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
                                            <button type="submit" name="download" id="download" class="btn btn-primary" >Download</button>
                                        </div>
											
                                    </div>   </div>
									</form>
                             </div>
