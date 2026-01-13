$(document).ready(function() {
    $(".manage").click(function() {
        var id = this.id;
        var split_id = id.split('_');
		console.log(split_id);
        if (split_id[0] == 'del') {
            var value1 = 'td_' + split_id[1];
            var x = document.getElementById(value1).innerHTML;
            console.log(x);
            $.ajax({
                url: "grade_check.php",
                type: "POST",
                data: {
                    'ide': x
                },
                success: function(response) {
                    $('.g_check').html(response);
					$('#confirm').modal('show');
                }
            });
        } 
		 if (split_id[0] == 'ed') {
            var value1 = 'td_' + split_id[1];
            var x = document.getElementById(value1).innerHTML;
            console.log(x);
            $.ajax({
                url: "grade_edit.php",
                type: "POST",
                data: ({
                    id: x
                }),
                success: function(response) {
                    $('.modal-body1').html(response);
                    $('#editmodal').modal('show');
                }
            });
        } 
		if (split_id[0] == 'Adel') {
            var value1 = 'atd_' + split_id[1];
            var x = document.getElementById(value1).innerHTML;
            console.log(x);
            $.ajax({
                url: "attendance_check.php",
                type: "POST",
                data: {
                    'ide': x
                },
                success: function(response) {
					$('.att_check').html(response);
					$('#confirm1').modal('show');
                }
            });
        } 
		if (split_id[0] == 'Aed') {
            var value1 = 'atd_' + split_id[1];
            var x = document.getElementById(value1).innerHTML;
            console.log(x);
            $.ajax({
                url: "attendance_edit.php",
                type: "POST",
                data: ({
                    id: x
                }),
                success: function(response) {
                    $('.modal-body1').html(response);
                    $('#editmodal1').modal('show');
                }
            });
        }
		
		if (split_id[0] == 'regdel') {
            var value1 = 'reg_' + split_id[1];
            var x = document.getElementById(value1).innerHTML;
			var value2 = 'regtc_' + split_id[1];
            var tc = document.getElementById(value2).innerHTML;
			console.log(tc);
            $.ajax({
                url: "regMark_check.php",
                type: "POST",
                data: {
                    'ide': x,'tc':tc
                },
                success: function(response) {
					$('.reg_check').html(response);
					$('#confirm2').modal('show');
                }
            });
        } 
		if (split_id[0] == 'reged') {
            var value1 = 'reg_' + split_id[1];
            var x = document.getElementById(value1).innerHTML;
			var value2 = 'regtc_' + split_id[1];
            var tc = document.getElementById(value2).innerHTML;
            $.ajax({
                url: "regMark_edit.php",
                type: "POST",
                data: ({
                    id: x,tc:tc
                }),
                success: function(response) {
                    $('.modal-body1').html(response);
                    $('#editmodal2').modal('show');
                }
            });
        }
        if (split_id[0] == 'Edel') {
            var value1 = 'td_' + split_id[1];
            var courseType='ct_'+ split_id[1];
            var x = document.getElementById(value1).innerHTML;
            var ct = document.getElementById(courseType).innerHTML;
            $.ajax({
                url: "emb_check.php",
                type: "POST",
                data: {
                    'ide': x,'ct':ct
                },
                success: function(response) {
                    $('.e_check').html(response);
					$('#confirm').modal('show');
                }
            });
        } 
		 if (split_id[0] == 'Eed') {
            var value1 = 'td_' + split_id[1];
            var courseType='ct_'+ split_id[1];
            var x = document.getElementById(value1).innerHTML;
            var ct = document.getElementById(courseType).innerHTML;
            $.ajax({
                url: "emb_edit.php",
                type: "POST",
                data: ({
                    'id': x,'ct':ct
                }),
                success: function(response) {
                    $('.embDetailsModal').html(response);
                    $('#editmodal').modal('show');
                }
            });
        }
    });
});