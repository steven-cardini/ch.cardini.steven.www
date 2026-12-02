// Contact Form Scripts

$(function() {

    $("#contactForm input,#contactForm textarea").jqBootstrapValidation({
        preventSubmit: true,
        submitError: function($form, event, errors) {
            // additional error messages or events
        },
        submitSuccess: function($form, event) {
            event.preventDefault(); // prevent default submit behaviour
            // get values from FORM
            var name = $("input#name").val();
            var email = $("input#email").val();
            var message = $("textarea#message").val();
            var firstName = name; // For Success/Failure Message
            
            // Check for white space in name for Success/Fail message
            if (firstName.indexOf(' ') >= 0) {
                firstName = name.split(' ').slice(0, -1).join(' ');
            }
            $.ajax({
                url: "/api/contact",
                type: "POST",
                data: {
                    name: name,
                    email: email,
                    message: message,
                    csrf_token: $("input#csrf_token").val(),
                    website: $("input#website").val(),
                    lang: lang
                },
                cache: false,
                success: function(message) {
                    if (message === "OK") {
                      // Fade out contact form
                      $('#contact-container').fadeOut(1500, function () {
                        $(this).remove();
                      });
                      showAlert("success", $('#success').data('sentMessage'));
                      // clear all fields
                      $('#contactForm').trigger("reset");
                    } else {
                      showAlert("danger", message);
                    }
                    
                    
                },
                error: function() {
                    showAlert("danger", $('#success').data('errorMessage'));
                },
            });
        },
        filter: function() {
            return $(this).is(":visible");
        },
    });
});

function showAlert(type, text) {
    $('#success').empty().append(
        $('<div class="alert alert-dismissible">').addClass('alert-' + type)
            .append($('<strong>').text(text))
            .append($('<button type="button" class="btn-close" data-bs-dismiss="alert">').attr('aria-label', $('#success').data('closeLabel')))
    );
}


/*When clicking on Full hide fail/success boxes */
$('#name').focus(function() {
    $('#success').html('');
});
