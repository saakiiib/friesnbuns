$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function showSuccess(msg) {
    $('#flash-msg').html('<div class="alert alert-success alert-dismissible">' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
    setTimeout(function () {
        $('#flash-msg .alert').fadeOut(400, function () {
            $(this).remove();
        });
    }, 3500);
}

function showError(msg) {
    $('#flash-msg').html('<div class="alert alert-danger alert-dismissible">' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
    setTimeout(function () {
        $('#flash-msg .alert').fadeOut(400, function () {
            $(this).remove();
        });
    }, 4000);
}

// Shared AJAX handler for .fnb-form (newsletter, contact, franchising)
$(document).on('submit', '.fnb-form', function (e) {
    e.preventDefault();

    var form = $(this);
    var btn = form.find('button[type="submit"]');
    var original = btn.html();
    btn.prop('disabled', true).html('Sending...');

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function (res) {
            showSuccess(res.message || 'Done!');
            form.trigger('reset');
            if (res.math_question) $('#math-question').text(res.math_question);
        },
        error: function (xhr) {
            if (xhr.responseJSON && xhr.responseJSON.math_question) {
                $('#math-question').text(xhr.responseJSON.math_question);
                form.find('[name="math_answer"]').val('');
            }
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                var first = Object.values(xhr.responseJSON.errors)[0][0];
                showError(first);
            } else {
                showError((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong. Please try again.');
            }
        },
        complete: function () {
            btn.prop('disabled', false).html(original);
        }
    });
});

// Mobile nav
$(document).on('click', '.nav-toggle', function () {
    $('.nav-links').toggleClass('open');
});
$(document).on('click', '.nav-links a', function () {
    $('.nav-links').removeClass('open');
});
