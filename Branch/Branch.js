		$(".manage").click(function(){
			var id=this.id;
			var split_id=id.split('_');
			var value1='td_'+split_id[1];
			var x = document.getElementById(value1).innerHTML;
			if (split_id[0]=='del'){
			$.ajax({
				url:"Branch_Check.php",
				type:"POST",
				data:({id:x}),
				success: function(html){
					$('.b_check').html(html);
                	$('#confirm').modal('show');
				}
			});
			}
			else
			{	
			$.ajax({
				url:"Branch_Edit.php",
				type:"POST",
				data:({id:x}),
				success: function(response){
					 $('.branchDetailsModal').html(response);
					 $('#editmodal').modal('show');
				}
			});
			}
		});
