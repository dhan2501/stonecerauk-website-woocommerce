jQuery(document).ready(function($) {
    $('.sns-subscription-form').on('submit', function(e) {
        e.preventDefault();
        var email = $(this).find('input[name="sns_email"]').val();

        $.ajax({
            type: 'POST',
            url: sns_ajax_object.ajax_url,
            data: {
                action: 'sns_ajax_subscribe',
                sns_email: email,
                nonce: sns_ajax_object.nonce
            },
            success: function(response) {
                console.log("newsletter")
                newsLetter(response.data.message);
                // let msgDiv = $('#sns-message');
                // msgDiv.html('<p>' + response.data.message + '</p>');
                // msgDiv.css({
                //     color: response.success ? 'green' : 'red',
                //     marginTop: '10px',
                //     fontWeight: 'bold'
                // });
                if (response.success) {
                    $('#sns-subscription-form')[0].reset();
                }
            }
        });
    });
});
