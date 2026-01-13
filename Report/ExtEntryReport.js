$(document).ready(function(){
		$("#branch").change(function(){
			var ass= $('#ass').val();
			var branch= $('#branch').val();
			var batch= $('#batch').val();
			alert(ass);
			$.ajax({
                url: "ext_entry_check.php",
                type: "POST",
                data: {
                    'ass':ass,'branch':branch,'batch':batch
                },
                success: function(response) {
                    $('#Checklist').html(response);
					
                }
            });
				
			
		});
	});