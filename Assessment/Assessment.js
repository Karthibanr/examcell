	$(".manage").click(function(){
  		var id=this.id;  
			var split_id=id.split('_');
			if(split_id[1]!=''){
      		var value1='td_'+split_id[1];
			
      		var x = document.getElementById(value1).innerHTML;   
  		if (split_id[0]=='del'){
			$.ajax({
				url:"assess_delete_check.php",
				type:"POST",
				data:({id:x}),

				success: function(response){
					$('.ass_check').html(response);
					console.log(response);
					$('#del_confirm').modal('show');
					
				}
			});
  		}
  		else
  		{
			$.ajax({
				url:"Assessment_Edit.php",
				type:"POST",
				data:({id:x}),
				success: function(response){
						$('.assessDetailsModal').html(response);
						$('#editmodal').modal('show');
				}
					});
  		}
			}
  	});
  
 