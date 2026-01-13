$(document).ready(function(){  
      $('#batch').change(function(){ 
		   var ass= $('#ass').val();
		   var batch= $('#batch').val();
           $.ajax({  
                url:"arrear_list.php",  
                method:"POST",  
                data:{ass:ass,batch:batch},  
                success:function(response){ 
					console.log(response);
                     $('#arrear_list').html(response);  
                }  
           });  
      }); 
 }); 