<h4 class="header-title">Exam Registration Details</h4>
<div class="single-table">
<div class="table-responsive">
	<table class="table table-hover progress-table text-center" id="resDisplay" form="s">
	<thead class="text-uppercase">
	<tr align= "center">
	<td>
		<div class="dropdown col-lg-12 col-md-4 col-sm-6 examregister">
			<label><b>Assessment</b></label>
				<?php
				include "../php/Assessment.php";
				?>
		</div>
		</td>
		<td>
			<input name="clickCheck" id="clickCheck" value="1" hidden>
		</td>
		<td>
			<!-- <div class="dropdown col-lg-12 col-md-4 col-sm-6">
			<label><b>Action</b></label>
			<br>
			<button type="submit" name="download" id="download" class="btn btn-primary" >Download</button>
		</div> -->
	</td>
	</tr>
	</table>
	<table class="table table-hover progress-table text-center" id="resultDisplay" form="s">
					
	</table>
				
			<!-- </form> -->
		
		
	</div>
</div>
<script>
$(document).ready(function(){  
	$('.examregister').children('select#ass').change(function(){ 
		var ass = document.querySelector("#resDisplay #ass").value;
		$.ajax({  
				url:"getExamRegistrationDetails.php",  
				method:"POST",  
				data:{aid:ass},  
				success:function(response){ 
					console.log(response);				
					$('#resultDisplay').html(response);  
					
				}  
				
           });  
      });  
 });  
 </script>