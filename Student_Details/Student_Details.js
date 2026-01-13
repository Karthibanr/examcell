$("#dataTable2").on("click", ".manage", function() {
	var id=this.id;
	var split_id=id.split('_');
	var tempRegNo='reg_'+split_id[1];
	var tempRegulation='regulation_'+split_id[1];
	var tempBatch='batch_'+split_id[1];
	var regno = document.getElementById(tempRegNo).innerHTML;
	var regulation = document.getElementById(tempRegulation).value;
	//alert(regno);
	var batch = document.getElementById(tempBatch).value;
	if (split_id[0]=='del'){
		$.ajax({
			url:"stud_delete.php",
			type:"POST",
			data:({regno:regno,regulation:regulation,batch:batch}),
			success: function(response){
				console.log(response);
				$('.update').html(response);
		//		location.reload();
			}
		});
	}
	else{
		$.ajax({
			url:"stud_edit.php",
			type:"POST",
			data:({regno:regno,regulation:regulation,batch:batch}),
			success: function(response){
				$('.update').html(response);
				$('#edit').modal('show');
			}
		});
	}
});
