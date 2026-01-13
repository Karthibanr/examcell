  $(document).ready(function(){  
      $('#sem').change(function(){ 
	  var Reg_id = $('#batch').val(); 
            var dept = $('#branch').val();
			var sem=$('#sem').val();
		 $.ajax({  
                url:"load_sub.php",  
                method:"POST",  
                data:{Reg_id:Reg_id,dept:dept,sem:sem},  
                success:function(response){ 
					console.log(response);				
                         $('#sub').html(response);  
					 
                }  
				
           });  
      });  
 });  
 

 

 
 