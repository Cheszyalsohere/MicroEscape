(function () {
	'use strict';
	if (!window.PRC) return;
	var cfg = window.PRC, t = cfg.i18n;
	var history = [];
	var busy = false;

	function el(tag, cls, text) {
		var n = document.createElement(tag);
		if (cls) n.className = cls;
		if (text != null) n.textContent = text;
		return n;
	}

	// Markdown minimal & aman: escape dulu, baru **tebal** dan daftar "- ".
	function render(text) {
		var esc = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
		esc = esc.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
		esc = esc.replace(/(^|[^*\w])\*(?!\s)([^*\n]+?)\*(?!\w)/g, '$1<em>$2</em>');
		var lines = esc.split(/\n/), html = '', inList = false;
		lines.forEach(function (line) {
			var m = line.match(/^\s*(?:[-*•]|\d+\.)\s+(.*)$/);
			if (m) {
				if (!inList) { html += '<ul>'; inList = true; }
				html += '<li>' + m[1] + '</li>';
			} else {
				if (inList) { html += '</ul>'; inList = false; }
				if (line.trim()) html += '<p>' + line + '</p>';
			}
		});
		if (inList) html += '</ul>';
		return html;
	}

	var root = el('div', 'prc');
	var toggle = el('button', 'prc-toggle');
	toggle.type = 'button';
	toggle.setAttribute('aria-label', t.open);
	toggle.setAttribute('aria-expanded', 'false');
	toggle.innerHTML = '<svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M4 4h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H9l-5 4v-4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm3 6a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm5 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm5 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg>';

	var panel = el('section', 'prc-panel');
	panel.setAttribute('role', 'dialog');
	panel.setAttribute('aria-label', t.title);
	panel.hidden = true;

	var head = el('header', 'prc-head');
	var headText = el('div');
	headText.appendChild(el('strong', null, t.title));
	headText.appendChild(el('span', null, t.subtitle));
	var close = el('button', 'prc-close', '×');
	close.type = 'button';
	close.setAttribute('aria-label', t.close);
	head.appendChild(headText);
	head.appendChild(close);

	var log = el('div', 'prc-log');
	log.setAttribute('aria-live', 'polite');

	var chips = el('div', 'prc-chips');
	t.suggestions.forEach(function (s) {
		var c = el('button', 'prc-chip', s);
		c.type = 'button';
		c.addEventListener('click', function () { send(s); });
		chips.appendChild(c);
	});

	var form = el('form', 'prc-form');
	var input = el('input');
	input.type = 'text';
	input.maxLength = 500;
	input.placeholder = t.placeholder;
	input.setAttribute('aria-label', t.placeholder);
	var btn = el('button', 'prc-send', t.send);
	btn.type = 'submit';
	form.appendChild(input);
	form.appendChild(btn);

	panel.appendChild(head);
	panel.appendChild(log);
	panel.appendChild(chips);
	panel.appendChild(form);
	root.appendChild(panel);
	root.appendChild(toggle);
	document.body.appendChild(root);

	function addMsg(role, text, sources) {
		var m = el('div', 'prc-msg prc-' + role);
		var bubble = el('div', 'prc-bubble');
		if (role === 'bot') bubble.innerHTML = render(text); else bubble.textContent = text;
		m.appendChild(bubble);
		if (sources && sources.length) {
			var s = el('div', 'prc-sources');
			s.appendChild(el('span', null, t.sources + ': '));
			sources.forEach(function (src, i) {
				var a = el('a', null, src.title);
				a.href = src.url;
				s.appendChild(a);
				if (i < sources.length - 1) s.appendChild(document.createTextNode(' · '));
			});
			m.appendChild(s);
		}
		log.appendChild(m);
		log.scrollTop = log.scrollHeight;
		return m;
	}

	function setOpen(open) {
		panel.hidden = !open;
		toggle.setAttribute('aria-expanded', String(open));
		root.classList.toggle('is-open', open);
		if (open) {
			if (!log.childElementCount) addMsg('bot', t.greeting);
			input.focus();
		}
	}

	toggle.addEventListener('click', function () { setOpen(panel.hidden); });
	close.addEventListener('click', function () { setOpen(false); toggle.focus(); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) setOpen(false); });

	// Tombol mana pun di halaman dengan atribut data-open-chat membuka chat.
	// Kalau atributnya berisi teks (misal data-open-chat="Aku lagi bosan"), teks itu langsung dikirim.
	document.addEventListener('click', function (e) {
		var trigger = e.target.closest ? e.target.closest('[data-open-chat]') : null;
		if (!trigger) return;
		e.preventDefault();
		setOpen(true);
		var preset = trigger.getAttribute('data-open-chat');
		if (preset) send(preset);
	});

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		send(input.value);
	});

	function send(text) {
		text = (text || '').trim();
		if (!text || busy) return;
		busy = true;
		btn.disabled = true;
		chips.hidden = true;
		input.value = '';
		addMsg('user', text);
		var typing = addMsg('bot', '…');
		typing.classList.add('prc-typing');

		fetch(cfg.endpoint, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': cfg.nonce },
			credentials: 'same-origin',
			body: JSON.stringify({ message: text, lang: cfg.lang, history: history })
		})
			.then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
			.then(function (res) {
				typing.remove();
				if (!res.ok) throw new Error(res.d && res.d.message ? res.d.message : t.error);
				addMsg('bot', res.d.answer, res.d.sources);
				history.push({ role: 'user', content: text }, { role: 'assistant', content: res.d.answer });
				history = history.slice(-6);
			})
			.catch(function (err) {
				typing.remove();
				addMsg('bot', err && err.message ? err.message : t.error).classList.add('prc-error');
			})
			.finally(function () {
				busy = false;
				btn.disabled = false;
				input.focus();
			});
	}
})();
