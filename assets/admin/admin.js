/* global jQuery, wp, atdseAdmin */
jQuery(function ($) {
	'use strict';

	var $wrap = $('.atdse-wrap');
	var i18n = window.atdseAdmin || {};
	var OPT = i18n.opt || 'atdse_options';

	function field(key) {
		return $wrap.find('[name="' + OPT + '[' + key + ']"]');
	}

	$wrap.find('.atdse-color').wpColorPicker();

	/* Show/hide rows depending on the choices */
	function sync() {
		var fx = $wrap.find('[name="' + OPT + '[effects][]"]:checked').map(function () { return this.value; }).get();
		var style = field('snow_style').filter(':checked').val();
		$wrap.find('[data-fx]').each(function () {
			var want = $(this).attr('data-fx');
			var show = want === 'any' ? fx.length > 0 : fx.indexOf(want) > -1;
			var st = $(this).attr('data-snow-style');
			if (show && st) { show = st === style; }
			$(this).toggle(show);
		});
		if (typeof summary === 'function') { summary(); }
		$wrap.find('.atdse-check').each(function () {
			$(this).toggleClass('is-on', $(this).find('input').prop('checked'));
		});
		var dm = field('dark_mode').val();
		$wrap.find('.atdse-dark-overlay-opts').toggle(dm === 'overlay');
		$wrap.find('.atdse-invert-note').toggle(dm === 'invert');
		$wrap.find('.atdse-schedule-row').toggle(field('schedule_enable').filter(':checked').val() === '1');
		$wrap.find('.atdse-toggle-row').toggle(field('toggle_button').filter(':checked').val() === '1');

		$wrap.find('.atdse-slot').each(function () {
			var $s = $(this);
			var val = $s.find('.atdse-picks input:checked').val() || 'none';
			var label = $s.find('.atdse-picks input:checked').closest('.atdse-pick').find('.atdse-cap').text();
			$s.toggleClass('is-off', val === 'none').toggleClass('is-custom', val === 'custom');
			$s.find('.atdse-slot-state').text(val === 'none' ? i18n.off : i18n.on + ' · ' + label);
		});
	}
	/* Single-effect mode: picking an effect unticks the others → no leftover snow. */
	var FXNAME = i18n.fx || {};
	function combining() {
		return field('fx_combine').val() === '1';
	}
	$wrap.on('change', '[name="' + OPT + '[effects][]"]', function () {
		if (this.checked && !combining()) {
			$wrap.find('[name="' + OPT + '[effects][]"]').not(this).prop('checked', false);
		}
	});
	$wrap.on('change', '.atdse-combine .atdse-flip', function () {
		if (!this.checked) {
			var $on = $wrap.find('[name="' + OPT + '[effects][]"]:checked');
			$on.slice(1).prop('checked', false); // combining off → keep only the first effect
		}
		sync();
	});
	function summary() {
		var fx = $wrap.find('[name="' + OPT + '[effects][]"]:checked').map(function () { return FXNAME[this.value]; }).get();
		var txt = fx.length ? String(i18n.active).replace('%s', fx.join(' + ')) : i18n.fxOff;
		$wrap.find('.atdse-fx-summary').text(txt).toggleClass('is-multi', fx.length > 1);
		var decor = $wrap.find('.atdse-slot').filter(function () { return !$(this).hasClass('is-off'); }).length;
		$wrap.find('.atdse-save-summary').text(String(i18n.willSave).replace('%1$s', txt).replace('%2$s', decor));
	}
	$wrap.on('change', 'input, select', sync);
	sync();

	/* Checkbox → hidden 1/2 (the plugin's Yes/No convention) */
	$wrap.on('change', '.atdse-flip', function () {
		$wrap.find('input[type=hidden][name="' + $(this).data('target') + '"]').val(this.checked ? '1' : '2');
	});

	/* Custom image from the Media Library */
	$wrap.on('click', '.atdse-media', function (e) {
		e.preventDefault();
		var $slot = $(this).closest('.atdse-slot');
		var frame = wp.media({ title: i18n.pick, button: { text: i18n.use }, library: { type: 'image' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			$slot.find('.atdse-url').val(a.url).trigger('change');
		});
		frame.open();
	});
	$wrap.on('change input', '.atdse-url', function () {
		var $slot = $(this).closest('.atdse-slot');
		var url = $.trim(this.value);
		var $thumb = $slot.find('.atdse-thumb-custom');
		if (url) {
			$thumb.css('background-image', 'url("' + url.replace(/"/g, '%22') + '")');
			$slot.find('.atdse-picks input[value=custom]').prop('checked', true);
		} else {
			$thumb.removeAttr('style');
		}
		sync();
	});

	/* Quick theme presets */
	$wrap.on('click', '.atdse-theme', function () {
		var values = $(this).data('values') || {};
		$.each(values, function (key, val) {
			if (key === 'schedule_from' || key === 'schedule_to') {
				var p = String(val).split('-');
				field(key + '_m').val(String(parseInt(p[0], 10)));
				field(key + '_d').val(String(parseInt(p[1], 10)));
				return;
			}
			if ($.isArray(val)) {
				$wrap.find('[name="' + OPT + '[' + key + '][]"]').each(function () {
					this.checked = val.indexOf(this.value) > -1;
				});
				return;
			}
			var $f = field(key);
			if ($f.is(':radio')) {
				$f.filter('[value="' + val + '"]').prop('checked', true);
			} else {
				$f.val(val);
			}
		});
		$wrap.find('.atdse-combine .atdse-flip').prop('checked', field('fx_combine').val() === '1');
		sync();
		$wrap.find('.atdse-theme-msg').text(i18n.applied || '');
	});

	/* MoMo QR: if the hosted image cannot load, show the bundled QR code instead. */
	$wrap.find('.atdse-momo-qr img').each(function () {
		var img = this;
		function fallback() {
			var alt = img.getAttribute('data-fallback');
			if (alt && img.src !== alt) { img.src = alt; }
		}
		if (img.complete && !img.naturalWidth) { fallback(); } else { img.addEventListener('error', fallback); }
	});
});
