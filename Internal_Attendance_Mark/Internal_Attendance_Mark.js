$(document).ready(function(){  
      $('#batch').change(function(){ 
	  var Reg_id = $('#batch').val(); 
            
				   
           $.ajax({  
                url:"load_sem.php",  
                method:"POST",  
                data:{Reg_id:Reg_id},  
                success:function(response){ 
							
                     $('#sem').html(response);  
					 
                }  
				
           });  
      });  
 });  
  $(document).ready(function(){  
      $('#sem').change(function(){ 
	  var Reg_id = $('#batch').val(); 
            var dept = $('#branch').val();
			var sem=$('#sem').val();
				   
           $.ajax({  
                url:"load_dept.php",  
                method:"POST",  
                data:{Reg_id:Reg_id,dept:dept,sem:sem},  
                success:function(response){ 
					console.log(response);				
                     $('#sub').html(response);  
					 
                }  
				
           });  
      });  
 });  
 
  $(document).ready(function(){  
      $('#sub').change(function(){ 
	        var sub = $('#sub').val();
			$.ajax({  
                url:"Check_sub.php",  
                method:"POST",  
                data:{sub:sub},  
                success:function(response){ 
							console.log(response);			
                     $('#toc').html(response);  
					 
                }  
				
           });  
      });  
 });  
 $(document).ready(function(){  
      $('#toc').change(function(){ 
	        var batch = $('#batch').val(); 
            var dept = $('#branch').val();
			var sub = $('#sub').val();
			var ass= $('#ass').val();
			var sem= $('#sem').val();
			var ctype=$('#ctype').val();
			var typecourse=$('#typecourse').val();
	      		var url="load_Student.php";
			
           $.ajax({  
                url:url,  
                method:"POST",  
                data:{batch:batch,dept:dept,sub:sub,ass:ass,sem:sem,ctype:ctype,typecourse:typecourse},  
                success:function(response){ 
					console.log(response);			
                     $('#studlist').html(response);  
                } 
           }); 
      });  
 });  
 $(document).ready(function(){  
     $(".deleteAllMarks").click(function(){
          console.log('delete')
         
     });
 });
 

 
 
