<h4 class="header-title">Final Marks Generated Details</h4>
<div class="single-table">
<div class="table-responsive">
<table class="table table-hover progress-table text-center" id="finalGenDisplay">
	<thead class="text-uppercase">
	<tr align= "center">
	<td>
		<div class="dropdown col-lg-12 col-md-4 col-sm-6 finalGeneratedMark">
		<label><b>Assessment</b></label>
			<?php
			include "../php/Assessment.php";
			?>
		</div>
		</td>
		
		<td>
			<input name="clickCheck" id="clickCheck" value="1" hidden>
		</td>
		<!-- <td>
			<div class="dropdown col-lg-12 col-md-4 col-sm-6">
				<label><b>Action</b></label>
				<br>
				<button type="submit" name="dispalyLabMarks" id="dispalyLabMarks" class="btn btn-primary" >Submit</button>
			</div>
		</td> -->
		</tr>
		</table>
		<table class="table table-hover progress-table text-center" id="finalGenerateDisplay" form="s">
		
		</table>
	</div>
</div>
<script>
$(document).ready(function(){  
	$('.finalGeneratedMark').children('select#ass').change(function(){ 
		var ass = document.querySelector("#finalGenDisplay #ass").value;
		$.ajax({  
				url:"getFinalMarksGeneratedDetails.php",  
				method:"POST",  
				data:{aid:ass},  
				success:function(response){ 
					console.log(response);				
					$('#finalGenerateDisplay').html(response);  
					
				}  
           });  
      });  
 });  
 </script>