$(function () {

    'use strict';

    // Hide Placeholder On Form Focus
    $('[placeholder]').focus(function () {
        $(this).attr('data-text', $(this).attr('placeholder'));
        $(this).attr('placeholder', '');
    }).blur(function () {
        $(this).attr('placeholder', $(this).attr('data-text'));
    });

    // Add Asterisk On Required Field
    $('input').each(function () {
        if ($(this).attr('required') === 'required') {
            $(this).after('<span class="asterisk">*</span>');
        }
    });

    // Convert Password Field To Text Field On Hover
    $('.show-pass').hover(function () {
        $('.password').attr('type', 'text');
        $(this).removeClass('fas fa-eye fa-1x').addClass('fa fa-eye-slash');
    }, function () {
        $('.password').attr('type', 'password');
        $(this).removeClass('fa fa-eye-slash').addClass('fas fa-eye fa-1x');
    });

    // Toggle Comments Button (jQuery)
    $('#toggleBtn').on('click', function() {
        let $comments = $('.comment-item');
        let $wrapper = $('#commentsWrapper');
        let isHidden = $(this).data('hidden') === true;

        if (!isHidden) {
            // Hide comments one by one
            $comments.each(function(index) {
                $(this).delay(index * 200).queue(function(next){
                    $(this).addClass('hide');
                    next();
                });
            });

            // Hide wrapper after last comment
            setTimeout(() => {
                $wrapper.css({ 'max-height': '0', 'opacity': '0' });
            }, $comments.length * 200 + 500);

            $(this).text('Show Comments').data('hidden', true);
        } else {
            // Show wrapper
            $wrapper.css({ 'max-height': '1000px', 'opacity': '1' });

            // Show comments one by one
            $comments.each(function(index) {
                $(this).delay(index * 200).queue(function(next){
                    $(this).removeClass('hide');
                    next();
                });
            });

            $(this).text('Hide Comments').data('hidden', false);
        }
    });

});
