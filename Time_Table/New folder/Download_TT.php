
<h4 class="header-title">Time table - Download</h4>
   <div class="single-table">
								<form action="Timetable_pdf.php" method="GET">
                                    <div class="table-responsive">
                                        <table class="table table-hover progress-table text-center" >
                                            <thead class="text-uppercase">
											<tr>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													<?php
															include "../assets/db/config.php";
															include "../php/Assessment.php";
													?>
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
													include "../php/Degree_Branch_All.php";
													?>
												</div>
												</td>
												<td>
													<button type="submit" name="create_pdf" id="create_pdf" class="btn btn-primary" >Print</button>
												</td>
											</tr>
											</thead>
											</table>

											
									</form>
                                </div>
								
                            </div>
						
                            
						
	