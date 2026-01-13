$(document).ready(function(){  
      $('#ass').change(function(){ 
		   var ass= $('#ass').val();
		   $.ajax({  
                url:"consolidated.php",  
                method:"POST",  
                data:{ass:ass},  
                success:function(response){ 
					console.log(response);
                     $('#consolidated_list').html(response);  
                }  
           });  
      }); 
 }); 