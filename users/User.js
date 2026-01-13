function check_pass() {
    if (document.getElementById('pwd').value == document.getElementById('cpwd').value) {
        document.getElementById('add').disabled = false;
        document.getElementById('errormsgPwd').innerHTML="";
    } else {
        document.getElementById('add').disabled = true;
        document.getElementById('errormsgPwd').innerHTML="Password and Confirm Password doesnot match";
    }
}
	$(document).ready(function(){
		$(".manage").click(function(){
			var id=this.id;
			var split_id=id.split('_');
			var value1='td_'+split_id[1];
			var x = document.getElementById(value1).innerHTML;
			console.log(split_id[0]);
			if (split_id[0]=='del'){
            $.ajax({
                        url:"user_check.php",
                        type:"POST",
                        data:({id:x}),
                        success: function(html){
                            $('.u_check').html(html);
                            $('#confirm').modal('show');
                        }
                    });
                    }
			else
			{	
            $.ajax({
                    url:"user_edit.php",
                    type:"POST",
                    data:({id:x}),
                    success: function(response){
                        $('.userDetailsModal').html(response);
                        $('#editmodal').modal('show');
                    }
                });
                }
		});

	});
