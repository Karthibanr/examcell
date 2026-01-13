$(".manage").click(function(){
			var id=this.id;
			var split_id=id.split('_');
			var value1='td_'+split_id[1];
			var x = document.getElementById(value1).innerHTML;
			if (split_id[0]=='del'){
			$.ajax({
				url:"deg_check.php",
				type:"POST",
				data:({id:x}),
				success: function(response){
					$('.d_check').html(response);
					$('#confirm').modal('show');
				}
			});
			}
			else
			{	
		$.ajax({
				url:"deg_edit.php",
				type:"POST",
				data:({id:x}),
				success: function(response){
					 $('.degreeDetailsModal').html(response);
					 $('#editmodal').modal('show');
				}
			});
			}
		});