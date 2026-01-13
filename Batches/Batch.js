$(".manage").click(function(){
			var id=this.id;
			var split_id=id.split('_');
			var value1='td_'+split_id[1];
			
			var x = document.getElementById(value1).innerHTML;
				if (split_id[0]=='del'){
				$.ajax({
                url: "Batch_check.php",
                type: "POST",
                data: ({ide:x}),
                success: function(response) {
                    $('.b_check').html(response);
					$('#confirm').modal('show');
                }
            });
				}
				else if(split_id[0]=='up')
				{
						$.ajax({
						url: "Semester_IncCheck.php",
						type: "POST",
						data: ({ide:x}),
						success: function(response) {
							$('.bu_check').html(response);
							$('#confirmUpdate').modal('show');
						}
					})
				}
				else if(split_id[0]=='po')
				{
						$.ajax({
						url: "BatchPassedOutCheck.php",
						type: "POST",
						data: ({ide:x}),
						success: function(response) {
							$('.passedout_update').html(response);
							$('#updateBatchPassedOut').modal('show');
						}
					})
				}
				else
			{	
		$.ajax({
				url:"Batch_Edit.php",
				type:"POST",
				data:({id:x}),
				success: function(response){
					console.log(response);
					 $('.modal-body1').html(response);
					 $('#editmodal').modal('show');
				}
			});
			}
		});
