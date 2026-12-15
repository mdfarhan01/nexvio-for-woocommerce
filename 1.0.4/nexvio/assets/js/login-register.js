/* Nexvio – Login & Register: view switching, AJAX forms and the My Account popup. */
(function () {
	'use strict';

	var cfg = window.NEXVIO_LR || {};
	var i18n = cfg.i18n || {};
	var FOCUSABLE = 'a[href],button:not([disabled]),input:not([disabled]):not([type="hidden"]):not([tabindex="-1"]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex="-1"])';
	var pop = null;
	var lastFocus = null;

	function qs(s, r) { return (r || document).querySelector(s); }
	function qsa(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
	function visible(el) { return !!(el.offsetWidth || el.offsetHeight || el.getClientRects().length); }

	/* ------------------------------------------------------------ switching */
	function go(wrap, name) {
		var target = null;
		qsa('.nxlr-view', wrap).forEach(function (v) {
			var on = v.getAttribute('data-view') === name;
			if (on) {
				target = v;
			}
			v.hidden = !on;
		});
		if (!target) {
			return;
		}
		var msg = qs('.nxlr__msg', target);
		if (msg) {
			msg.hidden = true;
			msg.textContent = '';
		}
		qsa('.nxlr__f.has-error', target).forEach(function (f) { f.classList.remove('has-error'); });
		qsa('.nxlr__err', target).forEach(function (e) { e.textContent = ''; });
		if (pop && pop.contains(wrap)) {
			var title = qs('.nxlr__title', target);
			if (title && title.id) {
				pop.setAttribute('aria-labelledby', title.id);
				pop.removeAttribute('aria-label');
			}
			var first = qs('.nxlr__input', target);
			if (first) {
				setTimeout(function () { first.focus({ preventScroll: true }); }, 30);
			}
		}
	}

	/* ---------------------------------------------------------------- forms */
	function showMsg(form, text, ok) {
		var box = qs('.nxlr__msg', form.closest('.nxlr'));
		if (!box) {
			return;
		}
		box.textContent = text;
		box.className = 'nxlr__msg ' + (ok ? 'nxlr__msg--ok' : 'nxlr__msg--err');
		box.hidden = false;
	}

	function clearErrors(form) {
		qsa('.nxlr__f', form).forEach(function (f) {
			f.classList.remove('has-error');
			var e = qs('.nxlr__err', f);
			if (e) {
				e.textContent = '';
			}
		});
	}

	function setErrors(form, errors) {
		var firstInput = null;
		Object.keys(errors || {}).forEach(function (name) {
			var f = qs('[data-field="' + name + '"]', form);
			if (!f) {
				return;
			}
			f.classList.add('has-error');
			var e = qs('.nxlr__err', f);
			if (e) {
				e.textContent = errors[name];
			}
			if (!firstInput) {
				firstInput = qs('input,select,textarea', f);
			}
		});
		if (firstInput) {
			firstInput.focus({ preventScroll: false });
		}
	}

	function finish(form, data) {
		var wrap = form.closest('.nxlr-wrap');
		if (data.logged_in || (data.redirect && !data.hasOwnProperty('logged_in'))) {
			showMsg(form, data.message, true);
			if (pop) {
				closePop(true);
			}
			var url = data.redirect || window.location.href;
			var here = window.location.href.split('#')[0];
			if (url.split('#')[0] === here) {
				window.location.reload();
			} else {
				window.location.href = url;
			}
			return;
		}
		showMsg(form, data.message, true);
		if (form.closest('.nxlr').getAttribute('data-nxlr-form') === 'register' && wrap) {
			form.reset();
			setTimeout(function () { go(wrap, 'login'); showMsg(qs('form', qs('.nxlr-view[data-view="login"]', wrap)), data.message, true); }, 1400);
		}
	}

	function submit(form) {
		var btn = qs('.nxlr__btn', form);
		var label = qs('.nxlr__btn-t', btn);
		var original = label ? label.textContent : '';
		clearErrors(form);
		var box = qs('.nxlr__msg', form.closest('.nxlr'));
		if (box) {
			box.hidden = true;
		}
		btn.disabled = true;
		btn.classList.add('is-busy');
		if (label && i18n.working) {
			label.textContent = i18n.working;
		}
		fetch(cfg.ajax, { method: 'POST', credentials: 'same-origin', body: new FormData(form) })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var d = (res && res.data) || {};
				if (res && res.success) {
					finish(form, d);
				} else {
					showMsg(form, d.message || i18n.error, false);
					setErrors(form, d.errors);
				}
			})
			.catch(function () { showMsg(form, i18n.error, false); })
			.then(function () {
				btn.disabled = false;
				btn.classList.remove('is-busy');
				if (label) {
					label.textContent = original;
				}
			});
	}

	document.addEventListener('submit', function (e) {
		var form = e.target;
		if (form.classList && form.classList.contains('nxlr__form')) {
			e.preventDefault();
			submit(form);
		}
	});

	document.addEventListener('click', function (e) {
		var g = e.target.closest ? e.target.closest('[data-nxlr-go]') : null;
		if (g) {
			var wrap = g.closest('.nxlr-wrap');
			if (wrap) {
				e.preventDefault();
				go(wrap, g.getAttribute('data-nxlr-go'));
			}
			return;
		}
		if (pop && e.target.closest && e.target.closest('[data-nxlr-close]') && pop.contains(e.target)) {
			e.preventDefault();
			closePop();
		}
	});

	/* ---------------------------------------------------------------- popup */
	function lock(on) {
		var html = document.documentElement;
		if (on) {
			var sw = window.innerWidth - html.clientWidth;
			html.classList.add('nxlr-lock');
			if (sw > 0) {
				document.body.style.paddingRight = sw + 'px';
			}
		} else {
			html.classList.remove('nxlr-lock');
			document.body.style.paddingRight = '';
		}
	}

	function openPop(view) {
		if (!pop || !pop.hidden) {
			return;
		}
		lastFocus = document.activeElement;
		pop.hidden = false;
		lock(true);
		var wrap = qs('.nxlr-wrap', pop);
		if (wrap) {
			go(wrap, view === 'register' && qs('.nxlr-view[data-view="register"]', wrap) ? 'register' : 'login');
		}
		requestAnimationFrame(function () {
			requestAnimationFrame(function () { pop.classList.add('is-open'); });
		});
	}

	function closePop(now) {
		if (!pop || pop.hidden) {
			return;
		}
		pop.classList.remove('is-open');
		var done = function () {
			pop.hidden = true;
			lock(false);
			if (lastFocus && lastFocus.focus) {
				try { lastFocus.focus({ preventScroll: true }); } catch (x) { /* ignore */ }
			}
		};
		if (now || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			done();
		} else {
			setTimeout(done, 260);
		}
	}

	document.addEventListener('keydown', function (e) {
		if (!pop || pop.hidden) {
			return;
		}
		if (e.key === 'Escape') {
			e.preventDefault();
			closePop();
			return;
		}
		if (e.key === 'Tab') {
			var list = qsa(FOCUSABLE, pop).filter(visible);
			if (!list.length) {
				return;
			}
			var first = list[0];
			var last = list[list.length - 1];
			if (e.shiftKey && (document.activeElement === first || !pop.contains(document.activeElement))) {
				e.preventDefault();
				last.focus();
			} else if (!e.shiftKey && document.activeElement === last) {
				e.preventDefault();
				first.focus();
			}
		}
	});

	function hashView() {
		var h = window.location.hash;
		return h === '#nexvio-login' ? 'login' : (h === '#nexvio-register' ? 'register' : '');
	}

	function init() {
		pop = document.getElementById('nxlr-pop');
		var v = hashView();
		if (pop && v) {
			setTimeout(function () { openPop(v); }, 120);
		}
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}

	/* a link or button with data-nxlr-open (or href="#nexvio-login" / "#nexvio-register") opens the popup */
	document.addEventListener('click', function (e) {
		if (!pop || !e.target.closest) {
			return;
		}
		var o = e.target.closest('[data-nxlr-open],a[href="#nexvio-login"],a[href="#nexvio-register"]');
		if (o) {
			e.preventDefault();
			var v = o.getAttribute('data-nxlr-open') || (o.getAttribute('href') === '#nexvio-register' ? 'register' : 'login');
			openPop(v);
		}
	});

	/* ------------------------------------------------ Login / Register button */
	function btnLabel(b, loggedIn) {
		var t = qs('.nxlr-lbtn__t', b);
		if (t) {
			t.textContent = b.getAttribute(loggedIn ? 'data-in' : 'data-out') || t.textContent;
		}
	}

	function btnApply(b, loggedIn, nonce) {
		var st = loggedIn ? 'in' : 'out';
		var btn = qs('.nxlr-lbtn__btn', b);
		b.setAttribute('data-state', st);
		btnLabel(b, loggedIn);
		if (nonce) {
			b.setAttribute('data-nonce', nonce);
		}
		var show = b.getAttribute(loggedIn ? 'data-show-in' : 'data-show-out') === 'yes';
		var on = b.getAttribute(loggedIn ? 'data-logout-on' : 'data-login-on') === 'yes';
		b.hidden = !show;
		if (btn) {
			btn.disabled = !on;
			if (on) {
				btn.removeAttribute('aria-disabled');
			} else {
				btn.setAttribute('aria-disabled', 'true');
			}
		}
	}

	function btnSync() {
		var list = qsa('[data-nxlr-btn]:not([data-nxlr-preview])');
		if (!list.length || !cfg.ajax) {
			return;
		}
		var body = new FormData();
		body.append('action', 'nexvio_lr_state');
		fetch(cfg.ajax, { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (res && res.success) {
					list.forEach(function (b) { btnApply(b, !!res.data.logged_in, res.data.nonce); });
				}
			})
			.catch(function () { /* keep the server-rendered state */ });
	}

	function btnLogin(b) {
		var action = b.getAttribute('data-action');
		var url = b.getAttribute('data-url') || b.getAttribute('data-account');
		if (action === 'open') {
			var inline = qs('.nxlr-wrap--inline');
			if (inline) {
				inline.scrollIntoView({ behavior: 'smooth', block: 'center' });
				var f = qs('.nxlr-view:not([hidden]) .nxlr__input', inline);
				if (f) {
					setTimeout(function () { f.focus({ preventScroll: true }); }, 350);
				}
				return;
			}
			if (pop) {
				openPop('login');
				return;
			}
			url = b.getAttribute('data-account');
		}
		if (url) {
			window.location.href = url;
		}
	}

	function btnLogout(b) {
		var btn = qs('.nxlr-lbtn__btn', b);
		var body = new FormData();
		body.append('action', 'nexvio_lr_logout');
		body.append('nonce', b.getAttribute('data-nonce') || '');
		body.append('redirect', b.getAttribute('data-logout-redirect') || '');
		btn.disabled = true;
		btn.classList.add('is-busy');
		fetch(cfg.ajax, { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (res && res.success) {
					var url = (res.data && res.data.redirect) || window.location.href;
					if (url.split('#')[0] === window.location.href.split('#')[0]) {
						window.location.reload();
					} else {
						window.location.href = url;
					}
					return;
				}
				btn.disabled = false;
				btn.classList.remove('is-busy');
				window.alert((res && res.data && res.data.message) || i18n.error);
			})
			.catch(function () {
				btn.disabled = false;
				btn.classList.remove('is-busy');
				window.alert(i18n.error);
			});
	}

	document.addEventListener('click', function (e) {
		var btn = e.target.closest ? e.target.closest('.nxlr-lbtn__btn') : null;
		if (!btn || btn.disabled) {
			return;
		}
		var b = btn.closest('[data-nxlr-btn]');
		if (!b || b.hasAttribute('data-nxlr-preview')) {
			return;
		}
		e.preventDefault();
		if (b.getAttribute('data-state') === 'in') {
			btnLogout(b);
		} else {
			btnLogin(b);
		}
	});

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', btnSync);
	} else {
		btnSync();
	}
}());
