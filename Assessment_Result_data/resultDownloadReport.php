                    <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Result Download</h4>
								 
                                <div class="single-table">
								<form action="result.php" method="POST">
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
                                                <label><b>Regulation</b></label>
													<?php 
													include "../php/Regulation.php";
													?>
												</div>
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
           
