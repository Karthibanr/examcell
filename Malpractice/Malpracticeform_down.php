<form action="MalpracticeForm_pdf.php" method="POST" target="_blank">
                              <table class="table progress-table text-center">
                                 <tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php include '../php/Assessment.php';?>
										  	
												</div>
											</td>
											<td>
												<div><input class="form-control" type="Date" name="start_date" id="start_date"></div>
											</td>
											<td>
												<div><select name="sess" id="sess" class="form-control">Choose Session
												<option>Choose Session
												<option value="FN">FN
												<option value="AN">AN
											</select>
											</div>
											</td>
											<td>
											<button class="btn btn-primary" name="submit" id="submit">Download</button>
											</td>
											</tr>
											</table>
									</form>