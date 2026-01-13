$('#sess').change(function() {
    var ass = $('#ass').val();
    var start_date = $('#start_date').val();
    var sess = $('#sess').val();
	$('#dummy').html("");
    $.ajax({
        url: "load_Sub.php",
        method: "POST",
        data: {
            ass: ass,
            sess: sess,
            start_date: start_date
        },
        success: function(response) {
            $('#sub').html(response);
        }
    });
});

$('#sub').change(function() {
    var ass = $('#ass').val();
    var start_date = $('#start_date').val();
    var sess = $('#sess').val();
    var sub = $('#sub').val();
    $.ajax({
        url: "generate_dummy.php",
        method: "POST",
        data: {
            ass: ass,
            sess: sess,
            start_date: start_date,
            sub: sub
        },
        success: function(response) {
            $('#dummy').html(response);
        }

    });
});

$('#ass').change(function() {
	$('#start_date').val("");
	$('#sess').val("0");
	$('#sub').html("");
	$('#dummy').html("");
});

$('#start_date').change(function() {
	$('#sess').val("0");
	$('#sub').html("");
	$('#dummy').html("");
});