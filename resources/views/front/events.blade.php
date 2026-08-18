@extends('front.layout.app')

@section('title', 'Events')

@section('content')
	<!-- prs title wrapper Start -->
	<div class="prs_title_main_sec_wrapper">
		<div class="prs_title_img_overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_title_heading_wrapper">
						<h2>Events</h2>
						<ul>
							<li><a href="{{ route('home') }}">Home</a>
							</li>
							<li>&nbsp;&nbsp; >&nbsp;&nbsp; Events</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs title wrapper End -->
	<!-- prs events list wrapper Start -->
	<style>
		.prs_event_list_main_wrapper{ padding:80px 0; }
		.prs_event_list_main_wrapper .prs_heading_section_wrapper{ margin-bottom:30px; }

		.prs_event_icon_thumb{ display:flex; align-items:center; justify-content:center; background:linear-gradient(120deg, red, #f7931d, #932990); border-radius:14px; color:#fff; flex:0 0 200px; min-height:200px; }
		.prs_event_icon_thumb i{ font-size:46px; }

		.prs_event_card{ display:flex; flex-wrap:wrap; gap:28px; background:#fff; border-radius:16px; box-shadow:0 8px 26px rgba(0,0,0,0.08); padding:26px; margin-bottom:28px; transition:transform 0.3s, box-shadow 0.3s; }
		.prs_event_card:hover{ transform:translateY(-4px); box-shadow:0 16px 34px rgba(0,0,0,0.12); }
		.prs_event_card_body{ flex:1; min-width:240px; display:flex; flex-direction:column; }
		.prs_event_card_body h3{ font-size:22px; font-weight:800; margin:0 0 10px; color:#1a1a1a; }
		.prs_event_meta{ display:flex; flex-wrap:wrap; gap:10px; margin-bottom:14px; }
		.prs_event_badge{ display:inline-flex; align-items:center; gap:6px; padding:7px 16px; border-radius:20px; font-size:12px; font-weight:700; }
		.prs_event_badge.badge_date{ background:rgba(247,147,29,0.12); color:#f7931d; }
		.prs_event_badge.badge_location{ background:rgba(0,0,0,0.06); color:#555; }
		.prs_event_synopsis{ font-size:14px; line-height:24px; color:#666; margin-bottom:20px; max-width:640px; }
		.prs_event_actions{ margin-top:auto; }
		.prs_btn_event{ display:inline-flex; align-items:center; gap:8px; padding:12px 26px; border-radius:30px; background:linear-gradient(120deg, red, #f7931d, #932990); color:#fff !important; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; box-shadow:0 8px 18px rgba(147,41,144,0.3); border:none; transition:all 0.3s; }
		.prs_btn_event:hover{ transform:translateY(-2px); box-shadow:0 12px 24px rgba(147,41,144,0.4); color:#fff !important; }

		@media (max-width: 767px){
			.prs_event_card{ flex-direction:column; }
			.prs_event_icon_thumb{ flex:0 0 auto; width:100%; min-height:150px; }
		}
	</style>
	<div class="prs_event_list_main_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_heading_section_wrapper">
						<h2>Upcoming Events</h2>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

					<div class="prs_event_card">
						<div class="prs_event_icon_thumb"><i class="fa fa-birthday-cake"></i></div>
						<div class="prs_event_card_body">
							<h3>Kids' Birthday Party Package</h3>
							<div class="prs_event_meta">
								<span class="prs_event_badge badge_date"><i class="fa fa-calendar-o"></i> Available on Request</span>
								<span class="prs_event_badge badge_location"><i class="fa fa-map-marker"></i> All Outlets</span>
							</div>
							<p class="prs_event_synopsis">Celebrate with a private hall, a movie of your choice, and a birthday snack bundle for the whole crew. Packages are flexible for group size and can include decorations on request.</p>
							<div class="prs_event_actions">
								<a href="{{ route('contact') }}" class="prs_btn_event"><i class="fa fa-envelope"></i> Enquire Now</a>
							</div>
						</div>
					</div>

					<div class="prs_event_card">
						<div class="prs_event_icon_thumb"><i class="fa fa-building"></i></div>
						<div class="prs_event_card_body">
							<h3>Private Hall Rental & Corporate Screenings</h3>
							<div class="prs_event_meta">
								<span class="prs_event_badge badge_date"><i class="fa fa-calendar-o"></i> Available on Request</span>
								<span class="prs_event_badge badge_location"><i class="fa fa-map-marker"></i> All Outlets</span>
							</div>
							<p class="prs_event_synopsis">Book a full hall for a company town hall, product launch, training session, or team movie outing. We'll work with your schedule and can arrange F&B add-ons.</p>
							<div class="prs_event_actions">
								<a href="{{ route('contact') }}" class="prs_btn_event"><i class="fa fa-envelope"></i> Enquire Now</a>
							</div>
						</div>
					</div>

					<div class="prs_event_card">
						<div class="prs_event_icon_thumb"><i class="fa fa-child"></i></div>
						<div class="prs_event_card_body">
							<h3>School Holiday Movie Marathon</h3>
							<div class="prs_event_meta">
								<span class="prs_event_badge badge_date"><i class="fa fa-calendar-o"></i> 1 – 14 Dec 2026</span>
								<span class="prs_event_badge badge_location"><i class="fa fa-map-marker"></i> All Outlets</span>
							</div>
							<p class="prs_event_synopsis">Two weeks of family-friendly double bills at special school-holiday pricing, with a rotating line-up across both halls each week.</p>
							<div class="prs_event_actions">
								<a href="{{ route('movies') }}" class="prs_btn_event"><i class="fa fa-film"></i> View Movies</a>
							</div>
						</div>
					</div>

					<div class="prs_event_card">
						<div class="prs_event_icon_thumb"><i class="fa fa-star"></i></div>
						<div class="prs_event_card_body">
							<h3>Premiere Night: Midnight Heist</h3>
							<div class="prs_event_meta">
								<span class="prs_event_badge badge_date"><i class="fa fa-calendar-o"></i> 29 Aug 2026, 8:00 PM</span>
								<span class="prs_event_badge badge_location"><i class="fa fa-map-marker"></i> Selected Outlet</span>
							</div>
							<p class="prs_event_synopsis">Be among the first to catch Midnight Heist on opening night, with a red-carpet welcome and light refreshments before the screening.</p>
							<div class="prs_event_actions">
								<a href="{{ route('movies') }}" class="prs_btn_event"><i class="fa fa-ticket"></i> Get Tickets</a>
							</div>
						</div>
					</div>

					<div class="prs_event_card">
						<div class="prs_event_icon_thumb"><i class="fa fa-heart"></i></div>
						<div class="prs_event_card_body">
							<h3>Community Charity Screening</h3>
							<div class="prs_event_meta">
								<span class="prs_event_badge badge_date"><i class="fa fa-calendar-o"></i> 20 Sep 2026, 3:00 PM</span>
								<span class="prs_event_badge badge_location"><i class="fa fa-map-marker"></i> Selected Outlet</span>
							</div>
							<p class="prs_event_synopsis">A portion of proceeds from this screening goes toward a local community fund. Details on the partner cause to be announced.</p>
							<div class="prs_event_actions">
								<a href="{{ route('contact') }}" class="prs_btn_event"><i class="fa fa-envelope"></i> Enquire Now</a>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
	<!-- prs events list wrapper End -->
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
