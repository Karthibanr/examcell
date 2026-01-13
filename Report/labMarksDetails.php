<h4 class="header-title">Lab Marks Entered Details</h4>
<div class="single-table">
<div class="table-responsive">
<table class="table table-hover progress-table text-center" id="labDisplay">
	<thead class="text-uppercase">
	<tr align= "center">
	<td>
		<div class="dropdown col-lg-12 col-md-4 col-sm-6 labMark">
		<label><b>Assessment</b></label>
			<?php
			include "../php/Assessment.php";
			?>
		</div>
		</td>
		
		<td>
			<input name="clickCheck" id="clickCheck" value="1" hidden>
		</td>
		</tr>
		</table>
		<table class="table table-hover progress-table text-center" id="labMarkDisplay">
		</table>
	</div>
</div>
<script>
$(document).ready(function(){  
	$('.labMark').children('select#ass').change(function(){ 
		var ass = document.querySelector("#labDisplay #ass").value;
		$.ajax({  
				url:"getLabMarksEnteredDetails.php",  
				method:"POST",  
				data:{aid:ass},  
				success:function(response){ 
					console.log(response);				
					$('#labMarkDisplay').html(response);  
				}  
           });  
      });  
 });  
 </script>