@extends('front.layout.app')

@section('title', 'Movie Pro Responsive HTML Template')

@push('meta')
	<link rel="stylesheet" type="text/css" href="{{ asset('front/css/seat-booking.css') }}" />
@endpush

@section('content')
	<!-- sb booking app Start -->
	<div class="sb_app" id="sbApp">

		<div class="sb_context_bar">
			<a href="{{ route('showtime') }}" class="sb_context_back"><i class="fa fa-long-arrow-left"></i> Back</a>
			<div class="sb_context_info">
				<h3 id="sbMovieTitle">Midnight Heist</h3>
				<span id="sbSessionInfo">MAX Cinemas Lahad Datu &middot; Hall 1 &middot; Today, 8:30 PM</span>
			</div>
			<div class="sb_context_timer" id="sbTimer"><i class="fa fa-clock-o"></i> <span id="sbTimerText">7:00</span></div>
		</div>

		<div class="sb_steps" id="sbSteps">
			<div class="sb_step sb_current" data-step="1"><span class="sb_step_num">1</span><span class="sb_step_label">Seats</span></div>
			<div class="sb_step" data-step="2"><span class="sb_step_num">2</span><span class="sb_step_label">Tickets</span></div>
			<div class="sb_step" data-step="3"><span class="sb_step_num">3</span><span class="sb_step_label">Snacks</span></div>
			<div class="sb_step" data-step="4"><span class="sb_step_num">4</span><span class="sb_step_label">Summary</span></div>
		</div>

		<!-- STEP 1: Seats -->
		<div class="sb_panel sb_visible" data-panel="1">
			<div class="sb_panel_inner">
				<div class="sb_legend">
					<span><span class="sb_legend_swatch sb_lg_available"></span> Available</span>
					<span><span class="sb_legend_swatch sb_lg_selected"></span> Selected</span>
					<span><span class="sb_legend_swatch sb_lg_sold"></span> Sold</span>
					<span><span class="sb_legend_swatch sb_lg_held"></span> Held by others</span>
					<span><span class="sb_legend_swatch sb_lg_blocked"></span> Unavailable</span>
				</div>
				<div class="sb_screen_wrap">
					<div class="sb_screen_curve"></div>
					<div class="sb_screen_label">Screen</div>
				</div>
				<div class="sb_map_scroll">
					<div class="sb_map" id="sbSeatMap"><!-- JS renders seat rows here --></div>
				</div>
				<div class="sb_hint" id="sbSeatHint"></div>
				<div class="sb_login_gate" id="sbLoginGate">
					<p>Log in to your MAX Cinemas account to select and hold seats.</p>
					<a href="#" class="sb_btn_primary" data-toggle="modal" data-target="#myModal"><i class="fa fa-user"></i> Login to Book</a>
				</div>
			</div>
		</div>

		<!-- STEP 2: Ticket categories -->
		<div class="sb_panel" data-panel="2">
			<div class="sb_panel_inner">
				<div class="sb_panel_head">
					<h2>Select Ticket Type</h2>
					<p id="sbSeatsChosenText">Seats: —</p>
				</div>
				<div class="sb_cat_list" id="sbCatList"><!-- JS renders category rows here --></div>
				<div class="sb_cat_summary" id="sbCatSummary"></div>
			</div>
		</div>

		<!-- STEP 3: Concessions -->
		<div class="sb_panel" data-panel="3">
			<div class="sb_panel_inner">
				<div class="sb_panel_head">
					<h2>Add Snacks &amp; Merchandise</h2>
					<p>Optional — skip this step if you don't need any</p>
				</div>
				<div class="sb_tabs" id="sbConcessionTabs"></div>
				<div class="sb_concession_grid" id="sbConcessionGrid"></div>
			</div>
		</div>

		<!-- STEP 4: Summary -->
		<div class="sb_panel" data-panel="4">
			<div class="sb_panel_inner sb_panel_inner_wide">
				<div class="sb_panel_head">
					<h2>Order Summary</h2>
				</div>
				<div class="sb_summary_layout">
					<div class="sb_summary_movie">
						<h3 id="sbSummaryMovieTitle">Midnight Heist</h3>
						<img class="sb_summary_poster" id="sbSummaryPoster" src="{{ asset('front/images/content/up1.jpg') }}" alt="Movie poster">
						<ul class="sb_summary_movie_details">
							<li><span>Date</span><strong id="sbSummaryDate">—</strong></li>
							<li><span>Time</span><strong id="sbSummaryTime">—</strong></li>
							<li><span>Cinema</span><strong id="sbSummaryCinema">—</strong></li>
							<li><span>Seats</span><strong id="sbSummarySeats">—</strong></li>
						</ul>
					</div>
					<div class="sb_summary_booking">
						<div class="sb_summary_card">
							<h4>Tickets</h4>
							<div id="sbSummaryTickets"></div>
						</div>
						<div class="sb_summary_card">
							<h4>Snacks &amp; Merchandise</h4>
							<div id="sbSummaryConcessions"></div>
						</div>
						<div class="sb_summary_card">
							<h4>Fees</h4>
							<div id="sbSummaryFees"></div>
						</div>
						<div class="sb_summary_total"><span>Total</span><span id="sbSummaryTotal">RM 0.00</span></div>
					</div>
				</div>
			</div>
		</div>

		<!-- Sticky bottom bar -->
		<div class="sb_bottombar" id="sbBottomBar">
			<div class="sb_bottombar_info" id="sbBottomInfo">0 seat(s) selected</div>
			<div>
				<button type="button" class="sb_btn_ghost" id="sbBackBtn" style="display:none;">Back</button>
				<button type="button" class="sb_btn_primary" id="sbNextBtn" disabled>Continue</button>
			</div>
		</div>

		<!-- Hold-expired overlay -->
		<div class="sb_expired_overlay" id="sbExpiredOverlay">
			<div class="sb_expired_box">
				<i class="fa fa-exclamation-triangle"></i>
				<h3>Your seats were released</h3>
				<p>Your 7-minute hold has expired, so those seats are available to other guests again. Please select your seats again.</p>
				<button type="button" class="sb_btn_primary" id="sbRestartBtn">Select Seats Again</button>
			</div>
		</div>

	</div>
	<!-- sb booking app End -->
@endsection

@push('scripts')
	<script src="{{ asset('front/js/seat-booking.js') }}"></script>
@endpush
