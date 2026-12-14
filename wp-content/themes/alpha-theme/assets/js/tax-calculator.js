/* Salary tax calculator: the full page and the homepage quick check.
   Rules come from inc/tax-rates.php as window.alphaTaxRules. */
(function () {
	var R = window.alphaTaxRules;
	if (!R) { return; }
	var fmt = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 });
	var rs = function (v) { return 'Rs ' + fmt.format(Math.round(v)); };
	var n = function (v) { return fmt.format(Math.round(v)); };

	// Tax on a taxable income, band by band. SSF members skip the 1% band.
	function bands(taxable, ssf) {
		var tax = 0, lower = 0, rows = [];
		R.slabs.forEach(function (s) {
			var top = s.upto === null ? Infinity : s.upto;
			var part = Math.max(0, Math.min(taxable, top) - lower);
			var waived = s.sst && ssf;
			var rate = waived ? 0 : s.rate;
			tax += part * rate;
			rows.push({ label: s.label, rate: rate, waived: waived, part: part, tax: part * rate });
			lower = top;
		});
		return { tax: tax, rows: rows };
	}

	/* One person's tax for the year. o: per (12 = salary entered a month, 1 = a year), fund (ssf|pf|none),
	   months paid (1-12), salary, bonus (a year), basic, cit, own, emp (a month), life, health, house, tuition (a year),
	   remote (allowance in Rs), female (bool). Also used by the payroll calculator. */
	function compute(o) {
		var per = o.per === 1 ? 1 : 12, fund = o.fund || 'none';
		// Months paid this year: only used when salary is entered per month.
		var months = per === 12 ? Math.min(12, Math.max(1, Math.round(o.months) || 12)) : 12;
		var mult = per === 12 ? months : 1;
		var salary = (o.salary || 0) * mult + (o.bonus || 0);
		var own = 0, employer = 0, ssfOwn = 0;
		if (fund === 'ssf') {
			var basic = o.basic ? o.basic * mult : (o.salary || 0) * mult * 0.6;
			ssfOwn = basic * R.ssf_employee;
			own = ssfOwn + (o.cit || 0) * months;
			employer = basic * R.ssf_employer;
		} else if (fund === 'pf') {
			own = (o.own || 0) * months;
			employer = (o.emp || 0) * months;
		}
		var income = salary + employer;
		var retireCap = Math.min(income * R.retirement_fraction, R.retirement_cap);
		var retire = Math.min(own + employer, retireCap);
		var tuition = R.tuition_cap ? Math.min((o.tuition || 0) * R.tuition_rate, R.tuition_cap) : 0;
		var life = Math.min(o.life || 0, R.life_cap), health = Math.min(o.health || 0, R.health_cap);
		var other = life + health + Math.min(o.house || 0, R.house_cap) + tuition + (o.remote || 0);
		var taxable = Math.max(0, income - retire - other);
		var female = !!o.female;
		var b = bands(taxable, fund === 'ssf');
		var rebate = female ? b.tax * R.female_rebate : 0;
		var tax = Math.round(b.tax - rebate);
		// The 1% band is Social Security Tax; the rebate is shared pro rata.
		var sst = b.rows.reduce(function (a, x, i) { return a + (R.slabs[i].sst ? x.tax : 0); }, 0);
		sst = Math.round(b.tax ? sst * tax / b.tax : 0);
		// Final tax on a different taxable income, for the tips.
		var taxAt = function (t, ssf) { var x = bands(Math.max(0, t), ssf).tax; return Math.round(female ? x * (1 - R.female_rebate) : x); };
		return { per: per, fund: fund, months: months, div: per === 12 ? months : 12, salary: salary, own: own, employer: employer,
			ssfOwn: ssfOwn, income: income, retire: retire, retireCap: retireCap, other: other, taxable: taxable, rows: b.rows,
			rebate: rebate, tax: tax, sst: sst, take: Math.max(0, salary - own - tax), life: life, health: health, taxAt: taxAt };
	}
	window.alphaTax = { compute: compute, rules: R };

	function setup(box) {
		var form = box.querySelector('form');
		var num = function (name) {
			var el = form.elements[name];
			if (!el) { return 0; }
			var v = parseFloat(String(el.value).replace(/[^0-9.]/g, ''));
			return isFinite(v) && v > 0 ? v : 0;
		};
		var pick = function (name, fallback) { var el = form.querySelector('input[name="' + name + '"]:checked'); return el ? el.value : fallback; };
		var out = function (key, text) { box.querySelectorAll('[data-out="' + key + '"]').forEach(function (el) { el.textContent = text; }); };

		function work() {
			return compute({
				per: parseInt(pick('period', '12'), 10), fund: pick('fund', 'none'), months: num('months'),
				salary: num('salary'), bonus: num('bonus'), basic: num('basic'), cit: num('cit'), own: num('own'), emp: num('emp'),
				life: num('life'), health: num('health'), house: num('house'), tuition: num('tuition'),
				remote: form.elements.remote ? (parseFloat(form.elements.remote.value) || 0) : 0,
				female: !!(form.elements.female && form.elements.female.checked)
			});
		}

		function tips(r) {
			var list = [], ssf = r.fund === 'ssf';
			var room = r.retireCap - r.retire;
			if (room >= 1000) {
				list.push({ save: r.tax - r.taxAt(r.taxable - room, ssf),
					text: 'Put up to ' + rs(room) + ' more a year into CIT or your retirement fund (about ' + rs(room / 12) + ' a month). Retirement savings count up to one third of income or ' + rs(R.retirement_cap) + ', whichever is lower.' });
			}
			if (R.life_cap - r.life >= 1000) {
				list.push({ save: r.tax - r.taxAt(r.taxable - (R.life_cap - r.life), ssf),
					text: 'Life insurance premiums count up to ' + rs(R.life_cap) + ' a year. You have ' + rs(R.life_cap - r.life) + ' of room left.' });
			}
			if (R.health_cap - r.health >= 1000) {
				list.push({ save: r.tax - r.taxAt(r.taxable - (R.health_cap - r.health), ssf),
					text: 'Health insurance premiums count up to ' + rs(R.health_cap) + ' a year. You have ' + rs(R.health_cap - r.health) + ' of room left.' });
			}
			if (!ssf && r.taxable > 0) {
				list.push({ save: r.tax - r.taxAt(r.taxable, true),
					text: 'If your employer enrols you in the Social Security Fund (SSF), the 1% tax on your first Rs 10 lakh is waived.' });
			}
			return list.filter(function (t) { return t.save >= 100; }).sort(function (a, b) { return b.save - a.save; });
		}

		function calc() {
			var r = work();
			var div = r.div, take = r.take;
			var rows = r.rows.map(function (s) {
				return '<tr' + (s.part > 0 ? '' : ' class="is-idle"') + '><th scope="row">' + s.label + '</th><td>' + (s.waived ? '<small>SSF</small> ' : '') + Math.round(s.rate * 100) + '%</td><td>' + n(s.tax) + '</td></tr>';
			}).join('');

			out('income', n(r.income));
			out('retire', r.retire ? '− ' + n(r.retire) : '0');
			out('other', r.other ? '− ' + n(r.other) : '0');
			out('taxable', n(r.taxable));
			out('tax', rs(r.tax));
			out('tax-n', n(r.tax));
			out('tds', rs(r.tax / div));
			out('takehome', rs(take / div));
			out('own', rs(r.own / div));
			out('rate', r.salary ? (r.tax / r.salary * 100).toFixed(1) + '%' : '0%');
			out('months', r.per === 12 && r.months < 12 ? ' (' + r.months + ' months)' : '');
			var slabs = box.querySelector('[data-out="slabs"]');
			if (slabs) { slabs.innerHTML = rows; }
			var rb = box.querySelector('[data-row="rebate"]');
			if (rb) { rb.hidden = !r.rebate; out('rebate', '− ' + n(r.rebate)); }

			// Ways to pay less tax, biggest saving first.
			var tipBox = box.querySelector('[data-tips]');
			if (tipBox) {
				var t = r.tax > 0 ? tips(r) : [];
				tipBox.hidden = !t.length;
				tipBox.querySelector('ul').innerHTML = t.map(function (x) {
					return '<li><span>' + x.text + '</span><b>' + rs(x.save) + '</b></li>';
				}).join('');
			}

			// Where each rupee of pay goes.
			var total = take + r.tax + r.own;
			box.querySelectorAll('[data-bar]').forEach(function (el) {
				var v = { take: take, tax: r.tax, fund: r.own }[el.getAttribute('data-bar')] || 0;
				el.style.flexGrow = total ? v / total : (el.getAttribute('data-bar') === 'take' ? 1 : 0);
			});
			box.classList.toggle('is-empty', !r.salary);
			var link = box.querySelector('[data-link]');
			if (link) {
				var q = r.salary ? '?salary=' + num('salary') + '&period=' + r.per + '&fund=' + r.fund : '';
				link.href = link.getAttribute('data-link') + q;
			}
			box.querySelectorAll('[data-show]').forEach(function (el) {
				el.hidden = el.getAttribute('data-show').split(' ').indexOf(r.fund) === -1;
			});
			box.querySelectorAll('[data-period]').forEach(function (el) {
				el.hidden = String(r.per) !== el.getAttribute('data-period');
			});
		}

		// A link that reopens the calculator with the same answers.
		function shareUrl() {
			var p = new URLSearchParams();
			Array.prototype.forEach.call(form.elements, function (el) {
				if (!el.name || ((el.type === 'radio' || el.type === 'checkbox') && !el.checked)) { return; }
				var v = el.type === 'checkbox' ? '1' : String(el.value).replace(/,/g, '');
				if (v && v !== '0') { p.set(el.name, v); }
			});
			return window.location.href.split(/[?#]/)[0] + '?' + p.toString();
		}

		// Values passed in the address: from the homepage quick check or a shared link.
		var params = new URLSearchParams(window.location.search);
		params.forEach(function (v, k) {
			var radio = form.querySelector('input[type="radio"][name="' + k + '"][value="' + v + '"]');
			var el = form.elements[k];
			if (radio) { radio.checked = true; return; }
			if (!el || (window.RadioNodeList && el instanceof RadioNodeList)) { return; }
			if (el.type === 'checkbox') { el.checked = v === '1'; }
			else if (el.tagName === 'SELECT') { el.value = v; }
			else if (el.getAttribute('inputmode') === 'numeric' && el.name !== 'months') { el.value = fmt.format(parseFloat(v) || 0); }
			else { el.value = v; }
		});

		// Thousands separators while typing.
		form.querySelectorAll('input[inputmode="numeric"]').forEach(function (el) {
			if (el.name === 'months') { return; }
			el.addEventListener('input', function () {
				var digits = el.value.replace(/[^0-9]/g, '').slice(0, 12);
				el.value = digits ? fmt.format(parseInt(digits, 10)) : '';
			});
		});
		var bar = box.querySelector('.taxcalc__bar'), result = box.querySelector('.taxcalc__result');
		if (bar && result && 'IntersectionObserver' in window) {
			new IntersectionObserver(function (e) { bar.classList.toggle('is-hidden', e[0].isIntersecting); }).observe(result);
		}
		var printBtn = box.querySelector('[data-print]');
		if (printBtn) { printBtn.addEventListener('click', function () { window.print(); }); }
		var shareBtn = box.querySelector('[data-share]');
		if (shareBtn) {
			shareBtn.addEventListener('click', function () {
				var url = shareUrl(), label = shareBtn.textContent;
				var done = function () { shareBtn.textContent = 'Link copied'; setTimeout(function () { shareBtn.textContent = label; }, 2000); };
				if (navigator.share && window.matchMedia('(pointer: coarse)').matches) {
					navigator.share({ title: document.title, url: url }).catch(function () {});
				} else if (navigator.clipboard) {
					navigator.clipboard.writeText(url).then(done, function () { window.prompt('Copy this link', url); });
				} else {
					window.prompt('Copy this link', url);
				}
			});
		}
		form.addEventListener('input', calc);
		form.addEventListener('change', calc);
		form.addEventListener('submit', function (e) { e.preventDefault(); });
		calc();
	}
	document.querySelectorAll('[data-taxcalc]').forEach(setup);
}());
