jQuery(document).ready(function ($) {
  // Toggle between login and register
  $('.log-btn').click(function () {
    $('.login-cerd').removeClass('d-none').addClass('d-block');
    $('.reg-cerd').addClass('d-none');
    $(this).addClass('active');
    $('.reg-btn').removeClass('active');
    $('#ajax-response-message').html(''); // clear messages
  });

  $('.reg-btn').click(function () {
    $('.reg-cerd').removeClass('d-none').addClass('d-block');
    $('.login-cerd').addClass('d-none');
    $(this).addClass('active');
    $('.log-btn').removeClass('active');
    $('#ajax-response-message').html(''); // clear messages
  });

  // Register Form AJAX
  $('#ajax-register-form').submit(function (e) {
    e.preventDefault();
    var formData = $(this).serialize();

    $.post(ajax_object.ajax_url, {
      action: 'custom_user_registration',
      ...Object.fromEntries(new URLSearchParams(formData))
    }, function (response) {
      $('#ajax-response-message').html(
        `<div class="${response.success ? 'text-success' : 'text-danger'}">${response.data}</div>`
      );

      if (response.success) {
        $('#ajax-register-form')[0].reset();
        $('.log-btn').click();
        $('.newsletter-popup .msg').text('You have been registered successfully. Please login.');
        $('.newsletter-popup').addClass('show');
        setTimeout(function () {
          $('.newsletter-popup').removeClass('show');
        }, 4000);
      }
    });
  });

  // Login Form AJAX
  $('#ajax-login-form').submit(function (e) {
    e.preventDefault();
    var formData = $(this).serialize();

    $.post(ajax_object.ajax_url, {
      action: 'custom_user_login',
      ...Object.fromEntries(new URLSearchParams(formData))
    }, function (response) {
      $('#ajax-response-message').html(
        `<div class="${response.success ? 'text-success' : 'text-danger'}">${response.data}</div>`
      );

      if (response.success) {
        // Optional: redirect or close modal after delay
        setTimeout(() => {
          location.reload(); // or redirect
        }, 1000);
      }
    });
  });
});
