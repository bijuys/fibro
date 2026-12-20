/* Fibrodreamz admin: media pickers for image and gallery fields. */
(function ($) {
	'use strict';
	$(document).on('click', '.fd-media__pick', function (e) {
		e.preventDefault();
		var wrap = $(this).closest('.fd-media');
		var input = wrap.find('input[type="hidden"]');
		var multiple = wrap.data('multiple') === 1 || wrap.data('multiple') === '1';
		var ids = (input.val() || '').split(',').filter(Boolean);
		var frame = wp.media({
			title: multiple ? 'Select gallery images' : 'Select image',
			multiple: multiple ? 'add' : false,
			library: { type: 'image' }
		});
		frame.on('open', function () {
			var sel = frame.state().get('selection');
			ids.forEach(function (id) {
				var att = wp.media.attachment(id);
				att.fetch();
				sel.add(att);
			});
		});
		frame.on('select', function () {
			var sel = frame.state().get('selection').toJSON();
			var preview = wrap.find('.fd-media__preview').empty();
			var newIds = [];
			sel.forEach(function (a) {
				newIds.push(a.id);
				var url = a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url;
				preview.append($('<img alt="">').attr('src', url));
			});
			input.val(newIds.join(',')).trigger('change');
			wrap.find('.fd-media__clear').prop('hidden', !newIds.length);
		});
		frame.open();
	});
	$(document).on('click', '.fd-media__clear', function (e) {
		e.preventDefault();
		var wrap = $(this).closest('.fd-media');
		wrap.find('input[type="hidden"]').val('').trigger('change');
		wrap.find('.fd-media__preview').empty();
		$(this).prop('hidden', true);
	});
	// Reset term image fields after a category is added via AJAX.
	$(document).ajaxComplete(function (event, xhr, settings) {
		if (settings && settings.data && typeof settings.data === 'string' && settings.data.indexOf('action=add-tag') !== -1) {
			$('#addtag .fd-media input[type="hidden"]').val('');
			$('#addtag .fd-media__preview').empty();
			$('#addtag .fd-media__clear').prop('hidden', true);
		}
	});
})(jQuery);
