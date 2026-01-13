 $(document).ready(function(){  
      $('#branch').change(function(){ 
	        var batch = $('#batch').val(); 
            var dept = $('#branch').val();
			var ass= $('#ass').val();
			 $.ajax({  
                url:"load_Student.php",  
                method:"POST",  
                data:{batch:batch,dept:dept,ass:ass},  
                success:function(response){ 
							console.log(response);			
                     $('#studlist').html(response);  
					 
                }  
				
           });  
      });  
 }); 
