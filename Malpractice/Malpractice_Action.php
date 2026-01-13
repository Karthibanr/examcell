<form action="#" method="POST">
   <table class="table progress-table text-center">
      <tr align= "center">
         <td>
            <div class="dropdown col-lg-12 col-md-4 col-sm-6">
               <?php include '../php/Assessment.php';?>
            </div>
         </td>
         <td>
            <input list="stulist" name="regno" id="regno" class="form-control" autocomplete="off" required>
            <datalist id="stulist">
			
            </datalist>
         </td>
      </tr>
   </table>
   <div id="malpractiseList" name="malpractiseList">
   </div>
</form>
<script>
	$("#ass").change(function() {
		$('#regno').val('');
	 var x = this.id;
	 var ass = document.getElementById(x).value;
	 $.ajax({
	   url: "stuload.php",
	   type: "POST",
	   data: {
		   'ass': ass
			 },
	   success: function(response) {
			$('#stulist').html(response);
			 }
		 });
		 
	});
	
	$("#regno").change(function() {
		var x = this.id;
		var regno = document.getElementById(x).value;
		var ass=document.getElementById('ass').value;
		console.log(regno);
		$.ajax({
			url: "subload.php",
			type: "POST",
			data: {
				'ass': ass,'reno': regno
			},
			success: function(response) {
				$('#malpractiseList').html(response);
				console.log(response);
			}
		});
	}); 
</script>