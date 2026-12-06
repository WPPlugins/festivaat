/*!
 * FestivaAT v1.5.1 — by An Tran Digital (https://antrandigital.com/)
 * Vanilla JS, no jQuery. License: GPLv2 or later.
 *
 * Two independent layers:
 *  - Decoration layer: 4 corner images + footer banner, one element each.
 *  - Falling layer: a single canvas with pre-rendered sprites, FPS cap, pauses when the tab is hidden.
 * Starts after the page has loaded, when the browser is idle → no impact on LCP / INP.
 */
(function (w, d) {
	'use strict';

	var cfg = w.atdseConfig;
	if (!cfg || w.atdse) {
		return;
	}

	var STORE = 'atdseOff';
	var JS_VER = '1.5.1';
	var nav = w.navigator || {};

	/* ------------------------------------------------------------------ *
	 * Check tool: add #snow-debug to the end of any page URL.
	 * Shows the settings embedded in the page (is it an old cached copy?) and any OTHER effect running.
	 * ------------------------------------------------------------------ */
	function debugPanel() {
		if (String(w.location.hash).indexOf('snow-debug') < 0 || d.getElementById('atdse-debug')) { return; }
		var T = {
			title: 'Effects check — FestivaAT', none: 'none', hidden: '(hidden)', fullCv: '— full-screen canvas',
			inline: 'hand-pasted <script>:', unknown: 'unknown (old version)', notRun: 'not running',
			vMismatch: '⚠ The JS file (%1$s) differs from the version in the HTML (%2$s) → the page or the JS is cached. Please clear the cache.',
			hasSnow: '⚠ The settings IN THIS PAGE include Snow (saved at %s). If you picked another effect and saved AFTER this time → the page is cached (cache plugin / hosting / Cloudflare). Please clear the cache.',
			foreign: '⚠ This plugin does NOT draw snow on this page. The extra effect comes from another source (listed below) — disable that plugin/snippet, or turn on “Hide duplicate effects”.',
			ok: '✔ This plugin does not draw snow on this page and no other effect was found.',
			rVer: 'Plugin version (HTML / JS)', rSaved: 'Settings saved at', rFx: 'Effects in settings', rRun: 'Actually running', rOther: 'OTHER effects on page',
			snowWord: 'snow', real: 'realistic', classic: 'classic', close: 'Close',
			fx: { snow: 'Snow', petal: 'Apricot & peach blossoms', leaf: 'Autumn leaves', money: 'Money, coins, lucky envelopes' }
		};
		var tr = (cfg.i18n && cfg.i18n.dbg) || {};
		for (var key in tr) { if (Object.prototype.hasOwnProperty.call(tr, key)) { T[key] = tr[key]; } }
		function esc(str) { return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;'); }
		function fmt(str, a, b) { return String(str).replace('%1$s', a).replace('%2$s', b).replace('%s', a); }
		function names(list) {
			var out = [];
			for (var i = 0; i < (list || []).length; i++) { out.push(T.fx[list[i]] || list[i]); }
			return out.length ? out.join(' + ') : T.none;
		}
		function desc(el) {
			var t = el.tagName.toLowerCase();
			if (el.id) { t += '#' + el.id; }
			if (el.className && typeof el.className === 'string') { t += '.' + el.className.trim().split(/\s+/).slice(0, 2).join('.'); }
			return t;
		}
		var mine = d.getElementById('atdse');
		var foreign = [];
		var vw = w.innerWidth, vh = w.innerHeight;
		var cv = d.getElementsByTagName('canvas');
		for (var i = 0; i < cv.length; i++) {
			if (mine && mine.contains(cv[i])) { continue; }
			var r = cv[i].getBoundingClientRect(), cs = w.getComputedStyle(cv[i]);
			if (cs.position === 'fixed' || (r.width * r.height > vw * vh * 0.4)) {
				foreign.push(desc(cv[i]) + (cs.display === 'none' ? ' ' + T.hidden : ' ' + T.fullCv));
			}
		}
		var dupes = ['.snow-canvas', 'div[id^="dot"][style*="pointer-events"]', '#ld1-effects-canvas', '#mery_christmas_left', '#e_itexpress_footer', '#ard-snow'];
		for (var k = 0; k < dupes.length; k++) {
			var found = d.querySelectorAll(dupes[k]);
			if (found.length && !(found[0].tagName === 'CANVAS')) {
				foreign.push(dupes[k] + ' ×' + found.length + (w.getComputedStyle(found[0]).display === 'none' ? ' ' + T.hidden : ''));
			}
		}
		var sc = d.scripts;
		for (var j = 0; j < sc.length; j++) {
			var src = sc[j].src || '', txt = src ? '' : (sc[j].text || '');
			var own = (sc[j].id || '').indexOf('atdse') === 0 || /assets\/js\/snow(\.min)?\.js/.test(src);
			if (own) { continue; }
			if (src && /snow|tuyet|flake|falling|petal|leaves|sakura/i.test(src)) {
				foreign.push('script ' + src.replace(/^https?:\/\/[^/]+/, ''));
			} else if (!src && /ld1-effects|snowIE_NS6|snow-canvas|snowflake|snowfall|createSnow/.test(txt) && !/atdseConfig/.test(txt)) {
				foreign.push(T.inline + ' "' + txt.replace(/\s+/g, ' ').slice(0, 60) + '…"');
			}
		}
		var rev = cfg.rev ? new Date(cfg.rev * 1000) : null;
		var loc = cfg.locale || undefined;
		var revTxt = rev ? rev.toLocaleTimeString(loc, { hour: '2-digit', minute: '2-digit' }) + ' ' + rev.toLocaleDateString(loc) : T.unknown;
		var running = mine ? (mine.getAttribute('data-fx') || 'none') : T.notRun;
		var hasSnow = (cfg.fx || []).indexOf('snow') > -1;
		var verdict;
		if (cfg.ver && cfg.ver !== JS_VER) {
			verdict = fmt(T.vMismatch, JS_VER, cfg.ver);
		} else if (hasSnow) {
			verdict = fmt(T.hasSnow, revTxt);
		} else if (foreign.length) {
			verdict = T.foreign;
		} else {
			verdict = T.ok;
		}
		var box = d.createElement('div');
		box.id = 'atdse-debug';
		box.setAttribute('style', 'all:initial;position:fixed;top:12px;right:12px;z-index:2147483647;max-width:420px;background:#fff;color:#1d2327;' +
			'font:13px/1.5 system-ui,-apple-system,"Segoe UI",Arial,sans-serif;border-radius:10px;box-shadow:0 8px 30px rgba(0,0,0,.3);padding:14px 16px;pointer-events:auto');
		var rows = [
			[T.rVer, (cfg.ver || '≤ 1.3.0') + ' / ' + JS_VER],
			[T.rSaved, revTxt],
			[T.rFx, names(cfg.fx) + (hasSnow ? ' (' + T.snowWord + ': ' + (cfg.snowStyle === 'real' ? T.real : T.classic) + ')' : '')],
			[T.rRun, running],
			[T.rOther, foreign.length ? foreign.join('<br>') : T.none]
		];
		var html = '<b style="font-size:14px">❄ ' + esc(T.title) + '</b><table style="border-collapse:collapse;margin:8px 0;width:100%">';
		for (var q = 0; q < rows.length; q++) {
			html += '<tr><td style="padding:3px 8px 3px 0;color:#646970;vertical-align:top;white-space:nowrap">' + esc(rows[q][0]) + '</td><td style="padding:3px 0;word-break:break-word">' + rows[q][1].replace(/</g, '&lt;').replace(/&lt;br>/g, '<br>') + '</td></tr>';
		}
		html += '</table><div style="padding:8px 10px;border-radius:6px;background:' + (verdict.charAt(0) === '✔' ? '#e7f5ea' : '#fcf0e3') + '">' + esc(verdict) + '</div>' +
			'<button type="button" style="all:initial;position:absolute;top:8px;right:12px;cursor:pointer;font:18px/1 Arial;color:#646970" aria-label="' + esc(T.close) + '">×</button>';
		box.innerHTML = html;
		box.lastChild.onclick = function () { box.parentNode.removeChild(box); };
		d.body.appendChild(box);
	}
	function debugLater() { setTimeout(debugPanel, 2500); }
	if (d.readyState === 'complete') { debugLater(); } else { w.addEventListener('load', debugLater); }
	w.addEventListener('hashchange', function () { setTimeout(debugPanel, 300); });

	function mq(q) {
		return !!(w.matchMedia && w.matchMedia(q).matches);
	}
	function isUserOff() {
		try { return w.localStorage.getItem(STORE) === '1'; } catch (e) { return false; }
	}
	function setUserOff(off) {
		try {
			if (off) { w.localStorage.setItem(STORE, '1'); } else { w.localStorage.removeItem(STORE); }
		} catch (e) { /* private mode */ }
	}

	// Re-check the schedule in the browser — in case an old cached page still has the script after the season.
	if (cfg.schedule && !cfg.preview) {
		var now = new Date();
		var md = (now.getMonth() + 1) * 100 + now.getDate();
		var sf = cfg.schedule[0], st = cfg.schedule[1];
		if (!(sf <= st ? (md >= sf && md <= st) : (md >= sf || md <= st))) {
			return;
		}
	}

	var DESK = '(min-width: 992px)', MOB = '(max-width: 767px)';
	var isMobile = mq(MOB);
	var saveData = !!(nav.connection && nav.connection.saveData);
	var reduced = cfg.reduced && !cfg.preview && (mq('(prefers-reduced-motion: reduce)') || saveData);
	var cores = nav.hardwareConcurrency || 8;
	var mem = nav.deviceMemory || 8;
	var lowEnd = cores <= 4 || mem <= 4;
	var veryLow = cores <= 2 || mem <= 2;

	var count = Math.round((isMobile ? cfg.countMobile : cfg.countPc) * (lowEnd ? 0.6 : 1));
	var fallOk = !!(cfg.fx && cfg.fx.length) && count > 0 && !reduced && (!isMobile || cfg.mobile);
	var decorItems = cfg.decor || [];
	var scopeSnowOnly = cfg.toggleScope === 'snow';

	function decorVisibleHere() {
		var desk = mq(DESK);
		for (var i = 0; i < decorItems.length; i++) {
			if (decorItems[i].all || desk) { return true; }
		}
		return false;
	}

	if (!fallOk && !decorItems.length) {
		return;
	}

	/* ------------------------------------------------------------------ *
	 * Event helper (each layer keeps its own list for a clean teardown)
	 * ------------------------------------------------------------------ */
	function Bag() { this.l = []; }
	Bag.prototype.on = function (el, ev, fn, opt) {
		el.addEventListener(ev, fn, opt || false);
		this.l.push([el, ev, fn, opt || false]);
	};
	Bag.prototype.off = function () {
		for (var i = 0; i < this.l.length; i++) {
			this.l[i][0].removeEventListener(this.l[i][1], this.l[i][2], this.l[i][3]);
		}
		this.l = [];
	};
	function onMq(bag, q, fn) {
		if (!w.matchMedia) { return; }
		var m = w.matchMedia(q);
		if (m.addEventListener) {
			bag.on(m, 'change', fn);
		} else if (m.addListener) { // Safari < 14
			m.addListener(fn);
			bag.l.push([{ removeEventListener: function () { m.removeListener(fn); } }, '', fn, false]);
		}
	}

	/* ------------------------------------------------------------------ *
	 * Shared CSS (injected once)
	 * ------------------------------------------------------------------ */
	function injectCss() {
		if (d.getElementById('atdse-css')) {
			return;
		}
		var z = cfg.zIndex | 0;
		var side = cfg.togglePos === 'right' ? 'right' : 'left';
		var css =
			'#atdse{position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:' + z + ';overflow:hidden;contain:layout paint}' +
			'#atdse .atdse-l{position:absolute;top:0;left:0;width:100%;height:100%;opacity:0;transition:opacity .8s ease}' +
			'#atdse .atdse-l.is-on{opacity:1}' +
			'#atdse canvas{display:block;width:100%;height:100%}' +
			'#atdse .atdse-i{position:absolute;display:block;margin:0;padding:0;background-repeat:no-repeat;background-size:100% 100%;transition:opacity .4s ease}' +
			'@media (min-width:783px){body.admin-bar #atdse .atdse-top{margin-top:32px}}' +
			'#atdse.atdse-at-end .atdse-bot{opacity:0}' +
			'#atdse-btn{all:initial;display:block;box-sizing:border-box;position:fixed;' + side + ':16px;bottom:' + (cfg.toggleOff | 0) + 'px;z-index:' + (z + 2) + ';' +
				'width:36px;height:36px;border-radius:50%;background:rgba(17,24,39,.55);color:#fff;font:18px/36px system-ui,-apple-system,"Segoe UI",Arial,sans-serif;' +
				'text-align:center;cursor:pointer;opacity:.55;box-shadow:0 2px 8px rgba(0,0,0,.25);transition:opacity .2s,transform .2s;-webkit-tap-highlight-color:transparent;user-select:none}' +
			'#atdse-btn:hover,#atdse-btn:focus-visible{opacity:1;transform:scale(1.08)}' +
			'#atdse-btn:focus-visible{outline:2px solid #fff;outline-offset:2px}' +
			'#atdse-btn.is-off::after{content:"";position:absolute;left:8px;right:8px;top:50%;height:2px;margin-top:-1px;background:#fff;transform:rotate(-45deg);border-radius:2px}' +
			'@media print{#atdse,#atdse-btn{display:none!important}}' +
			'html.atdse-dark-anim{transition:filter .8s ease}' +
			'html.atdse-dark-invert{filter:invert(.92) hue-rotate(180deg);background-color:#fff}' +
			// Keep original colors for images, videos, embeds and the plugin's own effects.
			'html.atdse-dark-invert img:not(#atdse *),html.atdse-dark-invert video,html.atdse-dark-invert iframe,html.atdse-dark-invert embed,html.atdse-dark-invert object,' +
			'html.atdse-dark-invert canvas:not(#atdse *),html.atdse-dark-invert svg image,html.atdse-dark-invert [style*="background-image"]:not(#atdse *),' +
			'html.atdse-dark-invert .atdse-keep,html.atdse-dark-invert #atdse,html.atdse-dark-invert #atdse-btn,html.atdse-dark-invert #atdse-debug{filter:invert(1) hue-rotate(180deg)}' +
			// Images inside an already-preserved block are not inverted twice.
			'html.atdse-dark-invert .atdse-keep img,html.atdse-dark-invert .atdse-keep video,html.atdse-dark-invert .atdse-keep iframe,html.atdse-dark-invert [style*="background-image"] img{filter:none}' +
			(cfg.hideDupes ? '.snow-canvas,#ld1-effects-canvas,div[id^="dot"][style*="pointer-events"],#mery_christmas_left,#mery_christmas_right,#e_itexpress_footer,#e_itexpress_bottom_left,#ard-snow,#ard-snow-btn{display:none!important}' : '');
		var s = d.createElement('style');
		s.id = 'atdse-css';
		s.appendChild(d.createTextNode(css));
		(d.head || d.documentElement).appendChild(s);
	}

	/* ------------------------------------------------------------------ *
	 * Shared container — only exists while at least one layer is on
	 * ------------------------------------------------------------------ */
	var root = null;

	function ensureRoot() {
		if (root) { return root; }
		injectCss();
		root = d.createElement('div');
		root.id = 'atdse';
		root.setAttribute('aria-hidden', 'true');
		// Easy to inspect with F12: which effects are actually running.
		root.setAttribute('data-fx', FX.length ? FX.join(',') + (FX.indexOf('snow') > -1 ? ':' + (cfg.snowStyle || 'classic') : '') : 'none');
		d.body.appendChild(root);
		return root;
	}

	function maybeDropRoot() {
		if (root && !decor.on && !fall.on && !dark.el) {
			var old = root;
			root = null;
			setTimeout(function () {
				if (old.parentNode && !old.firstChild) { old.parentNode.removeChild(old); }
			}, 50);
		}
	}

	function layer(tag) {
		var el = d.createElement(tag);
		el.className = 'atdse-l';
		ensureRoot().appendChild(el);
		w.requestAnimationFrame(function () {
			w.requestAnimationFrame(function () { el.classList.add('is-on'); });
		});
		return el;
	}

	function fadeRemove(el, done) {
		el.classList.remove('is-on');
		setTimeout(function () {
			if (el.parentNode) { el.parentNode.removeChild(el); }
			if (done) { done(); }
		}, 820);
	}

	/* ================================================================== *
	 * DECORATION LAYER — each position is an independent element
	 * ================================================================== */
	var decor = { on: false, box: null, bag: new Bag(), wait: new Bag(), waiting: false, ratios: {} };

	function setBg(el, it) {
		el.style.backgroundImage = 'url("' + it.src + '")';
		if (it.webp) {
			// Browsers supporting image-set(type()) pick WebP, older ones keep PNG.
			el.style.backgroundImage = 'image-set(url("' + it.webp + '") type("image/webp"),url("' + it.src + '") type("image/png"))';
		}
	}

	function placeItem(it, scale) {
		var el = d.createElement('div');
		var s = el.style;
		var isTop = it.k === 'tl' || it.k === 'tr';
		var isRight = it.k === 'tr' || it.k === 'br';
		el.className = 'atdse-i atdse-' + it.k + (isTop ? ' atdse-top' : ' atdse-bot');
		setBg(el, it);

		if (it.k === 'ft') {
			var h = Math.round(it.h * (scale < 1 ? 0.7 : 1));
			s.left = '0';
			s.width = '100%';
			s.height = h + 'px';
			s.bottom = Math.round(it.y * (scale < 1 ? 0.7 : 1)) + 'px';
			s.backgroundRepeat = it.repeat ? 'repeat-x' : 'no-repeat';
			s.backgroundSize = it.repeat ? 'auto 100%' : '100% 100%';
			s.backgroundPosition = 'left bottom';
		} else {
			var wd = Math.round(it.w * scale);
			s.width = wd + 'px';
			s[isTop ? 'top' : 'bottom'] = Math.round(it.y * scale) + 'px';
			s[isRight ? 'right' : 'left'] = Math.round(it.x * scale) + 'px';
			if (it.flip) { s.transform = 'scaleX(-1)'; }
			var r = it.r || decor.ratios[it.src];
			if (r) {
				s.height = Math.round(wd * r) + 'px';
			} else {
				// Custom image: measure the real ratio before setting the height.
				s.height = '0';
				var im = new Image();
				im.onload = function () {
					if (im.naturalWidth) {
						decor.ratios[it.src] = im.naturalHeight / im.naturalWidth;
						s.height = Math.round(wd * decor.ratios[it.src]) + 'px';
					}
				};
				im.src = it.src;
			}
		}
		decor.box.appendChild(el);
	}

	function renderDecor() {
		if (!decor.box) { return; }
		decor.box.innerHTML = '';
		var desk = mq(DESK);
		var scale = mq(MOB) ? 0.6 : 1;
		for (var i = 0; i < decorItems.length; i++) {
			var it = decorItems[i];
			// "Desktop only" images are not created on small screens → no wasted bandwidth.
			if (it.all || desk) { placeItem(it, scale); }
		}
		checkEnd();
	}

	var scrollQueued = false;
	function checkEnd() {
		scrollQueued = false;
		if (!root || !cfg.fadeEnd) { return; }
		var de = d.documentElement;
		var atEnd = (w.pageYOffset || de.scrollTop) + w.innerHeight >= de.scrollHeight - 120;
		root.classList.toggle('atdse-at-end', atEnd);
	}

	function showDecor() {
		if (decor.on || !decorItems.length) { return; }
		if (!decorVisibleHere()) {
			// Small screen & desktop-only images: build nothing, wait until the window is wide enough.
			if (!decor.waiting) {
				decor.waiting = true;
				onMq(decor.wait, DESK, function () {
					if (decorVisibleHere()) { stopWaiting(); showDecor(); updateBtn(); }
				});
			}
			return;
		}
		stopWaiting();
		decor.on = true;
		decor.box = layer('div');
		renderDecor();
		var rerender = function () { renderDecor(); };
		onMq(decor.bag, DESK, rerender);
		onMq(decor.bag, MOB, rerender);
		if (cfg.fadeEnd) {
			decor.bag.on(w, 'scroll', function () {
				if (!scrollQueued) { scrollQueued = true; w.requestAnimationFrame(checkEnd); }
			}, { passive: true });
		}
	}

	function stopWaiting() {
		decor.waiting = false;
		decor.wait.off();
	}

	function hideDecor() {
		stopWaiting();
		if (!decor.on) { return; }
		decor.on = false;
		decor.bag.off();
		var box = decor.box;
		decor.box = null;
		if (root) { root.classList.remove('atdse-at-end'); }
		fadeRemove(box, maybeDropRoot);
	}

	/* ================================================================== *
	 * DARK MODE WHILE SNOWING — only exists while snow is running
	 * ================================================================== */
	var dark = { on: false, el: null, timer: 0, marked: false };

	function siteIsDark() {
		// Read the real page background (body → html); transparent counts as white.
		var els = [d.body, d.documentElement];
		for (var i = 0; i < els.length; i++) {
			var m = String(w.getComputedStyle(els[i]).backgroundColor).match(/[\d.]+/g);
			if (m && m.length >= 3 && (m.length < 4 || +m[3] > 0.5)) {
				var lum = (0.2126 * m[0] + 0.7152 * m[1] + 0.0722 * m[2]) / 255;
				return lum < 0.35;
			}
		}
		return false;
	}

	function darkWanted() {
		return !!(cfg.dark && cfg.dark.mode !== 'off' && FX.indexOf('snow') > -1);
	}

	function darkOn() {
		if (dark.on || !darkWanted() || siteIsDark()) { return; }
		dark.on = true;
		clearTimeout(dark.timer);
		if (cfg.dark.mode === 'invert') {
			var de = d.documentElement;
			de.classList.add('atdse-dark-anim');
			// Mark elements with background images (theme CSS) to keep their colors, in idle-time chunks
			// to avoid jank; switch to dark only when done.
			markBgImages(function () { if (dark.on) { de.classList.add('atdse-dark-invert'); } });
		} else {
			var el = d.createElement('div');
			el.className = 'atdse-l atdse-dark';
			var op = Math.max(0.1, Math.min(0.85, +cfg.dark.op || 0.45));
			el.style.background = 'linear-gradient(180deg,' + rgba(cfg.dark.color, op) + ' 0%,' + rgba(cfg.dark.color, op * 0.8) + ' 100%)';
			var r = ensureRoot();
			r.insertBefore(el, r.firstChild); // below decorations and snow
			dark.el = el;
			w.requestAnimationFrame(function () { w.requestAnimationFrame(function () { el.classList.add('is-on'); }); });
		}
	}

	function markBgImages(done) {
		if (dark.marked) { done(); return; }
		var all = d.body.getElementsByTagName('*');
		var n = Math.min(all.length, 6000), i = 0;
		function chunk(deadline) {
			var stop = i + 400;
			for (; i < n && i < stop; i++) {
				var el = all[i];
				if (el.id === 'atdse' || (root && root.contains(el))) { continue; }
				var bi = w.getComputedStyle(el).backgroundImage;
				if (bi && bi.indexOf('url(') > -1) { el.classList.add('atdse-keep'); }
			}
			if (i < n) { next(); } else { dark.marked = true; done(); }
		}
		function next() {
			if (w.requestIdleCallback) { w.requestIdleCallback(chunk, { timeout: 200 }); } else { setTimeout(chunk, 0); }
		}
		next();
	}

	function darkOff() {
		if (!dark.on) { return; }
		dark.on = false;
		if (cfg.dark.mode === 'invert') {
			var de = d.documentElement;
			de.classList.remove('atdse-dark-invert');
			dark.timer = setTimeout(function () { de.classList.remove('atdse-dark-anim'); }, 900);
		} else if (dark.el) {
			var el = dark.el;
			dark.el = null;
			fadeRemove(el, maybeDropRoot);
		}
	}

	/* ================================================================== *
	 * LỚP HIỆU ỨNG RƠI
	 * ================================================================== */
	var fall = { on: false, bag: new Bag() };
	var canvas = null, ctx = null, raf = 0, last = 0, endAt = 0, ending = false;
	var W = 0, H = 0, dpr = 1, flakes = [], sprites = null;
	var mouse = { x: -1e4, y: -1e4, t: 0 };
	var frameMin = 1000 / (veryLow ? 31 : 61);

	function makeCanvas(size) {
		var c = d.createElement('canvas');
		c.width = c.height = size;
		return c;
	}

	function rgba(hex, a) {
		hex = String(hex || '#fff').replace('#', '');
		if (hex.length === 3) {
			hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
		}
		var n = parseInt(hex, 16);
		if (isNaN(n)) { n = 0xffffff; }
		return 'rgba(' + ((n >> 16) & 255) + ',' + ((n >> 8) & 255) + ',' + (n & 255) + ',' + a + ')';
	}

	function glyphSprite() {
		var px = Math.ceil(Math.max(8, cfg.charSize | 0) * 1.6 * dpr); // match the display resolution
		var size = Math.ceil(px * 1.5);
		var c = makeCanvas(size), x = c.getContext('2d');
		x.fillStyle = cfg.color;
		x.textAlign = 'center';
		x.textBaseline = 'middle';
		x.font = px + 'px Arial,"Segoe UI Symbol","Apple Symbols",sans-serif';
		var ch = cfg.char === '*' || cfg.char === '•' ? cfg.char : cfg.char + '︎';
		x.fillText(ch, size / 2, size / 2 + (cfg.char === '*' ? px * 0.22 : 0));
		return c;
	}

	function dotSprite() {
		var s = 64, c = makeCanvas(s), x = c.getContext('2d');
		var g = x.createRadialGradient(s / 2, s / 2, 0, s / 2, s / 2, s / 2);
		g.addColorStop(0, rgba(cfg.color, 1));
		g.addColorStop(0.45, rgba(cfg.color, 0.8));
		g.addColorStop(1, rgba(cfg.color, 0));
		x.fillStyle = g;
		x.fillRect(0, 0, s, s);
		return c;
	}

	function crystalSprite() {
		var s = 64, c = makeCanvas(s), x = c.getContext('2d'), r = s * 0.44;
		x.translate(s / 2, s / 2);
		x.strokeStyle = rgba(cfg.color, 0.95);
		x.lineCap = 'round';
		x.shadowColor = rgba(cfg.color, 0.8);
		x.shadowBlur = 4;
		for (var i = 0; i < 6; i++) {
			x.lineWidth = 3;
			x.beginPath(); x.moveTo(0, 0); x.lineTo(0, -r); x.stroke();
			x.lineWidth = 2.2;
			for (var j = 1; j <= 2; j++) {
				var y = -r * (0.35 + j * 0.2), b = r * (0.32 - j * 0.07);
				x.beginPath(); x.moveTo(-b, y - b * 0.8); x.lineTo(0, y); x.lineTo(b, y - b * 0.8); x.stroke();
			}
			x.rotate(Math.PI / 3);
		}
		return c;
	}

	/* ---------- Apricot & peach blossoms ---------- */
	var PETAL = {
		mai: { inner: '#ff8f00', mid: '#ffc107', outer: '#fff176', edge: '#e09a00', center: '#d84315', vein: 'rgba(230,120,0,.55)' },
		dao: { inner: '#d81b60', mid: '#f48fb1', outer: '#ffe4ee', edge: '#e57fa4', center: '#ad1457', vein: 'rgba(200,40,100,.45)' }
	};

	function petalPath(x, r, notch) {
		x.beginPath();
		x.moveTo(0, 0);
		if (notch) {
			x.bezierCurveTo(-r * 0.62, -r * 0.25, -r * 0.72, -r, -r * 0.18, -r * 0.98);
			x.lineTo(0, -r * 0.84);
			x.lineTo(r * 0.18, -r * 0.98);
			x.bezierCurveTo(r * 0.72, -r, r * 0.62, -r * 0.25, 0, 0);
		} else {
			x.bezierCurveTo(-r * 0.62, -r * 0.25, -r * 0.7, -r * 1.02, 0, -r);
			x.bezierCurveTo(r * 0.7, -r * 1.02, r * 0.62, -r * 0.25, 0, 0);
		}
		x.closePath();
	}

	function petalSprite(kind, whole) {
		var s = 64, c = makeCanvas(s), x = c.getContext('2d'), p = PETAL[kind];
		var r = whole ? 30 : 56;
		x.translate(s / 2, whole ? s / 2 : s / 2 + r / 2);
		var g = x.createRadialGradient(0, 0, 0, 0, 0, r);
		g.addColorStop(0, p.inner);
		g.addColorStop(0.35, p.mid);
		g.addColorStop(1, p.outer);
		x.lineWidth = whole ? 1 : 1.6;
		x.strokeStyle = p.edge;
		for (var i = 0; i < (whole ? 5 : 1); i++) {
			petalPath(x, r, kind === 'dao');
			x.fillStyle = g;
			x.fill();
			x.stroke();
			if (!whole) {
				// Petal veins → clearly petals, not "dots".
				x.strokeStyle = p.vein;
				x.lineWidth = 1.4;
				x.beginPath(); x.moveTo(0, -2); x.lineTo(0, -r * 0.8);
				x.moveTo(0, -r * 0.25); x.lineTo(-r * 0.22, -r * 0.6);
				x.moveTo(0, -r * 0.25); x.lineTo(r * 0.22, -r * 0.6);
				x.stroke();
			}
			x.rotate(Math.PI * 2 / 5);
		}
		if (whole) {
			x.strokeStyle = p.center;
			x.lineWidth = 1;
			x.fillStyle = '#ffeb3b';
			for (var k = 0; k < 9; k++) {
				var a = k * Math.PI * 2 / 9, ex = Math.cos(a) * r * 0.46, ey = Math.sin(a) * r * 0.46;
				x.beginPath(); x.moveTo(0, 0); x.lineTo(ex, ey); x.stroke();
				x.beginPath(); x.arc(ex, ey, 2.2, 0, Math.PI * 2); x.fill();
			}
			x.fillStyle = p.center;
			x.beginPath(); x.arc(0, 0, r * 0.18, 0, Math.PI * 2); x.fill();
		}
		return c;
	}

	/* ---------- Autumn leaves ---------- */
	var MAPLE = [[0, -1], [0.17, -0.68], [0.38, -0.8], [0.33, -0.32], [0.72, -0.54], [0.62, -0.18], [0.97, -0.06], [0.58, 0.2], [0.68, 0.42], [0.22, 0.36], [0.14, 0.6], [0.04, 0.58], [0.03, 1.1]];
	var LEAF_HUES = [4, 14, 24, 34, 44];

	function leafSprite(hue, maple) {
		var s = 64, c = makeCanvas(s), x = c.getContext('2d'), o = 27;
		x.translate(s / 2, s / 2 - 2);
		var g = x.createRadialGradient(0, -4, 2, 0, 0, o * 1.1);
		g.addColorStop(0, 'hsl(' + (hue + 10) + ',92%,58%)');
		g.addColorStop(1, 'hsl(' + hue + ',82%,40%)');
		x.fillStyle = g;
		x.strokeStyle = 'hsl(' + hue + ',75%,26%)';
		x.lineWidth = 1.4;
		x.beginPath();
		if (maple) {
			x.moveTo(0, -o);
			var i;
			for (i = 1; i < MAPLE.length; i++) { x.lineTo(MAPLE[i][0] * o, MAPLE[i][1] * o); }
			for (i = MAPLE.length - 2; i >= 0; i--) { x.lineTo(-MAPLE[i][0] * o, MAPLE[i][1] * o); }
			x.closePath();
			x.fill();
			x.beginPath();
			x.moveTo(0, -o * 0.85); x.lineTo(0, o * 1.1);
			x.moveTo(0, o * 0.35); x.lineTo(o * 0.6, -o * 0.35);
			x.moveTo(0, o * 0.35); x.lineTo(-o * 0.6, -o * 0.35);
			x.moveTo(0, o * 0.5); x.lineTo(o * 0.55, o * 0.15);
			x.moveTo(0, o * 0.5); x.lineTo(-o * 0.55, o * 0.15);
			x.stroke();
		} else {
			var r = o * 0.95;
			x.moveTo(0, -r);
			x.bezierCurveTo(r * 0.95, -r * 0.5, r * 0.7, r * 0.5, 0, r);
			x.bezierCurveTo(-r * 0.7, r * 0.5, -r * 0.95, -r * 0.5, 0, -r);
			x.fill();
			x.beginPath();
			x.moveTo(0, -r * 0.9); x.lineTo(0, r * 1.15);
			for (var k = -1; k <= 1; k += 2) {
				x.moveTo(0, -r * 0.3); x.lineTo(k * r * 0.45, -r * 0.55);
				x.moveTo(0, r * 0.1); x.lineTo(k * r * 0.5, -r * 0.1);
				x.moveTo(0, r * 0.45); x.lineTo(k * r * 0.4, r * 0.3);
			}
			x.stroke();
		}
		return c;
	}

	/* ---------- Coins, banknotes, lucky envelopes ---------- */
	function coinSprite() {
		var s = 64, c = makeCanvas(s), x = c.getContext('2d'), r = 29;
		x.translate(s / 2, s / 2);
		var g = x.createRadialGradient(-8, -10, 2, 0, 0, r);
		g.addColorStop(0, '#fff6c2');
		g.addColorStop(0.45, '#ffca28');
		g.addColorStop(1, '#c98a00');
		x.fillStyle = g;
		x.beginPath(); x.arc(0, 0, r, 0, Math.PI * 2); x.fill();
		x.strokeStyle = '#b07800'; x.lineWidth = 2.5;
		x.beginPath(); x.arc(0, 0, r - 1.5, 0, Math.PI * 2); x.stroke();
		x.strokeStyle = 'rgba(160,100,0,.7)'; x.lineWidth = 1.5;
		x.beginPath(); x.arc(0, 0, r * 0.72, 0, Math.PI * 2); x.stroke();
		// Square hole like an ancient coin — a symbol of fortune.
		x.fillStyle = '#8d5a00';
		x.fillRect(-6, -6, 12, 12);
		x.fillStyle = 'rgba(255,255,255,.6)';
		x.beginPath(); x.ellipse(-11, -12, 6, 3, -0.6, 0, Math.PI * 2); x.fill();
		return c;
	}

	function billSprite(tone) {
		var s = 64, c = makeCanvas(s), x = c.getContext('2d'), w = 58, h = 30;
		var col = tone ? ['#81c784', '#43a047', '#1b5e20', '#c8e6c9'] : ['#90caf9', '#42a5f5', '#0d47a1', '#e3f2fd'];
		x.translate(s / 2, s / 2);
		var g = x.createLinearGradient(-w / 2, -h / 2, w / 2, h / 2);
		g.addColorStop(0, col[0]); g.addColorStop(1, col[1]);
		x.fillStyle = g;
		x.fillRect(-w / 2, -h / 2, w, h);
		x.strokeStyle = col[2]; x.lineWidth = 1.5;
		x.strokeRect(-w / 2 + 3, -h / 2 + 3, w - 6, h - 6);
		x.fillStyle = col[3];
		x.beginPath(); x.ellipse(0, 0, 8, 10, 0, 0, Math.PI * 2); x.fill();
		x.strokeStyle = col[2]; x.lineWidth = 1.2;
		x.beginPath(); x.ellipse(0, 0, 5, 7, 0, 0, Math.PI * 2); x.stroke();
		x.fillStyle = col[2];
		x.fillRect(-w / 2 + 6, -h / 2 + 6, 7, 5);
		x.fillRect(w / 2 - 13, h / 2 - 11, 7, 5);
		return c;
	}

	function lixiSprite() {
		var s = 64, c = makeCanvas(s), x = c.getContext('2d'), w = 36, h = 52;
		x.translate(s / 2, s / 2);
		var g = x.createLinearGradient(-w / 2, -h / 2, w / 2, h / 2);
		g.addColorStop(0, '#ff3d3d'); g.addColorStop(1, '#b00000');
		x.fillStyle = g;
		x.fillRect(-w / 2, -h / 2, w, h);
		x.strokeStyle = '#ffd54f'; x.lineWidth = 1.4;
		x.strokeRect(-w / 2 + 3, -h / 2 + 3, w - 6, h - 6);
		x.beginPath(); x.moveTo(-w / 2 + 3, -h / 2 + 3); x.lineTo(0, -h / 2 + 17); x.lineTo(w / 2 - 3, -h / 2 + 3); x.stroke();
		var cg = x.createRadialGradient(-2, 4, 1, 0, 7, 9);
		cg.addColorStop(0, '#fff3b0'); cg.addColorStop(1, '#e0a800');
		x.fillStyle = cg;
		x.beginPath(); x.arc(0, 7, 8, 0, Math.PI * 2); x.fill();
		x.fillStyle = '#b71c1c';
		x.fillRect(-2.5, 4.5, 5, 5);
		return c;
	}

	/* ---------- Active effects list ---------- */
	var FX = [];
	(function () {
		var ok = ['snow', 'petal', 'leaf', 'money'];
		var list = cfg.fx || [];
		for (var i = 0; i < list.length; i++) {
			if (ok.indexOf(list[i]) > -1 && FX.indexOf(list[i]) < 0) { FX.push(list[i]); }
		}
	})();

	function buildSprites() {
		if (sprites) { return; }
		sprites = {};
		if (FX.indexOf('snow') > -1) {
			if (cfg.snowStyle === 'real') {
				sprites.dot = dotSprite();
				sprites.crystal = crystalSprite();
			} else {
				sprites.glyph = glyphSprite();
			}
		}
		if (FX.indexOf('petal') > -1) {
			var kinds = cfg.petal === 'mai' || cfg.petal === 'dao' ? [cfg.petal] : ['mai', 'dao'];
			sprites.petals = [];
			sprites.flowers = [];
			for (var i = 0; i < kinds.length; i++) {
				sprites.petals.push(petalSprite(kinds[i], false));
				sprites.flowers.push(petalSprite(kinds[i], true));
			}
		}
		if (FX.indexOf('leaf') > -1) {
			sprites.leaves = [];
			for (var h = 0; h < LEAF_HUES.length; h++) {
				if (cfg.leaf !== 'oval') { sprites.leaves.push(leafSprite(LEAF_HUES[h], true)); }
				if (cfg.leaf !== 'maple') { sprites.leaves.push(leafSprite(LEAF_HUES[h], false)); }
			}
		}
		if (FX.indexOf('money') > -1) {
			sprites.coin = coinSprite();
			sprites.bills = [billSprite(1), billSprite(0)];
			sprites.lixi = lixiSprite();
		}
	}

	function rand(a, b) {
		return a + Math.random() * (b - a);
	}
	function pick(arr) {
		return arr[(Math.random() * arr.length) | 0];
	}

	function spawn(f, fromTop) {
		var sp = cfg.speed || 1, wind = cfg.wind | 0;
		f.spin = false;
		f.flutter = false;
		f.fmin = 0.15;
		var kind = f.fx;

		if (kind === 'snow' && cfg.snowStyle !== 'real') {
			f.sp = sprites.glyph;
			f.s = (cfg.charSize | 0) * rand(1.3, 1.6);
			f.vy = rand(45, 110) * sp;
			f.amp = rand(4, 20);
			f.ps = rand(1.2, 4);
			f.a = rand(0.75, 1);
		} else if (kind === 'snow') {
			var roll = Math.random();
			if (roll < 0.55) {
				f.sp = sprites.dot; f.s = rand(3, 6); f.vy = rand(22, 45) * sp; f.a = rand(0.45, 0.85);
			} else if (roll < 0.87) {
				f.sp = sprites.dot; f.s = rand(6, 12); f.vy = rand(40, 80) * sp; f.a = rand(0.6, 1);
			} else {
				f.sp = sprites.crystal; f.s = rand(14, 26); f.vy = rand(55, 100) * sp; f.a = rand(0.75, 1);
				f.spin = true; f.rot = rand(0, 6.28); f.vr = rand(-0.8, 0.8);
			}
			f.amp = rand(6, 26);
			f.ps = rand(0.5, 1.6);
		} else if (kind === 'petal') {
			// Whole flowers + large veined petals: fall slowly, spin and flip realistically.
			var whole = Math.random() < 0.42;
			f.sp = whole ? pick(sprites.flowers) : pick(sprites.petals);
			f.s = whole ? rand(20, 30) : rand(17, 26);
			f.vy = rand(28, 62) * sp;
			f.a = 1;
			f.amp = rand(18, 45);
			f.ps = rand(0.6, 1.4);
			f.spin = true; f.rot = rand(0, 6.28); f.vr = rand(-1.8, 1.8);
			f.flutter = !whole; f.fl = rand(0, 6.28); f.fs = rand(1.2, 3); f.fmin = 0.35;
		} else if (kind === 'leaf') {
			f.sp = pick(sprites.leaves);
			f.s = rand(22, 36);
			f.vy = rand(35, 80) * sp;
			f.a = 1;
			f.amp = rand(25, 55);
			f.ps = rand(0.5, 1.2);
			f.spin = true; f.rot = rand(0, 6.28); f.vr = rand(-1.5, 1.5);
			f.flutter = true; f.fl = rand(0, 6.28); f.fs = rand(0.8, 2); f.fmin = 0.4;
		} else { // money
			var m = cfg.money, r2 = Math.random();
			var type = m === 'coin' ? 'coin' : m === 'bill' ? 'bill' : m === 'lixi' ? (r2 < 0.55 ? 'lixi' : 'coin') : (r2 < 0.5 ? 'coin' : 'bill');
			f.a = 1;
			f.spin = true;
			f.flutter = true;
			f.fl = rand(0, 6.28);
			if (type === 'coin') {
				// Heavy coins: fall fast and flip continuously.
				f.sp = sprites.coin; f.s = rand(18, 28); f.vy = rand(80, 140) * sp;
				f.amp = rand(4, 12); f.ps = rand(1, 2); f.rot = rand(-0.4, 0.4); f.vr = rand(-0.6, 0.6);
				f.fs = rand(4, 8); f.fmin = 0.08;
			} else if (type === 'bill') {
				f.sp = pick(sprites.bills); f.s = rand(34, 48); f.vy = rand(45, 90) * sp;
				f.amp = rand(20, 40); f.ps = rand(0.6, 1.3); f.rot = rand(0, 6.28); f.vr = rand(-1.2, 1.2);
				f.fs = rand(1.5, 3.5); f.fmin = 0.2;
			} else {
				f.sp = sprites.lixi; f.s = rand(26, 36); f.vy = rand(55, 100) * sp;
				f.amp = rand(12, 26); f.ps = rand(0.8, 1.5); f.rot = rand(-0.5, 0.5); f.vr = rand(-0.9, 0.9);
				f.fs = rand(1.5, 3); f.fmin = 0.25;
			}
		}
		f.vx = wind ? wind * rand(8, 14) * (0.5 + f.s / 24) : 0;
		f.ph = rand(0, 6.28);
		f.kx = f.ky = 0;
		f.x = rand(-20, W + 20);
		f.y = fromTop ? -f.s - rand(0, 60) : rand(-f.s, H);
		f.dead = false;
		return f;
	}

	function resize() {
		if (!canvas) { return; }
		W = root.clientWidth || w.innerWidth;
		H = root.clientHeight || w.innerHeight;
		var ratio = Math.min(w.devicePixelRatio || 1, lowEnd ? 1 : 1.5);
		if (W * H * ratio * ratio > 4e6) {
			ratio = Math.max(1, Math.sqrt(4e6 / (W * H)));
		}
		dpr = ratio;
		canvas.width = Math.round(W * dpr);
		canvas.height = Math.round(H * dpr);
		ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
	}

	function frame(t) {
		raf = w.requestAnimationFrame(frame);
		if (!last) { last = t; return; }
		var el = t - last;
		if (el < frameMin) { return; }
		last = t;
		var dt = Math.min(el, 100) / 1000;

		if (endAt && !ending && Date.now() >= endAt) {
			ending = true;
		}

		var useMouse = cfg.interaction && (t - mouse.t) < 1500;
		var decay = Math.pow(0.03, dt);
		var alive = 0;

		ctx.clearRect(0, 0, W, H);

		for (var i = 0; i < flakes.length; i++) {
			var f = flakes[i];
			if (f.dead) { continue; }
			alive++;

			f.ph += f.ps * dt;
			f.y += (f.vy + f.ky) * dt;
			f.x += (f.vx + f.kx + Math.cos(f.ph) * f.amp) * dt;

			if (useMouse) {
				var dx = f.x - mouse.x, dy = f.y - mouse.y, d2 = dx * dx + dy * dy;
				if (d2 < 8100 && d2 > 1) {
					var dist = Math.sqrt(d2), k = (1 - dist / 90) * 900 * dt;
					f.kx += dx / dist * k;
					f.ky += dy / dist * k;
				}
			}
			if (f.kx || f.ky) {
				f.kx *= decay; f.ky *= decay;
				if (f.kx < 0.5 && f.kx > -0.5) { f.kx = 0; }
				if (f.ky < 0.5 && f.ky > -0.5) { f.ky = 0; }
			}

			if (f.y > H + f.s) {
				if (ending) { f.dead = true; continue; }
				spawn(f, true);
			}
			if (f.x < -40) { f.x = W + 30; } else if (f.x > W + 40) { f.x = -30; }

			var s = f.s, h = s / 2;
			ctx.globalAlpha = f.a;
			if (f.spin) {
				f.rot += f.vr * dt;
				var c = Math.cos(f.rot), n = Math.sin(f.rot), fx = 1;
				if (f.flutter) {
					f.fl += f.fs * dt;
					fx = Math.cos(f.fl);
					if (fx > -f.fmin && fx < f.fmin) { fx = fx < 0 ? -f.fmin : f.fmin; }
				}
				ctx.setTransform(c * fx * dpr, n * fx * dpr, -n * dpr, c * dpr, f.x * dpr, f.y * dpr);
				ctx.drawImage(f.sp, -h, -h, s, s);
				ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
			} else {
				ctx.drawImage(f.sp, f.x - h, f.y - h, s, s);
			}
		}
		ctx.globalAlpha = 1;

		if (ending && alive === 0) {
			stopFall(true);
		}
	}

	function play() {
		if (!fall.on || raf || d.hidden) { return; }
		last = 0;
		raf = w.requestAnimationFrame(frame);
	}
	function pause() {
		if (raf) { w.cancelAnimationFrame(raf); raf = 0; }
	}

	var resizeTimer = 0;

	function startFall() {
		if (fall.on || !fallOk) { return; }
		var c = layer('canvas');
		var x = c.getContext && c.getContext('2d');
		if (!x) { c.parentNode.removeChild(c); maybeDropRoot(); return; }
		canvas = c;
		ctx = x;
		fall.on = true;
		resize();
		buildSprites();
		flakes = [];
		// Split the amount evenly between active effects.
		for (var i = 0; i < count; i++) { flakes.push(spawn({ fx: FX[i % FX.length] }, false)); }
		ending = false;
		endAt = cfg.duration > 0 ? Date.now() + cfg.duration * 1000 : 0;
		darkOn();

		fall.bag.on(w, 'resize', function () {
			clearTimeout(resizeTimer);
			resizeTimer = setTimeout(resize, 200);
		}, { passive: true });
		fall.bag.on(d, 'visibilitychange', function () {
			if (d.hidden) { pause(); } else { play(); }
		});
		if (cfg.interaction && mq('(hover: hover) and (pointer: fine)')) {
			fall.bag.on(w, 'mousemove', function (e) {
				mouse.x = e.clientX; mouse.y = e.clientY; mouse.t = w.performance ? w.performance.now() : 0;
			}, { passive: true });
		}
		play();
	}

	function stopFall(finished) {
		if (!fall.on) { return; }
		fall.on = false;
		darkOff(); // snow over → site back to normal
		pause();
		fall.bag.off();
		clearTimeout(resizeTimer);
		var c = canvas;
		canvas = ctx = null;
		flakes = [];
		fadeRemove(c, maybeDropRoot);
		// Finished after "falling duration": if nothing is left to toggle, remove the button too.
		if (finished && !(decor.on && !scopeSnowOnly)) {
			fallOk = false;
			removeBtn();
		}
	}

	/* ================================================================== *
	 * Visitor on/off button
	 * ================================================================== */
	var btn = null;

	function isActive() {
		return scopeSnowOnly ? fall.on : (fall.on || decor.on);
	}

	function updateBtn() {
		if (!btn) { return; }
		var on = isActive();
		var label = on ? cfg.i18n.off : cfg.i18n.on;
		btn.setAttribute('aria-label', label);
		btn.title = label;
		btn.classList.toggle('is-off', !on);
	}

	function removeBtn() {
		if (btn && btn.parentNode) { btn.parentNode.removeChild(btn); }
		btn = null;
	}

	function turnOn() {
		setUserOff(false);
		startFall();
		if (!scopeSnowOnly) { showDecor(); }
		updateBtn();
	}
	function turnOff() {
		setUserOff(true);
		stopFall(false);
		if (!scopeSnowOnly) { hideDecor(); }
		updateBtn();
	}

	function makeBtn() {
		if (!cfg.toggle || btn) { return; }
		// Only show the button when there is something to turn off on this device.
		var hasTarget = scopeSnowOnly ? fallOk : (fallOk || decorVisibleHere());
		if (!hasTarget) { return; }
		injectCss();
		btn = d.createElement('button');
		btn.type = 'button';
		btn.id = 'atdse-btn';
		var ICON = { snow: '\u2744\uFE0E', petal: '\u273F', leaf: '\uD83C\uDF42', money: '\uD83D\uDCB0' };
		btn.textContent = ICON[FX[0]] || '\u2744\uFE0E';
		btn.addEventListener('click', function () {
			if (isActive()) { turnOff(); } else { turnOn(); }
		});
		d.body.appendChild(btn);
		updateBtn();
	}

	/* ------------------------------------------------------------------ *
	 * Boot
	 * ------------------------------------------------------------------ */
	var booted = false;
	function boot() {
		if (booted || !d.body) { return; }
		booted = true;
		var userOff = isUserOff() && !cfg.preview;

		// Decorations: always shown if the button only turns off falling effects.
		if (!userOff || scopeSnowOnly) { showDecor(); }
		if (!userOff) { startFall(); }
		makeBtn();
	}

	// Developer API: atdse.start() / .stop() / .toggle() plus per-layer control.
	w.atdse = {
		start: turnOn,
		stop: turnOff,
		toggle: function () { if (isActive()) { turnOff(); } else { turnOn(); } },
		fall: { start: function () { startFall(); updateBtn(); }, stop: function () { stopFall(false); updateBtn(); } },
		decor: { show: function () { showDecor(); updateBtn(); }, hide: function () { hideDecor(); updateBtn(); } }
	};

	function idle() {
		if (w.requestIdleCallback) { w.requestIdleCallback(boot, { timeout: 2000 }); } else { setTimeout(boot, 200); }
	}
	if (d.readyState === 'complete') {
		idle();
	} else {
		w.addEventListener('load', idle);
		setTimeout(boot, 6000); // fallback if the load event is held up by third-party resources
	}
})(window, document);
