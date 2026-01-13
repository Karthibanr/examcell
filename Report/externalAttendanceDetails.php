<h4 class="header-title">External Attendance Entry-Theory</h4>
<div class="single-table">
<div class="table-responsive">
<table class="table table-hover progress-table text-center" id="attDisplay" form="s">
<thead class="text-uppercase">
<tr align= "center">
<td>
	<div class="dropdown col-lg-12 col-md-4 col-sm-6 attendance">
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
<table class="table table-hover progress-table text-center" id="attendanceDisplay" form="s">

</table>
</div>
</div>
<script>
	$(document).ready(function(){  
			$('.attendance').children('select#ass').change(function(){ 
				var ass = document.querySelector("#attDisplay #ass").value;
				$.ajax({  
						url:"getExternalAttendanceDetails.php",  
						method:"POST",  
						data:{aid:ass},  
						success:function(response){ 
							console.log(response);				
							$('#attendanceDisplay').html(response);  
							
						}  
				
           });  
      });  
 });  
 </script>