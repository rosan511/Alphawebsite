/* Payroll tax calculator: every employee's tax, monthly TDS and the company's deposits.
   Uses the same rules and sums as the salary calculator (window.alphaTax from tax-calculator.js).
   Everything runs in the browser: nothing typed or uploaded leaves the visitor's computer. */
(function () {
	var box = document.querySelector('[data-payroll]');
	if (!box || !window.alphaTax) { return; }
	var T = window.alphaTax, R = T.rules;
	var fmt = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 });
	var rs = function (n) { return 'Rs ' + fmt.format(Math.round(n)); };
	var plain = function (n) { return fmt.format(Math.round(n)); };
	var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };

	// Columns: key, heading in the template, kind.
	var COLS = [
		['name', 'Employee name', 'text'],
		['salary', 'Monthly gross salary', 'money'],
		['basic', 'Monthly basic salary (SSF)', 'money'],
		['fund', 'Fund (SSF / PF / None)', 'fund'],
		['own', 'Employee PF + CIT a month (PF)', 'money'],
		['emp', 'Employer PF a month (PF)', 'money'],
		['cit', 'Extra CIT a month (SSF)', 'money'],
		['bonus', 'Bonus a year', 'money'],
		['months', 'Months paid (1-12)', 'months'],
		['female', 'Woman, salary only income (Yes/No)', 'yes'],
		['life', 'Life insurance a year', 'money'],
		['health', 'Health insurance a year', 'money'],
		['house', 'House insurance a year', 'money'],
		['tuition', "Children's tuition fees a year", 'money'],
		['remote', 'Remote area (A/B/C/D/E)', 'remote']
	];
	var REMOTE = { a: 50000, b: 40000, c: 30000, d: 20000, e: 10000, ka: 50000, kha: 40000, ga: 30000, gha: 20000, nga: 10000 };
	var REMOTE_LABEL = { 0: '–', 50000: 'A', 40000: 'B', 30000: 'C', 20000: 'D', 10000: 'E' };

	var rows = [];
	var blank = function () { return { name: '', salary: 0, basic: 0, fund: 'none', own: 0, emp: 0, cit: 0, bonus: 0, months: 12, female: false, life: 0, health: 0, house: 0, tuition: 0, remote: 0 }; };
	var toNum = function (v) { var n = parseFloat(String(v == null ? '' : v).replace(/[^0-9.]/g, '')); return isFinite(n) && n > 0 ? n : 0; };

	// Turn one value from a file or a cell into what the sums need.
	function clean(key, v) {
		var s = String(v == null ? '' : v).trim();
		switch (key) {
			case 'name': return s;
			case 'fund': return /ssf|social/i.test(s) ? 'ssf' : (/pf|cit|provident|epf/i.test(s) ? 'pf' : 'none');
			case 'female': return /^(y|yes|true|1|ho|हो)/i.test(s);
			case 'months': var m = Math.round(toNum(s)); return m >= 1 && m <= 12 ? m : 12;
			case 'remote':
				var k = s.toLowerCase().replace(/[^a-z]/g, '').replace(/^category/, '');
				if (REMOTE[k]) { return REMOTE[k]; }
				var n = toNum(s); return REMOTE_LABEL[n] ? n : 0;
			default: return toNum(s);
		}
	}

	var tbody = box.querySelector('[data-rows]');
	var resBody = box.querySelector('[data-results]');
	var out = function (key, text) { box.querySelectorAll('[data-out="' + key + '"]').forEach(function (el) { el.textContent = text; }); };

	function cell(i, key, kind, v) {
		var id = 'pr-' + i + '-' + key;
		if (kind === 'text') { return '<input id="' + id + '" data-k="' + key + '" value="' + esc(v) + '" placeholder="Name" autocomplete="off">'; }
		if (kind === 'fund') {
			return '<select id="' + id + '" data-k="fund">' + [['ssf', 'SSF'], ['pf', 'PF / CIT'], ['none', 'None']].map(function (o) {
				return '<option value="' + o[0] + '"' + (v === o[0] ? ' selected' : '') + '>' + o[1] + '</option>'; }).join('') + '</select>';
		}
		if (kind === 'months') {
			var opts = ''; for (var m = 12; m >= 1; m--) { opts += '<option' + (v === m ? ' selected' : '') + '>' + m + '</option>'; }
			return '<select id="' + id + '" data-k="months">' + opts + '</select>';
		}
		if (kind === 'yes') { return '<input type="checkbox" id="' + id + '" data-k="female"' + (v ? ' checked' : '') + '>'; }
		if (kind === 'remote') {
			return '<select id="' + id + '" data-k="remote">' + [0, 50000, 40000, 30000, 20000, 10000].map(function (n) {
				return '<option value="' + n + '"' + (v === n ? ' selected' : '') + '>' + REMOTE_LABEL[n] + '</option>'; }).join('') + '</select>';
		}
		return '<input id="' + id + '" data-k="' + key + '" inputmode="numeric" value="' + (v ? plain(v) : '') + '" placeholder="0" autocomplete="off">';
	}

	function draw() {
		tbody.innerHTML = rows.map(function (r, i) {
			return '<tr data-i="' + i + '"><th scope="row">' + (i + 1) + '</th>' + COLS.map(function (c) {
				return '<td class="pr-' + c[2] + '" data-need="' + c[0] + '">' + cell(i, c[0], c[2], r[c[0]]) + '</td>';
			}).join('') + '<td><button type="button" class="payroll__x" data-del="' + i + '" aria-label="Remove row ' + (i + 1) + '">&times;</button></td></tr>';
		}).join('');
		calc();
	}

	function calc() {
		var t = { tds: 0, sst: 0, ssf: 0, ssfOwn: 0, pf: 0, cit: 0, cost: 0, tax: 0, taxSst: 0, gross: 0, take: 0, n: 0 };
		var html = '';
		rows.forEach(function (e, i) {
			// Grey out boxes that don't apply to this employee's fund.
			var tr = tbody.querySelector('tr[data-i="' + i + '"]');
			if (tr) {
				tr.querySelectorAll('[data-need]').forEach(function (td) {
					var k = td.getAttribute('data-need');
					td.classList.toggle('is-off', (k === 'basic' || k === 'cit') ? e.fund !== 'ssf' : ((k === 'own' || k === 'emp') ? e.fund !== 'pf' : false));
				});
			}
			if (!e.salary) { return; }
			var r = T.compute({ per: 12, fund: e.fund, months: e.months, salary: e.salary, bonus: e.bonus, basic: e.basic, cit: e.cit,
				own: e.own, emp: e.emp, life: e.life, health: e.health, house: e.house, tuition: e.tuition, remote: e.remote, female: e.female });
			e.result = r;
			var d = r.div;
			t.n++;
			t.tds += r.tax / d; t.sst += r.sst / d;
			t.tax += r.tax; t.taxSst += r.sst;
			t.gross += r.salary / d; t.take += r.take / d;
			t.cost += (r.salary + r.employer) / d;
			if (e.fund === 'ssf') { t.ssf += (r.ssfOwn + r.employer) / d; t.ssfOwn += r.ssfOwn / d; t.cit += e.cit; }
			else if (e.fund === 'pf') { t.pf += (r.own + r.employer) / d; }
			html += '<tr><th scope="row">' + esc(e.name || 'Employee ' + (i + 1)) + '</th><td>' + r.months + '</td><td>' + plain(r.income) + '</td><td>' + plain(r.taxable) +
				'</td><td>' + plain(r.tax) + '</td><td>' + plain(r.tax / d) + '</td><td>' + plain(r.sst / d) + '</td><td>' + plain((r.tax - r.sst) / d) + '</td><td>' + plain(r.take / d) + '</td></tr>';
		});
		resBody.innerHTML = html;
		out('count', t.n + (t.n === 1 ? ' employee' : ' employees'));
		out('tds', rs(t.tds));
		out('sst', rs(t.sst));
		out('rem', rs(t.tds - t.sst));
		out('ssf', rs(t.ssf));
		out('ssf-own', rs(t.ssfOwn));
		out('ssf-emp', rs(t.ssf - t.ssfOwn));
		out('pf', rs(t.pf));
		out('cit', rs(t.cit));
		out('cost', rs(t.cost));
		out('gross', rs(t.gross));
		out('take', rs(t.take));
		out('tax-year', rs(t.tax));
		out('sst-year', rs(t.taxSst));
		out('rem-year', rs(t.tax - t.taxSst));
		out('n-ssf-own', plain(t.ssfOwn)); out('n-ssf-emp', plain(t.ssf - t.ssfOwn)); out('n-pf', plain(t.pf)); out('n-cit', plain(t.cit));
		out('n-funds', plain(t.ssf + t.pf + t.cit)); out('n-gross', plain(t.gross)); out('n-take', plain(t.take)); out('n-cost', plain(t.cost));
		out('n-sst-year', plain(t.taxSst)); out('n-rem-year', plain(t.tax - t.taxSst)); out('n-tax-year', plain(t.tax));
		out('f-tds', plain(t.tds)); out('f-sst', plain(t.sst)); out('f-rem', plain(t.tds - t.sst)); out('f-take', plain(t.take)); out('f-tax', plain(t.tax));
		box.classList.toggle('is-empty', !t.n);
	}

	// Typing in the table.
	tbody.addEventListener('input', function (ev) {
		var el = ev.target, k = el.getAttribute('data-k'), tr = el.closest('tr');
		if (!k || !tr) { return; }
		var e = rows[+tr.getAttribute('data-i')];
		if (el.type === 'checkbox') { e[k] = el.checked; }
		else if (el.tagName === 'SELECT') { e[k] = k === 'fund' ? el.value : +el.value; }
		else if (k === 'name') { e.name = el.value; }
		else {
			var digits = el.value.replace(/[^0-9]/g, '').slice(0, 12);
			el.value = digits ? fmt.format(parseInt(digits, 10)) : '';
			e[k] = digits ? parseInt(digits, 10) : 0;
		}
		calc();
	});
	tbody.addEventListener('click', function (ev) {
		var b = ev.target.closest('[data-del]');
		if (!b) { return; }
		rows.splice(+b.getAttribute('data-del'), 1);
		if (!rows.length) { rows.push(blank()); }
		draw();
	});
	box.querySelector('[data-add]').addEventListener('click', function () {
		rows.push(blank()); draw();
		var last = tbody.querySelector('tr:last-child input'); if (last) { last.focus(); }
	});
	box.querySelector('[data-clear]').addEventListener('click', function () {
		if (rows.length > 1 && !window.confirm('Remove all employees from the table?')) { return; }
		rows = [blank()]; draw(); status('');
	});

	/* ---------- Reading an uploaded file ---------- */
	var statusEl = box.querySelector('[data-status]');
	function status(text, bad) { statusEl.textContent = text; statusEl.classList.toggle('is-bad', !!bad); }

	// Match a heading to a column, so files with moved or renamed columns still work.
	function keyFor(h) {
		h = String(h).toLowerCase();
		if (/name/.test(h)) { return 'name'; }
		if (/gross|salary a month|monthly salary/.test(h) && !/basic/.test(h)) { return 'salary'; }
		if (/basic/.test(h)) { return 'basic'; }
		if (/^fund|retirement/.test(h)) { return 'fund'; }
		if (/employer/.test(h)) { return 'emp'; }
		if (/employee pf|own/.test(h)) { return 'own'; }
		if (/cit/.test(h)) { return 'cit'; }
		if (/bonus/.test(h)) { return 'bonus'; }
		if (/month/.test(h)) { return 'months'; }
		if (/woman|female|women/.test(h)) { return 'female'; }
		if (/life/.test(h)) { return 'life'; }
		if (/health|medical/.test(h)) { return 'health'; }
		if (/house/.test(h)) { return 'house'; }
		if (/tuition|school|fee/.test(h)) { return 'tuition'; }
		if (/remote/.test(h)) { return 'remote'; }
		return null;
	}

	function load(table) {
		// Find the heading row: the first row that names at least three columns.
		var head = -1, map = [];
		for (var i = 0; i < Math.min(table.length, 15); i++) {
			var m = table[i].map(keyFor);
			if (m.filter(Boolean).length >= 3) { head = i; map = m; break; }
		}
		if (head < 0) { map = COLS.map(function (c) { return c[0]; }); }
		var list = [];
		table.slice(head + 1).forEach(function (line) {
			var e = blank();
			map.forEach(function (k, j) { if (k && j < line.length) { e[k] = clean(k, line[j]); } });
			if (e.salary > 0 && !/^example\s*:/i.test(e.name)) { list.push(e); }
		});
		if (!list.length) { status('No employees found. Check that the file uses our template and each row has a monthly gross salary (rows named "Example: …" are skipped).', true); return; }
		rows = list; draw();
		status(list.length + (list.length === 1 ? ' employee' : ' employees') + ' loaded. You can edit any figure in the table.');
		box.querySelector('[data-table]').scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function parseCsv(text) {
		text = text.replace(/^﻿/, '');
		var first = text.split(/\r?\n/)[0] || '';
		var sep = (first.match(/;/g) || []).length > (first.match(/,/g) || []).length ? ';' : ((first.match(/\t/g) || []).length > (first.match(/,/g) || []).length ? '\t' : ',');
		var out = [], row = [], f = '', q = false;
		for (var i = 0; i < text.length; i++) {
			var c = text[i];
			if (q) {
				if (c === '"' && text[i + 1] === '"') { f += '"'; i++; } else if (c === '"') { q = false; } else { f += c; }
			} else if (c === '"') { q = true; }
			else if (c === sep) { row.push(f); f = ''; }
			else if (c === '\n' || c === '\r') { if (c === '\r' && text[i + 1] === '\n') { i++; } row.push(f); out.push(row); row = []; f = ''; }
			else { f += c; }
		}
		if (f || row.length) { row.push(f); out.push(row); }
		return out;
	}

	// A small .xlsx reader: an .xlsx file is a zip of XML files. Reads the first sheet.
	function readXlsx(buf) {
		var u8 = new Uint8Array(buf), dv = new DataView(buf), dec = new TextDecoder();
		var e = u8.length - 22;
		while (e >= 0 && dv.getUint32(e, true) !== 0x06054b50) { e--; }
		if (e < 0) { return Promise.reject(new Error('not a zip')); }
		var files = {}, p = dv.getUint32(e + 16, true), n = dv.getUint16(e + 10, true);
		for (var i = 0; i < n; i++) {
			var nl = dv.getUint16(p + 28, true), xl = dv.getUint16(p + 30, true), cl = dv.getUint16(p + 32, true);
			files[dec.decode(u8.subarray(p + 46, p + 46 + nl))] = { method: dv.getUint16(p + 10, true), size: dv.getUint32(p + 20, true), at: dv.getUint32(p + 42, true) };
			p += 46 + nl + xl + cl;
		}
		function get(name) {
			var f = files[name];
			if (!f) { return Promise.resolve(null); }
			var start = f.at + 30 + dv.getUint16(f.at + 26, true) + dv.getUint16(f.at + 28, true);
			var data = u8.subarray(start, start + f.size);
			if (f.method === 0) { return Promise.resolve(dec.decode(data)); }
			var stream = new Blob([data]).stream().pipeThrough(new DecompressionStream('deflate-raw'));
			return new Response(stream).text();
		}
		var xml = function (s) { return new DOMParser().parseFromString(s, 'application/xml'); };
		var sheetPath = 'xl/worksheets/sheet1.xml';
		return Promise.all([get('xl/workbook.xml'), get('xl/_rels/workbook.xml.rels'), get('xl/sharedStrings.xml')]).then(function (a) {
			if (a[0] && a[1]) {
				var sh = xml(a[0]).getElementsByTagName('sheet')[0];
				var rid = sh && (sh.getAttribute('r:id') || sh.getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'id'));
				Array.prototype.forEach.call(xml(a[1]).getElementsByTagName('Relationship'), function (rel) {
					if (rel.getAttribute('Id') === rid) { var t = rel.getAttribute('Target').replace(/^\/?xl\//, '').replace(/^\//, ''); sheetPath = 'xl/' + t; }
				});
			}
			var strings = a[2] ? Array.prototype.map.call(xml(a[2]).getElementsByTagName('si'), function (si) {
				return Array.prototype.map.call(si.getElementsByTagName('t'), function (t) { return t.textContent; }).join('');
			}) : [];
			return get(sheetPath).then(function (s) {
				if (!s) { throw new Error('no sheet'); }
				var table = [];
				Array.prototype.forEach.call(xml(s).getElementsByTagName('row'), function (row) {
					var line = [];
					Array.prototype.forEach.call(row.getElementsByTagName('c'), function (c) {
						var ref = (c.getAttribute('r') || '').replace(/[0-9]/g, ''), col = 0;
						for (var k = 0; k < ref.length; k++) { col = col * 26 + ref.charCodeAt(k) - 64; }
						var type = c.getAttribute('t'), v = c.getElementsByTagName('v')[0], val = v ? v.textContent : '';
						if (type === 's') { val = strings[+val] || ''; }
						else if (type === 'inlineStr') { val = Array.prototype.map.call(c.getElementsByTagName('t'), function (t) { return t.textContent; }).join(''); }
						else if (type === 'b') { val = val === '1' ? 'Yes' : 'No'; }
						line[(col || line.length + 1) - 1] = val;
					});
					for (var j = 0; j < line.length; j++) { if (line[j] === undefined) { line[j] = ''; } }
					table[(+row.getAttribute('r') || table.length + 1) - 1] = line;
				});
				return table.map(function (l) { return l || []; });
			});
		});
	}

	var input = box.querySelector('[data-file]');
	function take(file) {
		if (!file) { return; }
		status('Reading ' + file.name + '…');
		var isX = /\.xlsx$/i.test(file.name);
		if (/\.xls$/i.test(file.name)) { status('Old .xls files can\'t be read. In Excel, use Save As and choose "Excel Workbook (.xlsx)" or "CSV".', true); return; }
		var read = isX ? file.arrayBuffer().then(readXlsx) : file.text().then(parseCsv);
		read.then(load, function () { status('Sorry, that file could not be read. Please use our template, saved as .xlsx or .csv.', true); });
	}
	input.addEventListener('change', function () { take(input.files[0]); input.value = ''; });
	var drop = box.querySelector('[data-drop]');
	['dragenter', 'dragover'].forEach(function (t) { drop.addEventListener(t, function (ev) { ev.preventDefault(); drop.classList.add('is-over'); }); });
	['dragleave', 'drop'].forEach(function (t) { drop.addEventListener(t, function () { drop.classList.remove('is-over'); }); });
	drop.addEventListener('drop', function (ev) { ev.preventDefault(); take(ev.dataTransfer.files[0]); });

	/* ---------- Export ---------- */
	box.querySelector('[data-export]').addEventListener('click', function () {
		var head = ['Employee', 'Months paid', 'Income for the year', 'Retirement deduction', 'Other deductions', 'Taxable income', 'Tax for the year',
			'Social Security Tax (11211) for the year', 'Remuneration tax (11112) for the year', 'TDS a month', 'SST a month (11211)', 'Remuneration tax a month (11112)', 'Take-home a month'];
		var lines = [head];
		rows.forEach(function (e, i) {
			if (!e.salary || !e.result) { return; }
			var r = e.result, d = r.div;
			lines.push([e.name || 'Employee ' + (i + 1), r.months, r.income, r.retire, r.other, r.taxable, r.tax, r.sst, r.tax - r.sst, r.tax / d, r.sst / d, (r.tax - r.sst) / d, r.take / d]
				.map(function (v) { return typeof v === 'number' ? Math.round(v) : v; }));
		});
		var csv = lines.map(function (l) { return l.map(function (v) { v = String(v); return /[",\n]/.test(v) ? '"' + v.replace(/"/g, '""') + '"' : v; }).join(','); }).join('\r\n');
		var a = document.createElement('a');
		a.href = URL.createObjectURL(new Blob(['﻿' + csv], { type: 'text/csv;charset=utf-8' }));
		a.download = 'payroll-tax-' + R.fy.replace('/', '-') + '.csv';
		document.body.appendChild(a); a.click(); a.remove();
	});
	box.querySelector('[data-print]').addEventListener('click', function () { window.print(); });

	rows = [blank()];
	draw();
}());
