$('#ass').change(function() {
    var ass = $('#ass').val();
    var start_date = $('#start_date').val();
    var sess = $('#sess').val();

    $.ajax({
        url: "load_Sub.php",
        method: "POST",
        data: {
            ass: ass
        },
        success: function(response) {

            $('#sublist').html(response);

        }

    });
});

$('#sub').change(function() {
    var ass = $('#ass').val();
    var sub = $('#sub').val();
    $.ajax({
        url: "externalMark_entry.php",
        method: "POST",
        data: {
            ass: ass,
            sub: sub
        },
        success: function(response) {
            $('#dummy').html(response);
        }
    });
});

