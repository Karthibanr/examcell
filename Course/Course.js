$(".manage").click(function(){
      		var id=this.id;      		
      		var split_id=id.split('_');
			if(split_id[1]!=''){
      		var value1='td_'+split_id[1];      		
      		var x = document.getElementById(value1).innerHTML;      		
      		if (split_id[0]=='del'){
				$.ajax({
					url:"course_check.php",
					type:"POST",
					data:{'id':x},
					success: function(response){
						$('.c_check').html(response);
                		$('#confirm').modal('show');
					}
				});
      		}
      		else{	
      	      	$.ajax({
      			url:"course_edit.php",
      			type:"POST",
      			data:({id:x}),
      			success: function(response){
      				$('.courseDetailsModal').html(response);
       				 $('#editmodal').modal('show');
      			}
				});
      		}
			}
      	});
