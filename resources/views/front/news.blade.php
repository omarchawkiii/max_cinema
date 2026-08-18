@extends('front.layout.app')

@section('title', 'News')

@section('content')
	<!-- prs title wrapper Start -->
	<div class="prs_title_main_sec_wrapper">
		<div class="prs_title_img_overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_title_heading_wrapper">
						<h2>News</h2>
						<ul>
							<li><a href="{{ route('home') }}">Home</a>
							</li>
							<li>&nbsp;&nbsp; >&nbsp;&nbsp; News</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs title wrapper End -->
	<!-- prs news list wrapper Start -->
	<style>
		.prs_news_list_main_wrapper{ padding:80px 0; }
		.prs_news_list_main_wrapper .prs_heading_section_wrapper{ margin-bottom:30px; }

		.prs_news_tag{ display:inline-flex; align-items:center; gap:6px; padding:6px 14px; border-radius:20px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:14px; }
		.prs_news_tag.tag_announcement{ background:rgba(247,147,29,0.12); color:#f7931d; }
		.prs_news_tag.tag_promotion{ background:rgba(147,41,144,0.12); color:#932990; }
		.prs_news_tag.tag_update{ background:rgba(0,0,0,0.06); color:#555; }

		.prs_news_icon_thumb{ display:flex; align-items:center; justify-content:center; background:linear-gradient(120deg, red, #f7931d, #932990); border-radius:14px; color:#fff; }
		.prs_news_icon_thumb i{ font-size:34px; }

		.prs_news_hero_card{ display:flex; flex-wrap:wrap; gap:32px; background:#fff; border-radius:16px; box-shadow:0 8px 26px rgba(0,0,0,0.08); padding:30px; margin-bottom:34px; align-items:center; }
		.prs_news_hero_card .prs_news_icon_thumb{ flex:0 0 280px; height:220px; }
		.prs_news_hero_card .prs_news_icon_thumb i{ font-size:52px; }
		.prs_news_hero_body{ flex:1; min-width:260px; }
		.prs_news_hero_body h3{ font-size:26px; font-weight:800; margin:0 0 12px; color:#1a1a1a; }
		.prs_news_hero_body .prs_news_date{ font-size:12px; color:#999; margin-bottom:14px; display:block; }
		.prs_news_hero_body p{ font-size:14px; line-height:24px; color:#666; margin-bottom:20px; max-width:640px; }

		.prs_news_grid{ display:flex; flex-wrap:wrap; gap:28px; }
		.prs_news_card{ flex:1 1 300px; max-width:calc(33.333% - 19px); background:#fff; border-radius:16px; box-shadow:0 8px 22px rgba(0,0,0,0.07); padding:24px; transition:transform 0.3s, box-shadow 0.3s; display:flex; flex-direction:column; }
		.prs_news_card:hover{ transform:translateY(-4px); box-shadow:0 14px 30px rgba(0,0,0,0.11); }
		.prs_news_card .prs_news_icon_thumb{ width:100%; height:150px; margin-bottom:18px; }
		.prs_news_card h4{ font-size:17px; font-weight:800; color:#1a1a1a; margin:0 0 8px; }
		.prs_news_card .prs_news_date{ font-size:12px; color:#999; margin-bottom:12px; display:block; }
		.prs_news_card p{ font-size:13.5px; line-height:22px; color:#666; margin-bottom:18px; flex-grow:1; }

		.prs_news_readmore{ display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; color:#f7931d !important; }
		.prs_news_readmore i{ font-size:11px; transition:transform 0.3s; }
		.prs_news_readmore:hover i{ transform:translateX(4px); }

		@media (max-width: 991px){
			.prs_news_card{ max-width:calc(50% - 14px); }
		}
		@media (max-width: 767px){
			.prs_news_hero_card{ flex-direction:column; }
			.prs_news_hero_card .prs_news_icon_thumb{ flex:0 0 auto; width:100%; height:180px; }
			.prs_news_card{ max-width:100%; }
		}
	</style>
	<div class="prs_news_list_main_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_heading_section_wrapper">
						<h2>Cinema News</h2>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

					<!-- Featured / hero article -->
					<div class="prs_news_hero_card">
						<div class="prs_news_icon_thumb"><i class="fa fa-bullhorn"></i></div>
						<div class="prs_news_hero_body">
							<span class="prs_news_tag tag_announcement">Announcement</span>
							<h3>MAX Cinemas Upgrades to Premium Recliner Seating</h3>
							<span class="prs_news_date"><i class="fa fa-calendar-o"></i> 3 August 2026</span>
							<p>We've rolled out premium recliner seating across our halls, bringing more legroom, deeper recline, and a more comfortable big-screen experience to every showtime. Book your seats early — recliner rows are limited per hall.</p>
							<a href="#" class="prs_news_readmore">Read More <i class="fa fa-long-arrow-right"></i></a>
						</div>
					</div>

					<!-- Grid of secondary articles -->
					<div class="prs_news_grid">

						<div class="prs_news_card">
							<div class="prs_news_icon_thumb"><i class="fa fa-ticket"></i></div>
							<span class="prs_news_tag tag_promotion">Promotion</span>
							<h4>Introducing MAX Rewards — Our New Loyalty Programme</h4>
							<span class="prs_news_date"><i class="fa fa-calendar-o"></i> 28 July 2026</span>
							<p>Earn points on every ticket and snack purchase and redeem them for free movies, upgrades, and combo deals. Sign up at the counter or through the app.</p>
							<a href="#" class="prs_news_readmore">Read More <i class="fa fa-long-arrow-right"></i></a>
						</div>

						<div class="prs_news_card">
							<div class="prs_news_icon_thumb"><i class="fa fa-volume-up"></i></div>
							<span class="prs_news_tag tag_update">Cinema Update</span>
							<h4>Dolby Atmos Now Live in Hall 2</h4>
							<span class="prs_news_date"><i class="fa fa-calendar-o"></i> 15 July 2026</span>
							<p>Hall 2 has been upgraded with a full Dolby Atmos sound system, delivering richer, more immersive audio for every screening. Check Showtime for Atmos-enabled sessions.</p>
							<a href="#" class="prs_news_readmore">Read More <i class="fa fa-long-arrow-right"></i></a>
						</div>

						<div class="prs_news_card">
							<div class="prs_news_icon_thumb"><i class="fa fa-cutlery"></i></div>
							<span class="prs_news_tag tag_promotion">Promotion</span>
							<h4>New Combo Menu Now Available at the Snack Bar</h4>
							<span class="prs_news_date"><i class="fa fa-calendar-o"></i> 2 July 2026</span>
							<p>Refreshed popcorn flavours and new combo bundles are now on the menu, with better value for groups and families catching a movie together.</p>
							<a href="#" class="prs_news_readmore">Read More <i class="fa fa-long-arrow-right"></i></a>
						</div>

						<div class="prs_news_card">
							<div class="prs_news_icon_thumb"><i class="fa fa-wrench"></i></div>
							<span class="prs_news_tag tag_update">Cinema Update</span>
							<h4>Scheduled Maintenance: Online Booking Downtime</h4>
							<span class="prs_news_date"><i class="fa fa-calendar-o"></i> 20 June 2026</span>
							<p>Online seat booking will be briefly unavailable for scheduled system maintenance. Counter bookings remain open as usual during this window.</p>
							<a href="#" class="prs_news_readmore">Read More <i class="fa fa-long-arrow-right"></i></a>
						</div>

						<div class="prs_news_card">
							<div class="prs_news_icon_thumb"><i class="fa fa-graduation-cap"></i></div>
							<span class="prs_news_tag tag_announcement">Announcement</span>
							<h4>School Holiday Ticket Prices for Kids</h4>
							<span class="prs_news_date"><i class="fa fa-calendar-o"></i> 5 June 2026</span>
							<p>Special ticket pricing for children is now on through the school holidays, valid on all family-friendly titles across both outlets.</p>
							<a href="#" class="prs_news_readmore">Read More <i class="fa fa-long-arrow-right"></i></a>
						</div>

						<div class="prs_news_card">
							<div class="prs_news_icon_thumb"><i class="fa fa-star"></i></div>
							<span class="prs_news_tag tag_announcement">Announcement</span>
							<h4>MAX Cinemas Turns One — Thank You</h4>
							<span class="prs_news_date"><i class="fa fa-calendar-o"></i> 18 May 2026</span>
							<p>We're marking one year of MAX Cinemas with a thank-you to everyone who's caught a movie with us. Look out for anniversary promotions running all month.</p>
							<a href="#" class="prs_news_readmore">Read More <i class="fa fa-long-arrow-right"></i></a>
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs news list wrapper End -->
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
