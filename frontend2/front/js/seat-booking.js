/* =============================================================
   MAX Cinemas — Seat Booking App (working sample)
   -------------------------------------------------------------
   This file is split into two parts on purpose:

   1) SeatAPI — a mock "backend" with the exact shape a real
      API should have. Every function returns a Promise, just
      like a real fetch() call would. To go live, replace the
      body of each function with a real request to your
      backend and keep the same inputs/outputs — nothing below
      Part 2 needs to change if you do that.

   2) The app itself — state, rendering, validation rules,
      the 7-minute hold countdown, and the hold-release-on-exit
      behaviour discussed with Danny.

   IMPORTANT — read this before wiring to a real backend:
   The 7-minute hold MUST be enforced server-side (DB/Redis
   entry with an expiry timestamp), not just in this JS file.
   This file's timer is only a *display* of that server-side
   deadline. If the browser is closed, the front-end obviously
   stops running — the server-side expiry is what actually frees
   the seats. This file also tries to speed that up by sending a
   release signal on tab-close (see bindHoldReleaseOnExit).
   ============================================================= */

(function () {
	'use strict';

	var HOLD_DURATION_MS = 7 * 60 * 1000; // 7 minutes
	var MAX_SEATS = 10;
	var BOOKING_FEE = 1.00; // RM, flat fee per order
	var SHOWTIME_ID = 'mock-showtime-1'; // TODO: read from URL/query string in production

	// TODO: replace with real session data (from the showtime the
	// user clicked into on showtime.html), rather than this fixed demo.
	var MOVIE_INFO = {
		title: 'Midnight Heist',
		poster: 'front/images/content/up1.jpg',
		date: '13 Aug 2026',
		time: '8:30 PM',
		cinema: 'MAX Cinemas Lahad Datu &middot; Hall 1'
	};

	/* =========================================================
	   PART 1 — MOCK API LAYER
	   ========================================================= */
	var SeatAPI = {

		// TODO: replace with GET /api/showtimes/{id}/seatmap
		// Real response should mark seats 'sold' / 'held' based on
		// actual DB state, including holds placed by OTHER users
		// (that's what turns a seat grey for everyone else).
		getSeatMap: function (showtimeId) {
			return Promise.resolve(mockSeatMap());
		},

		// TODO: replace with POST /api/holds  body: { showtimeId, seatIds }
		// Real response MUST come from the server clock, e.g.:
		//   { holdId: 'h_123', expiresAt: '2026-08-13T10:07:00Z' }
		// Do not compute expiresAt on the client in production —
		// the server is the source of truth for the countdown.
		holdSeats: function (showtimeId, seatIds) {
			return Promise.resolve({
				holdId: 'mock-hold-' + Date.now(),
				expiresAt: Date.now() + HOLD_DURATION_MS
			});
		},

		// TODO: replace with DELETE /api/holds/{holdId}
		// Called on: explicit back-out, timer expiry, and on
		// tab-close/visibility-hidden (see bindHoldReleaseOnExit).
		releaseHold: function (holdId) {
			console.log('[SeatAPI mock] releaseHold', holdId);
			return Promise.resolve(true);
		},

		// TODO: replace with GET /api/showtimes/{id}/pricing
		getPricing: function (showtimeId) {
			return Promise.resolve([
				{ id: 'standard', name: 'Standard', desc: '', price: 17.00 },
				{ id: 'kids', name: 'Kids', desc: 'Ages 12 & below', price: 12.00 },
				{ id: 'senior', name: 'Senior / OKU', desc: 'Ages 60 & above or valid OKU card', price: 12.00 },
				{ id: 'student', name: 'Student', desc: 'Ages 13-18 or valid student card', price: 13.00 }
			]);
		},

		// TODO: replace with GET /api/concessions
		getConcessions: function () {
			return Promise.resolve([
				{ id: 'c1', tab: 'combos', name: 'Popcorn + Pepsi Combo', price: 22.00, img: 'front/images/concessions/popcorn-single-combo.png' },
				{ id: 'c2', tab: 'combos', name: 'Popcorn + 2 Pepsi Combo', price: 28.00, img: 'front/images/concessions/popcorn-double-combo.png' },
				{ id: 'c3', tab: 'combos', name: 'Popcorn & Nachos Combo', price: 45.00, img: 'front/images/concessions/popcorn-nachos-combo.png' },
				{ id: 'c4', tab: 'food', name: 'Nachos with Dip + Pepsi Black', price: 18.00, img: 'front/images/concessions/nachos-dip.png' },
				{ id: 'c5', tab: 'food', name: 'Loaded Hot Dog', price: 12.00, img: 'front/images/concessions/loaded-hotdog.png' },
				{ id: 'c6', tab: 'food', name: 'Crispy Cheese Bites', price: 13.00, img: 'front/images/concessions/cheese-bites.png' }
			]);
		},

		// TODO: replace with POST /api/orders — this is the real
		// hand-off point to your payment gateway (FPX/card/e-wallet).
		submitOrder: function (order) {
			console.log('[SeatAPI mock] submitOrder', order);
			return Promise.resolve({ orderId: 'MC' + Date.now() });
		}
	};

	// Small fixed hall layout matching the reference screenshot:
	// rows A-G = 2 seats, aisle, 8 seats. Row H = 2 seats, aisle, 5 seats.
	function mockSeatMap() {
		var rowDefs = [
			{ label: 'A', blocks: [2, 8] },
			{ label: 'B', blocks: [2, 8] },
			{ label: 'C', blocks: [2, 8] },
			{ label: 'D', blocks: [2, 8] },
			{ label: 'E', blocks: [2, 8] },
			{ label: 'F', blocks: [2, 8] },
			{ label: 'G', blocks: [2, 8] },
			{ label: 'H', blocks: [2, 5] }
		];
		// Fixed demo data so sold/held seats are consistent while testing.
		var soldSeats = ['D5', 'D6', 'E5', 'E6', 'B9', 'B10'];
		var heldSeats = ['F3', 'F4', 'G7'];

		return rowDefs.map(function (row) {
			var seatNum = 1;
			var seats = [];
			row.blocks.forEach(function (blockSize, blockIndex) {
				if (blockIndex > 0) seats.push({ gap: true });
				for (var i = 0; i < blockSize; i++) {
					var id = row.label + seatNum;
					var status = 'available';
					if (soldSeats.indexOf(id) !== -1) status = 'sold';
					else if (heldSeats.indexOf(id) !== -1) status = 'held';
					seats.push({ id: id, num: seatNum, status: status, gap: false });
					seatNum++;
				}
			});
			return { label: row.label, seats: seats };
		});
	}

	/* =========================================================
	   PART 2 — APP STATE + RENDERING
	   ========================================================= */
	var state = {
		isLoggedIn: false,
		seatMap: [],
		selectedSeats: [],   // array of seat id strings
		holdId: null,
		holdExpiresAt: null,
		timerHandle: null,
		currentStep: 1,
		categories: [],
		categoryCounts: {},
		concessions: [],
		concessionTab: 'combos',
		concessionCounts: {}
	};

	var els = {}; // cached DOM refs, filled in init()

	function init() {
		els.seatMap = document.getElementById('sbSeatMap');
		els.seatHint = document.getElementById('sbSeatHint');
		els.loginGate = document.getElementById('sbLoginGate');
		els.timer = document.getElementById('sbTimer');
		els.timerText = document.getElementById('sbTimerText');
		els.steps = document.getElementById('sbSteps');
		els.bottomInfo = document.getElementById('sbBottomInfo');
		els.backBtn = document.getElementById('sbBackBtn');
		els.nextBtn = document.getElementById('sbNextBtn');
		els.catList = document.getElementById('sbCatList');
		els.catSummary = document.getElementById('sbCatSummary');
		els.seatsChosenText = document.getElementById('sbSeatsChosenText');
		els.concessionTabs = document.getElementById('sbConcessionTabs');
		els.concessionGrid = document.getElementById('sbConcessionGrid');
		els.summaryTickets = document.getElementById('sbSummaryTickets');
		els.summaryConcessions = document.getElementById('sbSummaryConcessions');
		els.summaryFees = document.getElementById('sbSummaryFees');
		els.summaryTotal = document.getElementById('sbSummaryTotal');
		els.summaryMovieTitle = document.getElementById('sbSummaryMovieTitle');
		els.summaryPoster = document.getElementById('sbSummaryPoster');
		els.summaryDate = document.getElementById('sbSummaryDate');
		els.summaryTime = document.getElementById('sbSummaryTime');
		els.summaryCinema = document.getElementById('sbSummaryCinema');
		els.summarySeats = document.getElementById('sbSummarySeats');
		els.expiredOverlay = document.getElementById('sbExpiredOverlay');
		els.restartBtn = document.getElementById('sbRestartBtn');

		els.backBtn.addEventListener('click', function () { goToStep(state.currentStep - 1); });
		els.nextBtn.addEventListener('click', onNextClicked);
		els.restartBtn.addEventListener('click', restartFlow);

		bindLoginHook();
		bindHoldReleaseOnExit();
		loadSeatMap();
		updateBottomBar();
	}

	function loadSeatMap() {
		SeatAPI.getSeatMap(SHOWTIME_ID).then(function (rows) {
			state.seatMap = rows;
			renderSeatMap();
		});
	}

	/* ---------- Login gate ---------- */
	// Hooks the SAME login modal (#myModal) used site-wide. On a
	// successful login this just needs to flip isLoggedIn and
	// unlock the seat map — replace the body of this handler with
	// your real auth check/redirect if login fails.
	function bindLoginHook() {
		var modal = document.getElementById('myModal');
		if (!modal) return;
		var submitBtn = modal.querySelector('.mc_login_submit');
		if (!submitBtn) return;
		submitBtn.addEventListener('click', function (e) {
			e.preventDefault();
			// TODO: replace with a real auth call. On failure, show
			// an error in the modal instead of proceeding.
			state.isLoggedIn = true;
			if (window.jQuery) { window.jQuery('#myModal').modal('hide'); }
			els.loginGate.style.display = 'none';
			renderSeatMap();
		});
	}

	/* ---------- Seat map rendering ---------- */
	function renderSeatMap() {
		els.seatMap.innerHTML = '';
		state.seatMap.forEach(function (row) {
			var rowEl = document.createElement('div');
			rowEl.className = 'sb_row';

			var leftLabel = document.createElement('span');
			leftLabel.className = 'sb_row_label';
			leftLabel.textContent = row.label;
			rowEl.appendChild(leftLabel);

			row.seats.forEach(function (seat) {
				if (seat.gap) {
					var gapEl = document.createElement('span');
					gapEl.className = 'sb_seat_gap';
					rowEl.appendChild(gapEl);
					return;
				}
				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'sb_seat';
				btn.textContent = seat.num;
				btn.setAttribute('aria-label', 'Seat ' + seat.id);

				var isSelected = state.selectedSeats.indexOf(seat.id) !== -1;
				var cls = seat.status; // available | sold | held
				if (isSelected) cls = 'selected';
				if (cls !== 'available') btn.classList.add('sb_' + cls);

				if (!state.isLoggedIn) {
					btn.classList.add('sb_locked');
					btn.disabled = true;
				} else if (seat.status !== 'available' && !isSelected) {
					btn.disabled = true;
				} else {
					btn.addEventListener('click', function () { handleSeatClick(seat, row); });
				}

				rowEl.appendChild(btn);
			});

			var rightLabel = leftLabel.cloneNode(true);
			rowEl.appendChild(rightLabel);
			els.seatMap.appendChild(rowEl);
		});

		els.loginGate.style.display = state.isLoggedIn ? 'none' : 'block';
		updateBottomBar();
	}

	function handleSeatClick(seat, row) {
		var idx = state.selectedSeats.indexOf(seat.id);

		if (idx !== -1) {
			// Deselecting is always allowed.
			state.selectedSeats.splice(idx, 1);
			setHint('');
			renderSeatMap();
			return;
		}

		if (state.selectedSeats.length >= MAX_SEATS) {
			setHint('Maximum ' + MAX_SEATS + ' seats per booking.');
			return;
		}

		if (wouldCreateGap(seat, row)) {
			setHint('Please choose adjacent seats — no empty seats can be left between your selections in a row.');
			return;
		}

		setHint('');
		var wasEmpty = state.selectedSeats.length === 0;
		state.selectedSeats.push(seat.id);
		renderSeatMap();

		if (wasEmpty) startHold();
	}

	// No-gap rule: within the seat's own row, the selected seats plus
	// this new one must not skip over an AVAILABLE-but-unselected seat.
	// Sold/held seats in between are fine — you can't select those anyway.
	function wouldCreateGap(seat, row) {
		var seatSeats = row.seats.filter(function (s) { return !s.gap; });
		var selectedNumsInRow = seatSeats
			.filter(function (s) { return state.selectedSeats.indexOf(s.id) !== -1; })
			.map(function (s) { return s.num; });

		if (selectedNumsInRow.length === 0) return false; // first pick in this row, always fine

		var nums = selectedNumsInRow.concat([seat.num]);
		var min = Math.min.apply(null, nums);
		var max = Math.max.apply(null, nums);

		for (var n = min; n <= max; n++) {
			if (nums.indexOf(n) !== -1) continue; // it's selected (or the seat being added)
			var seatAtN = seatSeats.filter(function (s) { return s.num === n; })[0];
			if (seatAtN && seatAtN.status === 'available') {
				return true; // an available seat would be skipped — block it
			}
		}
		return false;
	}

	function setHint(msg) { els.seatHint.textContent = msg; }

	/* ---------- 7-minute hold + countdown ---------- */
	function startHold() {
		SeatAPI.holdSeats(SHOWTIME_ID, state.selectedSeats.slice()).then(function (res) {
			state.holdId = res.holdId;
			state.holdExpiresAt = res.expiresAt;
			els.timer.classList.add('sb_active');
			tickTimer();
			state.timerHandle = setInterval(tickTimer, 1000);
		});
	}

	function tickTimer() {
		var remaining = state.holdExpiresAt - Date.now();
		if (remaining <= 0) {
			clearInterval(state.timerHandle);
			expireHold();
			return;
		}
		var mins = Math.floor(remaining / 60000);
		var secs = Math.floor((remaining % 60000) / 1000);
		els.timerText.textContent = mins + ':' + (secs < 10 ? '0' : '') + secs;
		els.timer.classList.toggle('sb_warn', remaining <= 60000);
	}

	function expireHold() {
		els.expiredOverlay.classList.add('sb_visible');
	}

	function restartFlow() {
		els.expiredOverlay.classList.remove('sb_visible');
		els.timer.classList.remove('sb_active', 'sb_warn');
		state.selectedSeats = [];
		state.holdId = null;
		state.holdExpiresAt = null;
		state.categoryCounts = {};
		state.concessionCounts = {};
		goToStep(1);
		loadSeatMap(); // re-fetch so any seats sold/held by others meanwhile show correctly
	}

	// Best-effort release when the tab/browser is closed. This is a
	// speed-up, not the real safety net — the server-side hold TTL
	// (see SeatAPI.holdSeats comment) is what actually guarantees
	// the seats free up even if this never fires.
	function bindHoldReleaseOnExit() {
		function releaseNow() {
			if (!state.holdId) return;
			// TODO: point this at your real release endpoint.
			var endpoint = '/api/holds/' + state.holdId + '/release';
			if (navigator.sendBeacon) {
				navigator.sendBeacon(endpoint, JSON.stringify({ holdId: state.holdId }));
			} else {
				SeatAPI.releaseHold(state.holdId);
			}
		}
		window.addEventListener('beforeunload', releaseNow);
		document.addEventListener('visibilitychange', function () {
			if (document.visibilityState === 'hidden') releaseNow();
		});
	}

	/* ---------- Step navigation ---------- */
	function updateBottomBar() {
		var n = state.selectedSeats.length;
		var movieTitle = document.getElementById('sbMovieTitle').textContent;
		var sessionInfo = document.getElementById('sbSessionInfo').textContent;
		var seatText = n + ' seat' + (n === 1 ? '' : 's') + ' selected'
			+ (n ? ' (' + state.selectedSeats.slice().sort().join(', ') + ')' : '');
		els.bottomInfo.innerHTML =
			'<strong>' + movieTitle + '</strong>' +
			'<span class="sb_bb_session">' + sessionInfo + ' &middot; ' + seatText + '</span>';
		els.backBtn.style.display = state.currentStep > 1 ? 'inline-flex' : 'none';

		if (state.currentStep === 1) {
			els.nextBtn.textContent = 'Continue';
			els.nextBtn.disabled = !(state.isLoggedIn && n > 0);
		} else if (state.currentStep === 2) {
			els.nextBtn.textContent = 'Continue';
			var assigned = Object.keys(state.categoryCounts).reduce(function (sum, k) { return sum + state.categoryCounts[k]; }, 0);
			els.nextBtn.disabled = assigned !== n;
		} else if (state.currentStep === 3) {
			els.nextBtn.textContent = 'Continue';
			els.nextBtn.disabled = false;
		} else if (state.currentStep === 4) {
			els.nextBtn.textContent = 'Proceed to Payment';
			els.nextBtn.disabled = false;
		}
	}

	function goToStep(n) {
		state.currentStep = n;
		document.querySelectorAll('.sb_panel').forEach(function (p) {
			p.classList.toggle('sb_visible', Number(p.getAttribute('data-panel')) === n);
		});
		document.querySelectorAll('.sb_step').forEach(function (s) {
			var stepNum = Number(s.getAttribute('data-step'));
			s.classList.toggle('sb_current', stepNum === n);
			s.classList.toggle('sb_done', stepNum < n);
		});
		if (n === 2) renderCategoryStep();
		if (n === 3) renderConcessionStep();
		if (n === 4) renderSummaryStep();
		updateBottomBar();
		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	function onNextClicked() {
		if (state.currentStep < 4) {
			goToStep(state.currentStep + 1);
		} else {
			submitOrder();
		}
	}

	/* ---------- Step 2: ticket categories ---------- */
	function renderCategoryStep() {
		els.seatsChosenText.textContent = 'Seats: ' + state.selectedSeats.slice().sort().join(', ');

		function paint() {
			var assigned = Object.keys(state.categoryCounts).reduce(function (sum, k) { return sum + state.categoryCounts[k]; }, 0);
			var remaining = state.selectedSeats.length - assigned;
			els.catSummary.innerHTML = '<strong>' + remaining + '</strong> of <strong>' + state.selectedSeats.length + '</strong> seat(s) still need a ticket type';
			updateBottomBar();
		}

		function loadAndRender() {
			SeatAPI.getPricing(SHOWTIME_ID).then(function (categories) {
				state.categories = categories;
				els.catList.innerHTML = '';
				categories.forEach(function (cat) {
					if (!(cat.id in state.categoryCounts)) state.categoryCounts[cat.id] = 0;
					var row = document.createElement('div');
					row.className = 'sb_cat_row';
					row.innerHTML =
						'<div class="sb_cat_info"><h4>' + cat.name + '</h4>' + (cat.desc ? '<span>' + cat.desc + '</span>' : '') + '</div>' +
						'<div class="sb_cat_price">RM ' + cat.price.toFixed(2) + '</div>' +
						'<div class="sb_stepper">' +
						'<button type="button" data-act="dec" data-id="' + cat.id + '">−</button>' +
						'<span id="sbCatCount_' + cat.id + '">' + state.categoryCounts[cat.id] + '</span>' +
						'<button type="button" data-act="inc" data-id="' + cat.id + '">+</button>' +
						'</div>';
					els.catList.appendChild(row);
				});

				els.catList.querySelectorAll('button').forEach(function (btn) {
					btn.addEventListener('click', function () {
						var id = btn.getAttribute('data-id');
						var act = btn.getAttribute('data-act');
						var assigned = Object.keys(state.categoryCounts).reduce(function (sum, k) { return sum + state.categoryCounts[k]; }, 0);
						if (act === 'inc' && assigned < state.selectedSeats.length) {
							state.categoryCounts[id]++;
						} else if (act === 'dec' && state.categoryCounts[id] > 0) {
							state.categoryCounts[id]--;
						}
						document.getElementById('sbCatCount_' + id).textContent = state.categoryCounts[id];
						paint();
					});
				});
				paint();
			});
		}

		loadAndRender();
	}

	/* ---------- Step 3: concessions ---------- */
	function renderConcessionStep() {
		SeatAPI.getConcessions().then(function (items) {
			state.concessions = items;
			var tabs = [];
			items.forEach(function (it) { if (tabs.indexOf(it.tab) === -1) tabs.push(it.tab); });

			els.concessionTabs.innerHTML = '';
			tabs.forEach(function (tab) {
				var b = document.createElement('button');
				b.type = 'button';
				b.className = 'sb_tab' + (tab === state.concessionTab ? ' sb_active' : '');
				b.textContent = tab.charAt(0).toUpperCase() + tab.slice(1);
				b.addEventListener('click', function () {
					state.concessionTab = tab;
					renderConcessionStep();
				});
				els.concessionTabs.appendChild(b);
			});

			els.concessionGrid.innerHTML = '';
			items.filter(function (it) { return it.tab === state.concessionTab; }).forEach(function (it) {
				if (!(it.id in state.concessionCounts)) state.concessionCounts[it.id] = 0;
				var card = document.createElement('div');
				card.className = 'sb_concession_card';
				card.innerHTML =
					'<div class="sb_concession_photo"><img src="' + it.img + '" alt="' + it.name + '" loading="lazy"></div>' +
					'<h5>' + it.name + '</h5>' +
					'<div class="sb_concession_foot">' +
					'<div class="sb_cat_price">RM ' + it.price.toFixed(2) + '</div>' +
					'<div class="sb_stepper">' +
					'<button type="button" data-act="dec" data-id="' + it.id + '">−</button>' +
					'<span id="sbConCount_' + it.id + '">' + state.concessionCounts[it.id] + '</span>' +
					'<button type="button" data-act="inc" data-id="' + it.id + '">+</button>' +
					'</div></div>';
				els.concessionGrid.appendChild(card);
			});

			els.concessionGrid.querySelectorAll('button').forEach(function (btn) {
				btn.addEventListener('click', function () {
					var id = btn.getAttribute('data-id');
					var act = btn.getAttribute('data-act');
					if (act === 'inc') state.concessionCounts[id]++;
					else if (act === 'dec' && state.concessionCounts[id] > 0) state.concessionCounts[id]--;
					document.getElementById('sbConCount_' + id).textContent = state.concessionCounts[id];
				});
			});
		});
	}

	/* ---------- Step 4: summary ---------- */
	function renderSummaryStep() {
		els.summaryMovieTitle.textContent = MOVIE_INFO.title;
		els.summaryPoster.src = MOVIE_INFO.poster;
		els.summaryPoster.alt = MOVIE_INFO.title + ' poster';
		els.summaryDate.textContent = MOVIE_INFO.date;
		els.summaryTime.textContent = MOVIE_INFO.time;
		els.summaryCinema.innerHTML = MOVIE_INFO.cinema;
		els.summarySeats.textContent = state.selectedSeats.slice().sort().join(', ') || '—';

		var ticketTotal = 0;
		els.summaryTickets.innerHTML = '';
		state.categories.forEach(function (cat) {
			var qty = state.categoryCounts[cat.id] || 0;
			if (!qty) return;
			var lineTotal = qty * cat.price;
			ticketTotal += lineTotal;
			els.summaryTickets.insertAdjacentHTML('beforeend',
				'<div class="sb_summary_line"><span>' + qty + ' &times; ' + cat.name + '</span><span>RM ' + lineTotal.toFixed(2) + '</span></div>');
		});
		if (!ticketTotal) {
			els.summaryTickets.innerHTML = '<p class="sb_empty_note">No tickets assigned yet.</p>';
		}

		var concessionTotal = 0;
		els.summaryConcessions.innerHTML = '';
		state.concessions.forEach(function (item) {
			var qty = state.concessionCounts[item.id] || 0;
			if (!qty) return;
			var lineTotal = qty * item.price;
			concessionTotal += lineTotal;
			els.summaryConcessions.insertAdjacentHTML('beforeend',
				'<div class="sb_summary_line"><span>' + qty + ' &times; ' + item.name + '</span><span>RM ' + lineTotal.toFixed(2) + '</span></div>');
		});
		if (!concessionTotal) {
			els.summaryConcessions.innerHTML = '<p class="sb_empty_note">No snacks or merchandise added.</p>';
		}

		els.summaryFees.innerHTML =
			'<div class="sb_summary_line sb_summary_fee"><span>Booking Fee</span><span>RM ' + BOOKING_FEE.toFixed(2) + '</span></div>';

		els.summaryTotal.textContent = 'RM ' + (ticketTotal + concessionTotal + BOOKING_FEE).toFixed(2);
	}

	function submitOrder() {
		var order = {
			showtimeId: SHOWTIME_ID,
			holdId: state.holdId,
			seats: state.selectedSeats,
			tickets: state.categoryCounts,
			concessions: state.concessionCounts
		};
		// TODO: on real submit, this is where you hand off to your
		// payment gateway (FPX/card/e-wallet) — e.g. redirect to the
		// URL your backend returns, or open its embedded checkout.
		SeatAPI.submitOrder(order).then(function (res) {
			clearInterval(state.timerHandle);
			alert('Sample only — in production this button hands off to the payment gateway.\nOrder reference: ' + res.orderId);
		});
	}

	document.addEventListener('DOMContentLoaded', init);
})();
