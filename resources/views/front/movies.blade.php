@extends('front.layout.app')

@section('title', 'Movies')

@section('content')
	<!-- prs title wrapper Start -->
	<div class="prs_title_main_sec_wrapper">
		<div class="prs_title_img_overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_title_heading_wrapper">
						<h2>Movies</h2>
						<ul>
							<li><a href="{{ route('home') }}">Home</a>
							</li>
							<li>&nbsp;&nbsp; >&nbsp;&nbsp; Movies</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs title wrapper End -->
	<!-- prs movies list wrapper Start -->
	<style>
		.prs_movie_list_main_wrapper{ padding:80px 0; }
		.prs_movie_list_main_wrapper .prs_heading_section_wrapper{ margin-bottom:30px; }
		.prs_movie_tabs_wrapper{ margin-bottom:35px; }
		.prs_movie_tabs_wrapper ul.nav-tabs{ border-bottom:none; display:inline-flex; gap:12px; background:#f5f5f7; padding:8px; border-radius:40px; }
		.prs_movie_tabs_wrapper ul.nav-tabs>li{ float:none; margin:0 !important; }
		.prs_movie_tabs_wrapper ul.nav-tabs>li>a{ border:none !important; border-radius:30px !important; padding:10px 26px !important; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; font-size:13px; color:#666 !important; background:transparent !important; margin:0 !important; }
		.prs_movie_tabs_wrapper ul.nav-tabs>li>a:hover{ background:#ececf1 !important; }
		.prs_movie_tabs_wrapper ul.nav-tabs>li.active>a, .prs_movie_tabs_wrapper ul.nav-tabs>li.active>a:hover, .prs_movie_tabs_wrapper ul.nav-tabs>li.active>a:focus{ background:linear-gradient(120deg, red, #f7931d, #932990) !important; color:#fff !important; }

		.prs_movie_detail_card{ display:flex; flex-wrap:wrap; align-items:stretch; gap:28px; background:#fff; border-radius:16px; box-shadow:0 8px 26px rgba(0,0,0,0.08); padding:26px; margin-bottom:28px; transition:transform 0.3s, box-shadow 0.3s; }
		.prs_movie_detail_card:hover{ transform:translateY(-4px); box-shadow:0 16px 34px rgba(0,0,0,0.12); }
		.prs_movie_detail_poster{ flex:0 0 220px; max-width:220px; }
		.prs_movie_detail_poster img{ width:100%; height:100%; min-height:300px; object-fit:cover; border-radius:12px; box-shadow:0 6px 16px rgba(0,0,0,0.15); }
		.prs_movie_detail_content{ flex:1; min-width:240px; display:flex; flex-direction:column; }
		.prs_movie_detail_content h3{ font-size:24px; font-weight:800; margin:0 0 8px; color:#1a1a1a; }
		.prs_movie_detail_meta{ display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:10px; }
		.prs_movie_detail_meta span{ font-size:13px; color:#888; font-weight:600; }
		.prs_movie_detail_meta span.prs_mv_dot{ width:4px; height:4px; border-radius:50%; background:#ccc; display:inline-block; }
		.prs_movie_rating{ margin-bottom:14px; }
		.prs_movie_rating i{ color:#f7931d; font-size:14px; margin-right:2px; }
		.prs_movie_synopsis{ font-size:14px; line-height:24px; color:#666; margin-bottom:20px; max-width:640px; }
		.prs_movie_detail_actions{ margin-top:auto; display:flex; flex-wrap:wrap; gap:14px; align-items:center; }
		.prs_btn_trailer{ display:inline-flex; align-items:center; gap:8px; padding:12px 22px; border-radius:30px; border:1.5px solid #e2e2e2; color:#333 !important; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; transition:all 0.3s; }
		.prs_btn_trailer:hover{ border-color:#f7931d; color:#f7931d !important; }
		.prs_btn_showtime{ display:inline-flex; align-items:center; gap:8px; padding:12px 26px; border-radius:30px; background:linear-gradient(120deg, red, #f7931d, #932990); color:#fff !important; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; box-shadow:0 8px 18px rgba(147,41,144,0.3); border:none; transition:all 0.3s; }
		.prs_btn_showtime:hover{ transform:translateY(-2px); box-shadow:0 12px 24px rgba(147,41,144,0.4); color:#fff !important; }
		.prs_release_tag{ display:inline-flex; align-items:center; gap:8px; padding:11px 20px; border-radius:30px; background:#f5f5f7; color:#932990 !important; font-size:13px; font-weight:700; }

		/* Check Showtime quick popup */
		.prs_showtime_modal .modal-dialog{ max-width:420px; }
		.prs_showtime_modal .modal-content{ border:none; border-radius:16px; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,0.35); }
		.prs_showtime_modal .prs_st_modal_head{ background:linear-gradient(120deg, red, #f7931d, #932990); padding:24px 26px; position:relative; }
		.prs_showtime_modal .prs_st_modal_head h3{ color:#fff; font-size:19px; font-weight:700; margin:0; }
		.prs_showtime_modal .prs_st_modal_head p{ color:rgba(255,255,255,0.85); font-size:13px; margin:4px 0 0; }
		.prs_showtime_modal .close{ position:absolute; top:14px; right:16px; font-size:22px; color:#fff; opacity:0.9; text-shadow:none; z-index:2; }
		.prs_showtime_modal .close:hover{ opacity:1; }
		.prs_showtime_modal .prs_st_modal_body{ padding:24px 26px 28px; }
		.prs_showtime_modal .prs_st_time_list{ display:flex; flex-wrap:wrap; gap:12px; list-style:none; margin:0; padding:0; }
		.prs_showtime_modal .prs_st_time_list li a{ display:block; padding:12px 18px; border-radius:10px; border:1.5px solid #e2e2e2; font-weight:700; color:#333; transition:all 0.3s; }
		.prs_showtime_modal .prs_st_time_list li a:hover{ background:linear-gradient(120deg, red, #f7931d, #932990); border-color:transparent; color:#fff; }
		.prs_showtime_modal .prs_st_modal_note{ margin-top:16px; font-size:12px; color:#999; }

		@media (max-width: 767px){
			.prs_movie_detail_card{ flex-direction:column; }
			.prs_movie_detail_poster{ flex:0 0 auto; max-width:100%; }
			.prs_movie_detail_poster img{ min-height:220px; }
		}
	</style>
	<div class="prs_movie_list_main_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_heading_section_wrapper">
						<h2>Movies</h2>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_movie_tabs_wrapper">
						<ul class="nav nav-tabs" role="tablist">
							<li role="presentation" class="active"><a href="#hot" aria-controls="hot" role="tab" data-toggle="tab">Now Showing</a>
							</li>
							<li role="presentation"><a href="#best" aria-controls="best" role="tab" data-toggle="tab">Coming Soon</a>
							</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="tab-content">
						<!-- Now Showing -->
						<div role="tabpanel" class="tab-pane fade in active" id="hot">

							<div class="prs_movie_detail_card">
								<div class="prs_movie_detail_poster">
									<img src="{{ asset('front/images/content/up1.jpg') }}" alt="movie_img">
								</div>
								<div class="prs_movie_detail_content">
									<h3>Midnight Heist</h3>
									<div class="prs_movie_detail_meta">
										<span>Action, Thriller</span>
										<span class="prs_mv_dot"></span>
										<span>2h 8m</span>
										<span class="prs_mv_dot"></span>
										<span>English, Malay</span>
									</div>
									<div class="prs_movie_rating">
										<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i>
									</div>
									<p class="prs_movie_synopsis">A former safecracker is pulled back into the game for one last job when his estranged partner surfaces with a heist too big to refuse — and a betrayal already in motion.</p>
									<div class="prs_movie_detail_actions">
										<a class="test-popup-link prs_btn_trailer" rel="external" href="https://www.youtube.com/embed/ryzOXAO0Ss0" title="Midnight Heist - Trailer"><i class="fa fa-play"></i> Watch Trailer</a>
										<a href="#" class="prs_btn_showtime" data-toggle="modal" data-target="#showtimeModal1"><i class="fa fa-clock-o"></i> Check Showtime</a>
									</div>
								</div>
							</div>

							<div class="prs_movie_detail_card">
								<div class="prs_movie_detail_poster">
									<img src="{{ asset('front/images/content/up2.jpg') }}" alt="movie_img">
								</div>
								<div class="prs_movie_detail_content">
									<h3>Busting Car</h3>
									<div class="prs_movie_detail_meta">
										<span>Action, Drama</span>
										<span class="prs_mv_dot"></span>
										<span>1h 52m</span>
										<span class="prs_mv_dot"></span>
										<span>English, Hindi</span>
									</div>
									<div class="prs_movie_rating">
										<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>
									</div>
									<p class="prs_movie_synopsis">A disgraced street racer gets one shot at redemption when an underground circuit's biggest prize pits him against the driver who ended his career.</p>
									<div class="prs_movie_detail_actions">
										<a class="test-popup-link prs_btn_trailer" rel="external" href="https://www.youtube.com/embed/ryzOXAO0Ss0" title="Busting Car - Trailer"><i class="fa fa-play"></i> Watch Trailer</a>
										<a href="#" class="prs_btn_showtime" data-toggle="modal" data-target="#showtimeModal2"><i class="fa fa-clock-o"></i> Check Showtime</a>
									</div>
								</div>
							</div>

							<div class="prs_movie_detail_card">
								<div class="prs_movie_detail_poster">
									<img src="{{ asset('front/images/content/up3.jpg') }}" alt="movie_img">
								</div>
								<div class="prs_movie_detail_content">
									<h3>The Last Signal</h3>
									<div class="prs_movie_detail_meta">
										<span>Sci-Fi, Thriller</span>
										<span class="prs_mv_dot"></span>
										<span>2h 15m</span>
										<span class="prs_mv_dot"></span>
										<span>English</span>
									</div>
									<div class="prs_movie_rating">
										<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i>
									</div>
									<p class="prs_movie_synopsis">A deep-space communications officer picks up a transmission that shouldn't exist — and has to decide who on board she can still trust before it reaches Earth.</p>
									<div class="prs_movie_detail_actions">
										<a class="test-popup-link prs_btn_trailer" rel="external" href="https://www.youtube.com/embed/ryzOXAO0Ss0" title="The Last Signal - Trailer"><i class="fa fa-play"></i> Watch Trailer</a>
										<a href="#" class="prs_btn_showtime" data-toggle="modal" data-target="#showtimeModal3"><i class="fa fa-clock-o"></i> Check Showtime</a>
									</div>
								</div>
							</div>

							<div class="prs_movie_detail_card">
								<div class="prs_movie_detail_poster">
									<img src="{{ asset('front/images/content/up4.jpg') }}" alt="movie_img">
								</div>
								<div class="prs_movie_detail_content">
									<h3>Golden Hour</h3>
									<div class="prs_movie_detail_meta">
										<span>Romance, Drama</span>
										<span class="prs_mv_dot"></span>
										<span>1h 45m</span>
										<span class="prs_mv_dot"></span>
										<span>English, Malay</span>
									</div>
									<div class="prs_movie_rating">
										<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>
									</div>
									<p class="prs_movie_synopsis">Two strangers keep missing each other by minutes across a single day in the city, until a delayed flight finally puts them in the same place at the same time.</p>
									<div class="prs_movie_detail_actions">
										<a class="test-popup-link prs_btn_trailer" rel="external" href="https://www.youtube.com/embed/ryzOXAO0Ss0" title="Golden Hour - Trailer"><i class="fa fa-play"></i> Watch Trailer</a>
										<a href="#" class="prs_btn_showtime" data-toggle="modal" data-target="#showtimeModal4"><i class="fa fa-clock-o"></i> Check Showtime</a>
									</div>
								</div>
							</div>

						</div>
						<!-- Coming Soon -->
						<div role="tabpanel" class="tab-pane fade" id="best">

							<div class="prs_movie_detail_card">
								<div class="prs_movie_detail_poster">
									<img src="{{ asset('front/images/content/up5.jpg') }}" alt="movie_img">
								</div>
								<div class="prs_movie_detail_content">
									<h3>Silver Horizon</h3>
									<div class="prs_movie_detail_meta">
										<span>Adventure, Fantasy</span>
										<span class="prs_mv_dot"></span>
										<span>2h 10m</span>
										<span class="prs_mv_dot"></span>
										<span>English, Malay</span>
									</div>
									<div class="prs_movie_rating">
										<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>
									</div>
									<p class="prs_movie_synopsis">A cartographer's apprentice discovers a map that redraws itself overnight, leading her toward a kingdom every other map insists doesn't exist.</p>
									<div class="prs_movie_detail_actions">
										<a class="test-popup-link prs_btn_trailer" rel="external" href="https://www.youtube.com/embed/ryzOXAO0Ss0" title="Silver Horizon - Trailer"><i class="fa fa-play"></i> Watch Trailer</a>
										<span class="prs_release_tag"><i class="fa fa-calendar"></i> Releasing 12 Sep 2026</span>
									</div>
								</div>
							</div>

							<div class="prs_movie_detail_card">
								<div class="prs_movie_detail_poster">
									<img src="{{ asset('front/images/content/up6.jpg') }}" alt="movie_img">
								</div>
								<div class="prs_movie_detail_content">
									<h3>Iron Tide</h3>
									<div class="prs_movie_detail_meta">
										<span>Action, War</span>
										<span class="prs_mv_dot"></span>
										<span>2h 22m</span>
										<span class="prs_mv_dot"></span>
										<span>English</span>
									</div>
									<div class="prs_movie_rating">
										<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i>
									</div>
									<p class="prs_movie_synopsis">A salvage crew hauling scrap from a decommissioned naval fleet uncovers a weapon that was never supposed to survive the war it was built for.</p>
									<div class="prs_movie_detail_actions">
										<a class="test-popup-link prs_btn_trailer" rel="external" href="https://www.youtube.com/embed/ryzOXAO0Ss0" title="Iron Tide - Trailer"><i class="fa fa-play"></i> Watch Trailer</a>
										<span class="prs_release_tag"><i class="fa fa-calendar"></i> Releasing 3 Oct 2026</span>
									</div>
								</div>
							</div>

							<div class="prs_movie_detail_card">
								<div class="prs_movie_detail_poster">
									<img src="{{ asset('front/images/content/up7.jpg') }}" alt="movie_img">
								</div>
								<div class="prs_movie_detail_content">
									<h3>Whispering Pines</h3>
									<div class="prs_movie_detail_meta">
										<span>Horror, Mystery</span>
										<span class="prs_mv_dot"></span>
										<span>1h 58m</span>
										<span class="prs_mv_dot"></span>
										<span>English, Malay</span>
									</div>
									<div class="prs_movie_rating">
										<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>
									</div>
									<p class="prs_movie_synopsis">A family renovating a remote lodge keeps finding rooms that weren't on the original blueprints — and the further in they go, the newer the rooms look.</p>
									<div class="prs_movie_detail_actions">
										<a class="test-popup-link prs_btn_trailer" rel="external" href="https://www.youtube.com/embed/ryzOXAO0Ss0" title="Whispering Pines - Trailer"><i class="fa fa-play"></i> Watch Trailer</a>
										<span class="prs_release_tag"><i class="fa fa-calendar"></i> Releasing 24 Oct 2026</span>
									</div>
								</div>
							</div>

							<div class="prs_movie_detail_card">
								<div class="prs_movie_detail_poster">
									<img src="{{ asset('front/images/content/up8.jpg') }}" alt="movie_img">
								</div>
								<div class="prs_movie_detail_content">
									<h3>Chasing Comets</h3>
									<div class="prs_movie_detail_meta">
										<span>Family, Animation</span>
										<span class="prs_mv_dot"></span>
										<span>1h 38m</span>
										<span class="prs_mv_dot"></span>
										<span>English, Malay</span>
									</div>
									<div class="prs_movie_rating">
										<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-o"></i>
									</div>
									<p class="prs_movie_synopsis">A young inventor builds a homemade rocket to chase a comet that only appears once every eighty years — and accidentally brings her whole street along for the ride.</p>
									<div class="prs_movie_detail_actions">
										<a class="test-popup-link prs_btn_trailer" rel="external" href="https://www.youtube.com/embed/ryzOXAO0Ss0" title="Chasing Comets - Trailer"><i class="fa fa-play"></i> Watch Trailer</a>
										<span class="prs_release_tag"><i class="fa fa-calendar"></i> Releasing 14 Nov 2026</span>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs movies list wrapper End -->

	<!-- prs check showtime modals Start -->
	<div class="modal fade prs_showtime_modal" id="showtimeModal1" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<div class="prs_st_modal_head">
					<h3>Midnight Heist</h3>
					<p>Today's Showtime</p>
				</div>
				<div class="prs_st_modal_body">
					<ul class="prs_st_time_list">
						<li><a href="{{ route('seat-booking') }}">11:30 AM</a></li>
						<li><a href="{{ route('seat-booking') }}">02:45 PM</a></li>
						<li><a href="{{ route('seat-booking') }}">06:30 PM</a></li>
						<li><a href="{{ route('seat-booking') }}">10:00 PM</a></li>
					</ul>
					<p class="prs_st_modal_note">Select a time to continue to seat selection.</p>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade prs_showtime_modal" id="showtimeModal2" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<div class="prs_st_modal_head">
					<h3>Busting Car</h3>
					<p>Today's Showtime</p>
				</div>
				<div class="prs_st_modal_body">
					<ul class="prs_st_time_list">
						<li><a href="{{ route('seat-booking') }}">11:00 AM</a></li>
						<li><a href="{{ route('seat-booking') }}">01:30 PM</a></li>
						<li><a href="{{ route('seat-booking') }}">05:15 PM</a></li>
						<li><a href="{{ route('seat-booking') }}">09:30 PM</a></li>
					</ul>
					<p class="prs_st_modal_note">Select a time to continue to seat selection.</p>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade prs_showtime_modal" id="showtimeModal3" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<div class="prs_st_modal_head">
					<h3>The Last Signal</h3>
					<p>Today's Showtime</p>
				</div>
				<div class="prs_st_modal_body">
					<ul class="prs_st_time_list">
						<li><a href="{{ route('seat-booking') }}">12:15 PM</a></li>
						<li><a href="{{ route('seat-booking') }}">03:45 PM</a></li>
						<li><a href="{{ route('seat-booking') }}">07:00 PM</a></li>
					</ul>
					<p class="prs_st_modal_note">Select a time to continue to seat selection.</p>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade prs_showtime_modal" id="showtimeModal4" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<div class="prs_st_modal_head">
					<h3>Golden Hour</h3>
					<p>Today's Showtime</p>
				</div>
				<div class="prs_st_modal_body">
					<ul class="prs_st_time_list">
						<li><a href="{{ route('seat-booking') }}">10:45 AM</a></li>
						<li><a href="{{ route('seat-booking') }}">02:00 PM</a></li>
						<li><a href="{{ route('seat-booking') }}">08:15 PM</a></li>
					</ul>
					<p class="prs_st_modal_note">Select a time to continue to seat selection.</p>
				</div>
			</div>
		</div>
	</div>
	<!-- prs check showtime modals End -->
	<!-- prs Newsletter Wrapper Start -->
	<div class="prs_newsletter_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
					<div class="prs_newsletter_text">
						<h3>Get update sign up now !</h3>
					</div>
				</div>
				<div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
					<div class="prs_newsletter_field">
						<input type="text" placeholder="Enter Your Email">
						<button type="submit">Submit</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs Newsletter Wrapper End -->
@endsection
