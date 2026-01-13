$(document).ready(function(){  
      $('#ass').change(function(){ 
		   var ass= $('#ass').val();
		   $.ajax({  
                url:"degree_list.php",  
                method:"POST",  
                data:{ass:ass},  
                success:function(response){ 
					console.log(response);
                     $('#degree_list').html(response);  
                }  
           });  
      }); 
 }); 