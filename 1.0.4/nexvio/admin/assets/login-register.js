/* Nexvio – Login & Register dashboard tab */
(function ($) {
	'use strict';

	var D = window.NEXVIO_LR_ADMIN;
	var root = document.getElementById('nxlra');
	if (!D || !root) {
		return;
	}
	var T = D.i18n || {};
	var types = D.types || {};
	var form = document.getElementById('nxlra-form');
	var list = document.getElementById('nxlra-fields');
	var fields = JSON.parse(JSON.stringify(D.fields || []));
	var timer = null;
	var previewData = null;
	var view = 'login';
	var size = 'desktop';
	var icons = { text: 'editor-textcolor', email: 'email-alt', password: 'lock', number: 'editor-ol', phone: 'phone', textarea: 'text-page', select: 'arrow-down-alt2', radio: 'marker', checkbox: 'yes', date: 'calendar-alt', url: 'admin-links' };

	function esc(s) {
		return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}
	function slug(s) {
		return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '');
	}
	function field(name) {
		return form.querySelector('[name="' + name + '"]');
	}
	function val(name) {
		var el = field(name);
		return el ? el.value : '';
	}
	function yes(name) {
		var el = field(name);
		return el && el.checked ? 'yes' : 'no';
	}

	/* ---------------------------------------------------------------- preview */
	var frame = document.getElementById('nxlra-frame');
	var wrap = document.getElementById('nxlra-frame-wrap');
	var ready = false;

	function config() {
		var th = form.querySelector('input[name="nxlr[theme]"]:checked');
		var cfg = {
			enabled: yes('nxlr[enabled]'),
			popup: yes('nxlr[popup]'),
			register_enabled: 'yes',
			theme: th ? th.value : 'light',
			main_color: val('nxlr[main_color]'),
			login_tpl: val('nxlr[login_tpl]'),
			register_tpl: val('nxlr[register_tpl]'),
			fields: cleanFields()
		};
		['login', 'register'].forEach(function (f) {
			cfg[f] = {};
			['title', 'subtitle', 'button', 'side_title', 'side_text', 'color'].forEach(function (k) {
				cfg[f][k] = val('nxlr[' + f + '][' + k + ']');
			});
		});
		return cfg;
	}

	function fit() {
		if (!frame || !wrap) {
			return;
		}
		var W = size === 'mobile' ? 400 : 900;
		var H = size === 'mobile' ? 760 : 720;
		var avail = wrap.clientWidth || 380;
		var sc = Math.min(1, avail / W);
		frame.style.width = W + 'px';
		frame.style.height = H + 'px';
		frame.style.transform = 'scale(' + sc + ')';
		wrap.style.height = Math.round(H * sc) + 'px';
	}

	function paint() {
		if (!ready || !previewData) {
			return;
		}
		var d = frame.contentDocument;
		var r = d && d.getElementById('r');
		if (r) {
			r.innerHTML = previewData[view] || '';
		}
	}

	function requestPreview() {
		var body = new URLSearchParams();
		body.append('action', 'nexvio_lr_preview');
		body.append('nonce', D.nonce);
		body.append('config', JSON.stringify(config()));
		fetch(D.ajax, { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (res && res.success) {
					previewData = res.data;
					paint();
				}
			})
			.catch(function () {});
	}

	function schedule() {
		clearTimeout(timer);
		timer = setTimeout(requestPreview, 180);
	}

	function setView(v) {
		view = v;
		document.querySelectorAll('.nxlra-pvbar [data-pv]').forEach(function (b) {
			b.setAttribute('aria-pressed', b.getAttribute('data-pv') === v ? 'true' : 'false');
		});
		fit();
		paint();
	}

	if (frame) {
		frame.srcdoc = '<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="' + D.css + '"><style>html,body{margin:0}body{padding:28px;min-height:100vh;box-sizing:border-box;display:flex;align-items:center;justify-content:center;background:#e9edf6;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}#r{width:100%;display:flex;justify-content:center}.nxlr{max-width:100%}</style></head><body><div id="r"></div></body></html>';
		frame.addEventListener('load', function () {
			ready = true;
			var d = frame.contentDocument;
			d.addEventListener('submit', function (e) { e.preventDefault(); });
			d.addEventListener('click', function (e) {
				if (e.target.closest && e.target.closest('a,button')) {
					e.preventDefault();
				}
			});
			paint();
		});
		fit();
		window.addEventListener('resize', fit);
	}

	document.querySelectorAll('.nxlra-pvbar [data-pv]').forEach(function (b) {
		b.addEventListener('click', function () { setView(b.getAttribute('data-pv')); });
	});
	document.querySelectorAll('.nxlra-pvbar [data-size]').forEach(function (b) {
		b.addEventListener('click', function () {
			size = b.getAttribute('data-size');
			document.querySelectorAll('.nxlra-pvbar [data-size]').forEach(function (x) {
				x.setAttribute('aria-pressed', x === b ? 'true' : 'false');
			});
			fit();
		});
	});

	/* ------------------------------------------------------------------- tabs */
	var tabs = document.querySelectorAll('.nexvio-subtabs a[data-tab]');
	function showTab(t) {
		tabs.forEach(function (a) {
			var on = a.getAttribute('data-tab') === t;
			a.classList.toggle('is-active', on);
			a.setAttribute('aria-selected', on ? 'true' : 'false');
		});
		root.querySelectorAll('.nxlra-panel').forEach(function (p) {
			p.hidden = p.getAttribute('data-panel') !== t;
		});
		document.getElementById('nxlra-tab').value = t;
		setView(t === 'register' ? 'register' : 'login');
	}
	tabs.forEach(function (a) {
		a.addEventListener('click', function (e) {
			e.preventDefault();
			showTab(a.getAttribute('data-tab'));
		});
	});

	/* -------------------------------------------------------------- templates */
	function setTpl(key, n) {
		var input = document.getElementById(key === 'login_tpl' ? 'nxlra-login-tpl' : 'nxlra-register-tpl');
		input.value = n;
		document.querySelectorAll('.nxlra-grid[data-for="' + key + '"] .nxlra-card').forEach(function (c) {
			var on = c.getAttribute('data-tpl') === String(n);
			c.classList.toggle('is-on', on);
			c.setAttribute('aria-checked', on ? 'true' : 'false');
		});
		document.querySelectorAll('.nxlra-use[data-for="' + key + '"]').forEach(function (b) {
			b.setAttribute('aria-pressed', b.getAttribute('data-tpl') === String(n) ? 'true' : 'false');
		});
		setView(key === 'login_tpl' ? 'login' : 'register');
		schedule();
	}
	document.querySelectorAll('.nxlra-grid').forEach(function (g) {
		g.addEventListener('click', function (e) {
			var c = e.target.closest('.nxlra-card');
			if (c) {
				setTpl(g.getAttribute('data-for'), c.getAttribute('data-tpl'));
			}
		});
	});
	document.querySelectorAll('.nxlra-use').forEach(function (b) {
		b.addEventListener('click', function () { setTpl(b.getAttribute('data-for'), b.getAttribute('data-tpl')); });
	});

	/* ----------------------------------------------------------------- colours */
	function applyAccent(c) {
		if (/^#[0-9a-f]{3,6}$/i.test(c)) {
			root.style.setProperty('--nxlra-accent', c);
		}
	}
	var main = document.getElementById('nxlr-main_color');
	if (main && $.fn.wpColorPicker) {
		$(main).wpColorPicker({
			change: function (e, ui) { applyAccent(ui.color.toString()); setTimeout(schedule, 30); },
			clear: function () { applyAccent(main.getAttribute('data-default-color')); setTimeout(schedule, 30); }
		});
		applyAccent(main.value);
	}
	document.querySelectorAll('#nxlra-look .nexvio-swatch').forEach(function (b) {
		b.addEventListener('click', function () {
			var c = b.getAttribute('data-colour');
			if ($.fn.wpColorPicker && main) {
				$(main).wpColorPicker('color', c);
			} else if (main) {
				main.value = c;
			}
			applyAccent(c);
			schedule();
		});
	});
	document.querySelectorAll('.nxlra-ownc').forEach(function (i) {
		if ($.fn.wpColorPicker) {
			$(i).wpColorPicker({
				defaultColor: false,
				change: function () { setTimeout(schedule, 30); },
				clear: function () { setTimeout(schedule, 30); }
			});
		}
	});
	form.addEventListener('input', function (e) {
		if (e.target.hasAttribute('data-nxlr-live')) {
			schedule();
		}
	});
	form.addEventListener('change', function (e) {
		var n = e.target.name || '';
		if (n === 'nxlr[theme]') {
			schedule();
		}
	});

	/* ---------------------------------------------------------- field builder */
	function locked(f) {
		return f.name === 'user_email';
	}
	function summary(f) {
		var s = (types[f.type] || f.type) + ' · ' + f.name;
		if (+f.required) {
			s += ' · ' + T.required;
		}
		return s;
	}
	function uniqueName(base, skip) {
		var n = base || 'field';
		var i = 2;
		var used = fields.filter(function (x) { return x !== skip; }).map(function (x) { return x.name; });
		while (used.indexOf(n) !== -1) {
			n = base + '_' + i++;
		}
		return n;
	}
	function inputRow(k, label, value, extra) {
		extra = extra || {};
		return '<div class="nxlra-fb__cell' + (extra.wide ? ' is-wide' : '') + '"><label>' + esc(label) + '</label><input type="text" data-k="' + k + '" value="' + esc(value) + '"' + (extra.ro ? ' readonly' : '') + '>' + (extra.help ? '<small>' + esc(extra.help) + '</small>' : '') + '</div>';
	}
	function build(f, i) {
		var li = document.createElement('li');
		li.className = 'nexvio-fb__item nxlra-fb' + (f._open ? ' is-open' : '') + (+f.enabled ? '' : ' is-off');
		li.setAttribute('data-i', i);
		var lk = locked(f);
		var hasOpts = ['select', 'radio', 'checkbox'].indexOf(f.type) !== -1;
		var typeOpts = Object.keys(types).map(function (k) {
			return '<option value="' + k + '"' + (k === f.type ? ' selected' : '') + '>' + esc(types[k]) + '</option>';
		}).join('');
		li.innerHTML =
			'<div class="nexvio-fb__head">' +
			'<span class="nexvio-fb__grip dashicons dashicons-menu" title="' + esc(T.drag) + '" aria-hidden="true"></span>' +
			'<span class="nexvio-fb__icon dashicons dashicons-' + (icons[f.type] || 'forms') + '" aria-hidden="true"></span>' +
			'<div class="nexvio-fb__titles"><input type="text" class="nexvio-fb__label" data-k="label" value="' + esc(f.label) + '" aria-label="' + esc(T.label) + '"><span class="nexvio-fb__type" data-sum>' + esc(summary(f)) + '</span></div>' +
			'<div class="nexvio-fb__tools">' +
			'<label class="nexvio-toggle nxlra-mini" title="' + esc(T.enabled) + '"><input type="checkbox" data-k="enabled"' + (+f.enabled ? ' checked' : '') + (lk ? ' disabled' : '') + '><span class="screen-reader-text">' + esc(T.enabled) + '</span></label>' +
			'<button type="button" class="nexvio-fb__tool" data-act="up" aria-label="' + esc(T.up) + '"' + (i === 0 ? ' disabled' : '') + '><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>' +
			'<button type="button" class="nexvio-fb__tool" data-act="down" aria-label="' + esc(T.down) + '"' + (i === fields.length - 1 ? ' disabled' : '') + '><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>' +
			'<button type="button" class="nexvio-fb__tool" data-act="edit" aria-expanded="' + (f._open ? 'true' : 'false') + '">' + esc(f._open ? T.close : T.edit) + '</button>' +
			(lk ? '' : '<button type="button" class="nexvio-fb__tool" data-act="del" aria-label="' + esc(T.remove) + '"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button>') +
			'</div></div>' +
			'<div class="nxlra-fb__body"' + (f._open ? '' : ' hidden') + '>' +
			(lk ? '<p class="nxlra-fb__note">' + esc(T.locked) + '</p>' : '') +
			'<div class="nxlra-fb__grid">' +
			inputRow('name', T.name, f.name, { ro: lk, help: T.nameHelp }) +
			'<div class="nxlra-fb__cell"><label>' + esc(T.type) + '</label><select data-k="type"' + (lk || f.name === 'user_pass' || f.name === 'user_login' ? ' disabled' : '') + '>' + typeOpts + '</select></div>' +
			inputRow('placeholder', T.placeholder, f.placeholder) +
			(f.type === 'password' ? '' : inputRow('default', T['default'], f['default'])) +
			inputRow('help', T.help, f.help, { wide: true }) +
			(hasOpts ? '<div class="nxlra-fb__cell is-wide"><label>' + esc(T.options) + '</label><textarea data-k="options" rows="4">' + esc(f.options) + '</textarea><small>' + esc(T.optionsHelp) + '</small></div>' : '') +
			'</div><div class="nxlra-fb__checks">' +
			'<label><input type="checkbox" data-k="required"' + (+f.required ? ' checked' : '') + (lk ? ' disabled' : '') + '> ' + esc(T.required) + '</label>' +
			'</div></div>';
		return li;
	}
	function render() {
		list.innerHTML = '';
		if (!fields.length) {
			list.innerHTML = '<li class="nexvio-fb__empty">' + esc(T.empty) + '</li>';
			return;
		}
		fields.forEach(function (f, i) { list.appendChild(build(f, i)); });
	}
	function cleanFields() {
		return fields.map(function (f) {
			var o = {};
			Object.keys(f).forEach(function (k) {
				if (k.charAt(0) !== '_') {
					o[k] = f[k];
				}
			});
			return o;
		});
	}
	function move(from, to) {
		if (from === to || to < 0 || to >= fields.length) {
			return;
		}
		var x = fields.splice(from, 1)[0];
		fields.splice(to, 0, x);
		render();
		schedule();
	}

	function onEdit(e) {
		var t = e.target;
		var k = t.getAttribute && t.getAttribute('data-k');
		var li = t.closest && t.closest('li[data-i]');
		if (!k || !li) {
			return;
		}
		var f = fields[+li.getAttribute('data-i')];
		if (!f) {
			return;
		}
		if (t.type === 'checkbox') {
			f[k] = t.checked ? 1 : 0;
		} else {
			f[k] = t.value;
		}
		if (k === 'label' && !f._nameTouched && !locked(f) && f.name !== 'user_pass') {
			f.name = uniqueName(slug(f.label) || 'field', f);
			var n = li.querySelector('[data-k="name"]');
			if (n) {
				n.value = f.name;
			}
		}
		if (k === 'name') {
			f._nameTouched = true;
		}
		if (k === 'enabled') {
			li.classList.toggle('is-off', !+f.enabled);
		}
		var s = li.querySelector('[data-sum]');
		if (s) {
			s.textContent = summary(f);
		}
		if (e.type === 'change' && (k === 'type')) {
			f.confirm = 0;
			if (f.type === 'password') {
				f.options = '';
			}
			render();
		}
		schedule();
	}
	list.addEventListener('input', onEdit);
	list.addEventListener('change', onEdit);
	list.addEventListener('focusout', function (e) {
		var t = e.target;
		if (t.getAttribute && t.getAttribute('data-k') === 'name') {
			var li = t.closest('li[data-i]');
			var f = fields[+li.getAttribute('data-i')];
			if (f && !locked(f)) {
				f.name = uniqueName(slug(t.value) || 'field', f);
				t.value = f.name;
				var s = li.querySelector('[data-sum]');
				if (s) {
					s.textContent = summary(f);
				}
				schedule();
			}
		}
	});
	list.addEventListener('click', function (e) {
		var b = e.target.closest('[data-act]');
		if (!b) {
			return;
		}
		var li = b.closest('li[data-i]');
		var i = +li.getAttribute('data-i');
		var act = b.getAttribute('data-act');
		if (act === 'up') {
			move(i, i - 1);
		} else if (act === 'down') {
			move(i, i + 1);
		} else if (act === 'edit') {
			fields[i]._open = !fields[i]._open;
			render();
		} else if (act === 'del') {
			if (window.confirm(T.confirmDel)) {
				fields.splice(i, 1);
				render();
				schedule();
			}
		}
	});

	/* drag and drop */
	var dragI = null;
	list.addEventListener('mousedown', function (e) {
		var g = e.target.closest('.nexvio-fb__grip');
		if (g) {
			g.closest('li').draggable = true;
		}
	});
	list.addEventListener('dragstart', function (e) {
		var li = e.target.closest && e.target.closest('li[data-i]');
		if (!li) {
			return;
		}
		dragI = +li.getAttribute('data-i');
		li.classList.add('is-drag');
		e.dataTransfer.effectAllowed = 'move';
		try { e.dataTransfer.setData('text/plain', String(dragI)); } catch (x) { /* old browsers */ }
	});
	list.addEventListener('dragover', function (e) {
		if (dragI === null) {
			return;
		}
		e.preventDefault();
		var li = e.target.closest('li[data-i]');
		list.querySelectorAll('.is-over').forEach(function (x) { x.classList.remove('is-over'); });
		if (li) {
			li.classList.add('is-over');
		}
	});
	list.addEventListener('drop', function (e) {
		e.preventDefault();
		var li = e.target.closest('li[data-i]');
		if (li && dragI !== null) {
			move(dragI, +li.getAttribute('data-i'));
		}
		dragI = null;
	});
	list.addEventListener('dragend', function () {
		dragI = null;
		render();
	});

	/* add */
	var addBtn = document.getElementById('nxlra-add');
	var palette = document.getElementById('nxlra-palette');
	addBtn.addEventListener('click', function () {
		palette.hidden = !palette.hidden;
		addBtn.setAttribute('aria-expanded', palette.hidden ? 'false' : 'true');
	});
	palette.addEventListener('click', function (e) {
		var b = e.target.closest('[data-add]');
		if (!b) {
			return;
		}
		var type = b.getAttribute('data-add');
		var label = types[type] || T.newField;
		fields.forEach(function (f) { f._open = false; });
		fields.push({
			id: 'n' + Date.now(),
			label: label,
			name: uniqueName(slug(label), null),
			type: type,
			placeholder: '',
			required: 0,
			'default': '',
			help: '',
			options: ['select', 'radio', 'checkbox'].indexOf(type) !== -1 ? 'Option 1\nOption 2' : '',
			enabled: 1,
			confirm: 0,
			_open: true,
			_nameTouched: false
		});
		palette.hidden = true;
		addBtn.setAttribute('aria-expanded', 'false');
		render();
		schedule();
		var last = list.lastElementChild;
		if (last && last.scrollIntoView) {
			last.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
		}
	});

	/* save */
	form.addEventListener('submit', function (e) {
		var bad = -1;
		fields.forEach(function (f, i) {
			if (!/^[a-z0-9_]+$/.test(f.name || '') && bad < 0) {
				bad = i;
			}
		});
		if (bad >= 0) {
			e.preventDefault();
			showTab('register');
			fields[bad]._open = true;
			render();
			window.alert(T.saveErr);
			return;
		}
		document.getElementById('nxlra-fields-json').value = JSON.stringify(cleanFields());
	});

	/* start */
	fields.forEach(function (f) { f._nameTouched = true; });
	render();
	showTab(root.getAttribute('data-tab') || 'general');
	schedule();
}(window.jQuery));
