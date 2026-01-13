$(document).ready(function(){  
      $('#batch').change(function(){ 
	  var Reg_id = $('#batch').val(); 
            
				   
           $.ajax({  
                url:"load_sem.php",  
                method:"POST",  
                data:{Reg_id:Reg_id}, 
				alert("HI");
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
	        var batch = $('#batch').val(); 
            var dept = $('#branch').val();
			var sub = $('#sub').val();
			var ass= $('#ass').val();
			var sem= $('#sem').val();
			//var subject=$('#sub').val();
				   
           $.ajax({  
                url:"load_Student.php",  
                method:"POST",  
                data:{batch:batch,dept:dept,sub:sub,ass:ass,sem:sem},  
                success:function(response){ 
							console.log(response);			
                     $('#studlist').html(response);  
					 
                }  
				
           });  
      });  
 });  
 

 
 