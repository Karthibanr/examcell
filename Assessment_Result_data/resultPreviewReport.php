                    <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Result data (Preview)</h4>
								 
                                <div class="single-table">
								<form action="Ass-wise_Result_data.php" method="POST">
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
                                                <label><b>Type</b></label>
													<select  class="form-control" name="toc">
														<option value="p">Practical</option>
														<option value="y">Theory</option>
														<option value="t,emb" selected>All</option>
														<option value="emb">Embedded</option>
													</select>
												</td>
												<td>
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
											<label></label>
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
                        </div>
                    </div>
			    </div>
           
