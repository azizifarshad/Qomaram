(function ($) {
	'use strict';

	$(document).on('click', '.qomaram-media-select', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.qomaram-media-field');
		var frame = wp.media({
			title: 'انتخاب تصویر',
			button: { text: 'تایید تصویر' },
			multiple: false
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			var previewUrl =
				attachment.sizes && attachment.sizes.medium
					? attachment.sizes.medium.url
					: attachment.url;
			$wrap.find('.qomaram-media-id').val(attachment.id);
			$wrap
				.find('.qomaram-media-preview')
				.html('<img src="' + previewUrl + '" alt="" style="width:100%;height:100%;object-fit:cover;" />');
			$wrap.find('.qomaram-media-remove').show();
		});

		frame.open();
	});

	$(document).on('click', '.qomaram-media-remove', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.qomaram-media-field');
		$wrap.find('.qomaram-media-id').val('');
		$wrap
			.find('.qomaram-media-preview')
			.html('<span style="font-size:11px;color:#646970;">بدون تصویر</span>');
		$(this).hide();
	});
})(jQuery);
