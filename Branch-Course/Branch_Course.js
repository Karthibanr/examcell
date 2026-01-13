$(".manage").click(function() {
    var id = this.id;
    var split_id = id.split('_');
    var value1 = 'td_' + split_id[1];
    var x = document.getElementById(value1).innerHTML;
    if (split_id[0] == 'del') {
        $.ajax({
            url: "bc_del.php",
            type: "POST",
            data: {
                'ide': x
            },
            success: function(response) {
                $('.modal-body1').html(response);
                location.reload();
            }
        });
    }
});