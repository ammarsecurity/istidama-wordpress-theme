/**
 * Istidama Theme — Admin Options Panel scripts
 */
(function ($) {
	'use strict';

	$(function () {

		/* ---- التبويبات ---- */
		var $links = $('.istd-tab-link');
		var $panels = $('.istd-panel');

		// شاشة التفعيل لا تحتوي تبويبات.
		if ( ! $links.length ) {
			if ($.fn.wpColorPicker) { $('.istd-color-picker').wpColorPicker(); }
			return;
		}

		function activateTab(tabId) {
			$links.removeClass('active');
			$panels.removeClass('active');
			$('.istd-tab-link[data-tab="' + tabId + '"]').addClass('active');
			$('#tab-' + tabId).addClass('active');
			if (history.replaceState) {
				history.replaceState(null, null, '#tab-' + tabId);
			}
		}

		$links.on('click', function (e) {
			e.preventDefault();
			activateTab($(this).data('tab'));
		});

		// فتح التبويب من الـhash أو الأول.
		var hash = window.location.hash.replace('#tab-', '');
		if (hash && $('#tab-' + hash).length) {
			activateTab(hash);
		} else {
			activateTab($links.first().data('tab'));
		}

		/* ---- منتقي الألوان ---- */
		if ($.fn.wpColorPicker) {
			$('.istd-color-picker').wpColorPicker();
		}

		/* ---- منشئ القائمة (repeater) ---- */
		var $rows = $('#istdMenuRows');
		if ($rows.length) {
			var menuIndex = $rows.find('.istd-menu-row').length + 1;

			// إظهار/إخفاء حقل الصفحة أو الرابط حسب النوع.
			function toggleRowType($row) {
				var type = $row.find('.istd-menu-type').val();
				$row.find('.istd-menu-page').toggle(type === 'page');
				$row.find('.istd-menu-url').toggle(type === 'custom');
			}

			$rows.on('change', '.istd-menu-type', function () {
				toggleRowType($(this).closest('.istd-menu-row'));
			});

			// إضافة عنصر.
			$('#istdMenuAdd').on('click', function () {
				$rows.find('.istd-menu-empty').remove();
				var tpl = $('#istdMenuTemplate').html().replace(/__INDEX__/g, 'new' + menuIndex);
				menuIndex++;
				var $row = $(tpl);
				$rows.append($row);
				toggleRowType($row);
			});

			// حذف عنصر.
			$rows.on('click', '.istd-menu-remove', function () {
				$(this).closest('.istd-menu-row').remove();
				if (!$rows.find('.istd-menu-row').length) {
					$rows.append('<div class="istd-menu-empty">لا توجد عناصر بعد. اضغط "إضافة عنصر".</div>');
				}
			});

			// ضبط الحالة الأولية لكل صف.
			$rows.find('.istd-menu-row').each(function () { toggleRowType($(this)); });
		}

		/* ---- منتقي الصور ---- */
		$('.istd-media-upload').on('click', function (e) {
			e.preventDefault();
			var $field = $(this).closest('.istd-media-field');
			var frame = wp.media({
				title: 'اختر صورة',
				button: { text: 'استخدام الصورة' },
				multiple: false
			});
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				$field.find('input[type="hidden"]').val(att.id);
				$field.find('.istd-media-preview').addClass('has-image').find('img').attr('src', att.sizes && att.sizes.medium ? att.sizes.medium.url : att.url);
			});
			frame.open();
		});

		$('.istd-media-remove').on('click', function (e) {
			e.preventDefault();
			var $field = $(this).closest('.istd-media-field');
			$field.find('input[type="hidden"]').val('');
			$field.find('.istd-media-preview').removeClass('has-image').find('img').attr('src', '');
		});

	});
})(jQuery);
