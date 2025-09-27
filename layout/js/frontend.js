$(function () {

    'use strict';

	$('.login-page h1 span').click(function(){
		$(this).addClass('selected').siblings().removeClass('selected');

		const className = $(this).data('class'); // login أو signup
		$('.login-page form').removeClass('active'); // أخفي جميع النماذج
		$('form.' + className).addClass('active');   // أظهر النموذج المطلوب فقط
	});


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
		$('.show-pass').removeClass('fas fa-eye fa-1x').addClass('fa fa-eye-slash');


	} , function () {
		$('.password').attr('type', 'password');
		$('.show-pass').removeClass('fa fa-eye-slash').addClass('fas fa-eye fa-1x');
	});

    // تغيير الاسم
    // تغيير الاسم
    $('.live-name').keyup(function(){
        $('.name-preview').text($(this).val() || "Item Name");
    });

    // تغيير الوصف
    $('.live-desc').keyup(function(){
        $('.desc-preview').text($(this).val() || "Item description will appear here.");
    });

    // تغيير السعر
    $('.live-price').keyup(function(){
        $('.price-preview').text('$' + ($(this).val() || 0));
    });

});