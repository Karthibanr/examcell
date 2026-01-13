$(document).ready(function() {
    $("a").click(function() {
        var id = this.id;
        var split_id = id.split('_');
        var value1 = 'td_' + split_id[1];
        var x = document.getElementById(value1).innerHTML;
        if (split_id[0] == 'del') {
            $.ajax({
                url: "reg_check.php",
                type: "POST",
                data: {
                    'ide': x
                },

                success: function(response) {
                    $('.reg_check').html(response);
                    $('#delete_reg').modal('show');
                }
            });
        } else if (split_id[0] == 'ed') {
            $.ajax({
                url: "reg_edit.php",
                type: "POST",
                data: ({
                    id: x
                }),
                success: function(response) {
                    $('.modal-body1').html(response);
                    $('#editmodal').modal('show');
                }
            });
        } else {
            window.location.replace("reg_manage.php?rid=" + x);
        }

    });
});