$(document).ready(function(){ 
    alert('hi') ;
    var Reg_id = $('#batch').val(); 
    console.log(Reg_id) ; 
    $('#batch').change(function(){ 
        alert('hi') ;
                 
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