/**
 * Fibrodreamz front-end scripts (no dependencies).
 */
(function () {
	'use strict';

	var FDX = window.FD || { ajax: '/wp-admin/admin-ajax.php', i18n: {} };
	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
	var body = document.body;

	function track(name, params) {
		if (typeof window.gtag === 'function') {
			window.gtag('event', name, params || {});
		}
	}

	/* ---------- Sticky header shadow ---------- */
	var header = $('#site-header');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 10); };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* ---------- Mobile navigation ---------- */
	var navToggle = $('[data-nav-toggle]');
	function closeNav() {
		body.classList.remove('nav-open');
		if (navToggle) { navToggle.setAttribute('aria-expanded', 'false'); }
	}
	if (navToggle) {
		navToggle.addEventListener('click', function () {
			var open = body.classList.toggle('nav-open');
			navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('click', function (e) {
			if (body.classList.contains('nav-open') && !e.target.closest('.main-nav') && !e.target.closest('[data-nav-toggle]')) {
				closeNav();
			}
		});
	}
	$$('.submenu-toggle').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			var sub = btn.parentElement.querySelector('.sub-menu');
			if (!sub) { return; }
			var open = sub.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeNav();
			closeFilters();
			closeChat();
			body.classList.remove('search-open');
		}
	});

	/* ---------- Mobile search toggle ---------- */
	var searchToggle = $('[data-search-toggle]');
	if (searchToggle) {
		searchToggle.addEventListener('click', function () {
			var open = body.classList.toggle('search-open');
			if (open) {
				var input = $('#fd-header-search');
				if (input) { input.focus(); }
			}
		});
	}

	/* ---------- Live product search ---------- */
	$$('[data-live-search]').forEach(function (form) {
		var input = form.querySelector('input[type="search"]');
		var box = form.querySelector('[data-live-results]');
		if (!input || !box) { return; }
		var timer, last = '', ctrl;

		function hide() { box.hidden = true; box.innerHTML = ''; }
		function esc(s) {
			var d = document.createElement('div');
			d.textContent = s == null ? '' : String(s);
			return d.innerHTML;
		}

		input.addEventListener('input', function () {
			clearTimeout(timer);
			var q = input.value.trim();
			if (q.length < 2) { hide(); return; }
			timer = setTimeout(function () {
				if (q === last) { return; }
				last = q;
				if (ctrl && ctrl.abort) { ctrl.abort(); }
				ctrl = window.AbortController ? new AbortController() : null;
				fetch(FDX.ajax + '?action=fd_live_search&q=' + encodeURIComponent(q), ctrl ? { signal: ctrl.signal } : {})
					.then(function (r) { return r.json(); })
					.then(function (res) {
						if (!res || !res.success) { hide(); return; }
						var html = '';
						if (!res.data.length) {
							html = '<div class="lr-empty">' + esc(FDX.i18n.noResults) + '</div>';
						} else {
							res.data.forEach(function (p) {
								html += '<a href="' + esc(p.url) + '">' +
									(p.img ? '<img src="' + esc(p.img) + '" alt="">' : '<span class="lr-ph"></span>') +
									'<span class="lr-title">' + esc(p.title) + '</span>' +
									(p.price ? '<span class="lr-price">' + esc(p.price) + (p.mrp ? '<del>' + esc(p.mrp) + '</del>' : '') + '</span>' : '') +
									'</a>';
							});
							html += '<a class="lr-all" href="' + esc(form.action + '?s=' + encodeURIComponent(q) + '&post_type=fd_product') + '">' + esc(FDX.i18n.viewAll) + ' →</a>';
						}
						box.innerHTML = html;
						box.hidden = false;
					})
					.catch(function () {});
			}, 250);
		});

		input.addEventListener('keydown', function (e) {
			var links = $$('a', box);
			if (box.hidden || !links.length) { return; }
			var idx = links.indexOf(document.activeElement);
			if (e.key === 'ArrowDown') { e.preventDefault(); links[Math.min(idx + 1, links.length - 1)].focus(); }
		});
		box.addEventListener('keydown', function (e) {
			var links = $$('a', box);
			var idx = links.indexOf(document.activeElement);
			if (e.key === 'ArrowDown') { e.preventDefault(); if (links[idx + 1]) { links[idx + 1].focus(); } }
			if (e.key === 'ArrowUp') { e.preventDefault(); if (idx <= 0) { input.focus(); } else { links[idx - 1].focus(); } }
		});
		document.addEventListener('click', function (e) {
			if (!form.contains(e.target)) { hide(); }
		});
		form.addEventListener('submit', function () { track('search', { search_term: input.value }); });
	});

	/* ---------- Hero slider ---------- */
	$$('[data-slider]').forEach(function (slider) {
		var slides = $$('.hero__slide', slider);
		var dots = $$('[data-slider-dot]', slider);
		if (slides.length < 2) { return; }
		var current = 0, timer;
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		function go(i) {
			current = (i + slides.length) % slides.length;
			slides.forEach(function (s, n) {
				var on = n === current;
				s.classList.toggle('is-active', on);
				s.setAttribute('aria-hidden', on ? 'false' : 'true');
				$$('a, button', s).forEach(function (el) { el.tabIndex = on ? 0 : -1; });
			});
			dots.forEach(function (d, n) {
				d.classList.toggle('is-active', n === current);
				d.setAttribute('aria-selected', n === current ? 'true' : 'false');
			});
		}
		function play() { if (!reduce) { stop(); timer = setInterval(function () { go(current + 1); }, 6000); } }
		function stop() { clearInterval(timer); }

		var prev = $('[data-slider-prev]', slider), next = $('[data-slider-next]', slider);
		if (prev) { prev.addEventListener('click', function () { go(current - 1); play(); }); }
		if (next) { next.addEventListener('click', function () { go(current + 1); play(); }); }
		dots.forEach(function (d) {
			d.addEventListener('click', function () { go(parseInt(d.getAttribute('data-slider-dot'), 10)); play(); });
		});
		slider.addEventListener('mouseenter', stop);
		slider.addEventListener('mouseleave', play);
		slider.addEventListener('focusin', stop);

		// Swipe.
		var x0 = null;
		slider.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		slider.addEventListener('touchend', function (e) {
			if (x0 === null) { return; }
			var dx = e.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 40) { go(current + (dx < 0 ? 1 : -1)); play(); }
			x0 = null;
		});
		document.addEventListener('visibilitychange', function () { if (document.hidden) { stop(); } else { play(); } });
		go(0);
		play();
	});

	/* ---------- Product gallery ---------- */
	$$('[data-gallery]').forEach(function (g) {
		var slides = $$('[data-gallery-slide]', g);
		var thumbs = $$('[data-gallery-thumb]', g);
		function show(i) {
			slides.forEach(function (s, n) {
				s.hidden = n !== i;
				s.classList.toggle('is-active', n === i);
				s.classList.remove('is-zoom');
			});
			thumbs.forEach(function (t, n) {
				t.classList.toggle('is-active', n === i);
				t.setAttribute('aria-selected', n === i ? 'true' : 'false');
			});
		}
		thumbs.forEach(function (t) {
			t.addEventListener('click', function () { show(parseInt(t.getAttribute('data-gallery-thumb'), 10)); });
		});
		// Hover zoom on desktop; click opens full image in new tab.
		if (window.matchMedia && window.matchMedia('(hover: hover)').matches) {
			slides.forEach(function (s) {
				var img = s.querySelector('img');
				if (!img) { return; }
				s.addEventListener('mousemove', function (e) {
					var r = s.getBoundingClientRect();
					img.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
					s.classList.add('is-zoom');
				});
				s.addEventListener('mouseleave', function () { s.classList.remove('is-zoom'); });
			});
		}
		// Swipe between images.
		var main = $('.gallery__main', g), x0 = null;
		if (main && slides.length > 1) {
			main.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
			main.addEventListener('touchend', function (e) {
				if (x0 === null) { return; }
				var dx = e.changedTouches[0].clientX - x0;
				var cur = slides.findIndex(function (s) { return !s.hidden; });
				if (Math.abs(dx) > 40) { show((cur + (dx < 0 ? 1 : -1) + slides.length) % slides.length); }
				x0 = null;
			});
		}
	});

	/* ---------- Tabs ---------- */
	$$('[data-tabs]').forEach(function (wrap) {
		var tabs = $$('[data-tab]', wrap);
		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				tabs.forEach(function (t) {
					var on = t === tab;
					t.classList.toggle('is-active', on);
					t.setAttribute('aria-selected', on ? 'true' : 'false');
					var panel = document.getElementById('panel-' + t.getAttribute('data-tab'));
					if (panel) { panel.hidden = !on; }
				});
			});
		});
	});

	/* ---------- Product filters ---------- */
	var filterForm = $('[data-filters]');
	function closeFilters() {
		body.classList.remove('filters-open');
	}
	if (filterForm) {
		$$('[data-autosubmit]', filterForm).forEach(function (el) {
			el.addEventListener('change', function () {
				// On mobile let people tick several boxes, then press Apply.
				if (window.innerWidth > 1024) { filterForm.submit(); }
			});
		});
		var sort = $('[data-sort]');
		var sortHidden = $('[data-sort-hidden]', filterForm);
		if (sort && sortHidden) {
			sort.addEventListener('change', function () {
				sortHidden.value = sort.value;
				filterForm.submit();
			});
		}
		$$('[data-price]', filterForm).forEach(function (chip) {
			chip.addEventListener('click', function () {
				var parts = chip.getAttribute('data-price').split('-');
				filterForm.querySelector('[name="min"]').value = parts[0] === '0' ? '' : parts[0];
				filterForm.querySelector('[name="max"]').value = parts[1] || '';
				filterForm.submit();
			});
		});
		// Don't send empty params – keeps URLs tidy.
		filterForm.addEventListener('submit', function () {
			$$('input, select', filterForm).forEach(function (el) {
				if ((el.type === 'search' || el.type === 'number' || el.type === 'hidden') && !el.value) { el.disabled = true; }
				if (el.name === 'sort' && el.value === 'popular') { el.disabled = true; }
			});
		});
		$$('[data-filters-open]').forEach(function (b) {
			b.addEventListener('click', function () {
				body.classList.add('filters-open');
				var first = filterForm.querySelector('input');
				if (first) { first.focus(); }
			});
		});
		$$('[data-filters-close]').forEach(function (b) { b.addEventListener('click', closeFilters); });
	}

	/* ---------- Captcha refresh (fresh question on every page view; works with page caching) ---------- */
	function refreshCaptcha(wrap) {
		var btn = wrap.querySelector('[data-captcha-refresh]');
		if (btn) { btn.classList.add('is-spin'); setTimeout(function () { btn.classList.remove('is-spin'); }, 600); }
		return fetch(FDX.ajax + '?action=fd_captcha&_=' + Date.now(), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (!res || !res.success) { return; }
				wrap.querySelector('[data-captcha-q]').textContent = res.data.question;
				wrap.querySelector('[data-captcha-token]').value = res.data.token;
				var a = wrap.querySelector('input[name="fd_cap_answer"]');
				if (a) { a.value = ''; }
			})
			.catch(function () {});
	}
	$$('[data-captcha]').forEach(function (wrap) {
		refreshCaptcha(wrap);
		var btn = wrap.querySelector('[data-captcha-refresh]');
		if (btn) { btn.addEventListener('click', function () { refreshCaptcha(wrap); }); }
	});

	/* ---------- Forms: timestamp, sending state, wholesale type, file name ---------- */
	$$('[data-fd-form]').forEach(function (form) {
		var ts = form.querySelector('input[name="fd_ts"]');
		if (ts) { ts.value = Math.floor(Date.now() / 1000); }
		form.addEventListener('submit', function () {
			form.classList.add('is-sending');
			var btn = form.querySelector('[type="submit"]');
			if (btn) { btn.dataset.label = btn.innerHTML; btn.textContent = FDX.i18n.sending || 'Sending…'; }
			var type = form.querySelector('input[name="fd_form"]');
			track('generate_lead', { form: type ? type.value : '' });
		});
	});
	// Re-enable forms when navigating back (bfcache).
	window.addEventListener('pageshow', function () {
		$$('[data-fd-form].is-sending').forEach(function (form) {
			form.classList.remove('is-sending');
			var btn = form.querySelector('[type="submit"]');
			if (btn && btn.dataset.label) { btn.innerHTML = btn.dataset.label; }
		});
	});
	$$('[data-wholesale-type]').forEach(function (a) {
		a.addEventListener('click', function (e) {
			var sel = document.getElementById('fd-ws-enquiry_type');
			if (!sel) { return; }
			e.preventDefault();
			sel.value = a.getAttribute('data-wholesale-type');
			var target = document.getElementById('enquiry');
			if (target) { target.scrollIntoView({ behavior: 'smooth' }); }
			setTimeout(function () { var n = document.getElementById('fd-ws-name'); if (n) { n.focus({ preventScroll: true }); } }, 500);
		});
	});
	$$('[data-file-input]').forEach(function (input) {
		input.addEventListener('change', function () {
			var label = input.closest('.file-input').querySelector('[data-file-name]');
			if (label && input.files && input.files[0]) {
				var f = input.files[0];
				label.textContent = f.name + (f.size > 2 * 1024 * 1024 ? ' – too large (max 2 MB)' : '');
			}
		});
	});

	/* ---------- Location filter tabs ---------- */
	$$('[data-loc-tabs]').forEach(function (wrap) {
		var btns = $$('[data-loc-filter]', wrap);
		btns.forEach(function (b) {
			b.addEventListener('click', function () {
				var f = b.getAttribute('data-loc-filter');
				btns.forEach(function (x) {
					x.classList.toggle('is-active', x === b);
					x.setAttribute('aria-selected', x === b ? 'true' : 'false');
				});
				$$('[data-loc-type]').forEach(function (loc) {
					loc.hidden = f !== 'all' && loc.getAttribute('data-loc-type') !== f;
				});
			});
		});
	});

	/* ---------- Analytics click tracking ---------- */
	document.addEventListener('click', function (e) {
		var a = e.target.closest('[data-track], a[href^="tel:"], a[href^="mailto:"]');
		if (!a) { return; }
		var href = a.getAttribute('href') || '';
		if (a.hasAttribute('data-track')) { track(a.getAttribute('data-track'), { link_url: href }); }
		else if (href.indexOf('tel:') === 0) { track('phone_click', { link_url: href }); }
		else if (href.indexOf('mailto:') === 0) { track('email_click', { link_url: href }); }
	});

	/* ---------- Support chat window ---------- */
	var chat = $('#fd-chat');
	var chatOpenBtn = $('[data-chat-open]');
	function openChat() {
		if (!chat) { return; }
		chat.hidden = false;
		body.classList.add('chat-open');
		if (chatOpenBtn) { chatOpenBtn.setAttribute('aria-expanded', 'true'); }
		var ts = chat.querySelector('input[name="fd_ts"]');
		if (ts && !ts.value) { ts.value = Math.floor(Date.now() / 1000); }
		var first = chat.querySelector('input[name="name"]');
		if (first) { setTimeout(function () { first.focus(); }, 50); }
		track('chat_open');
	}
	function closeChat() {
		if (!chat || chat.hidden) { return; }
		chat.hidden = true;
		body.classList.remove('chat-open');
		if (chatOpenBtn) { chatOpenBtn.setAttribute('aria-expanded', 'false'); chatOpenBtn.focus(); }
	}
	if (chat) {
		if (chatOpenBtn) { chatOpenBtn.addEventListener('click', openChat); }
		$$('[data-chat-close]', chat).forEach(function (b) { b.addEventListener('click', closeChat); });

		var log = $('[data-chat-log]', chat);
		var cform = $('[data-chat-form]', chat);
		var msg = cform.querySelector('textarea[name="message"]');

		function addMsg(text, who) {
			var d = document.createElement('div');
			d.className = 'fd-chat__msg fd-chat__msg--' + who;
			d.textContent = text;
			log.appendChild(d);
			log.scrollTop = log.scrollHeight;
		}

		$$('[data-chat-topic]', chat).forEach(function (chip) {
			chip.addEventListener('click', function () {
				msg.value = chip.getAttribute('data-chat-topic');
				msg.focus();
			});
		});

		var waBtn = $('[data-chat-wa]', chat);
		if (waBtn) {
			waBtn.addEventListener('click', function () {
				var name = cform.querySelector('[name="name"]').value.trim();
				var text = (name ? 'Hi, I am ' + name + '. ' : 'Hi, ') + (msg.value.trim() || 'I have a question about your products.');
				track('whatsapp_click', { source: 'chat' });
				window.open('https://wa.me/' + FDX.whatsapp + '?text=' + encodeURIComponent(text), '_blank', 'noopener');
			});
		}

		cform.addEventListener('submit', function (e) {
			e.preventDefault();
			var fd = new FormData(cform);
			var name = (fd.get('name') || '').trim();
			var phone = (fd.get('phone') || '').trim();
			var text = (fd.get('message') || '').trim();
			if (!name || !phone || !text) {
				cform.reportValidity ? cform.reportValidity() : null;
				return;
			}
			addMsg(text, 'me');
			fd.append('action', 'fd_chat');
			fd.append('page', window.location.href);
			var btn = cform.querySelector('[type="submit"]');
			btn.disabled = true;
			fetch(FDX.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (res) {
					addMsg(res && res.data && res.data.message ? res.data.message : FDX.i18n.error, 'bot');
					if (res && res.success) { msg.value = ''; track('generate_lead', { form: 'chat' }); }
				})
				.catch(function () { addMsg(FDX.i18n.error, 'bot'); })
				.then(function () { btn.disabled = false; });
		});
	}
})();
